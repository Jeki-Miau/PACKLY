<?php

namespace App\Services;

use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\Storage;
use XMLWriter;
use ZipArchive;

class RevisionReportService
{
    public function generatePdf(Project $project): string
    {
        $project->loadMissing(['user', 'rule', 'revisionTickets']);

        return Pdf::loadView('reports.revision-pdf', [
            'project' => $project,
            'qrSvg' => $this->generateQrSvg($project),
        ])->setPaper('a4', 'portrait')->output();
    }

    public function generateQrSvg(Project $project): string
    {
        $verifyUrl = url("/verify/{$project->verification_token}");

        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel' => EccLevel::M,
            'addQuietzone' => true,
            'outputBase64' => false,
            'svgAddXmlHeader' => false,
            'drawLightModules' => false,
        ]);

        return (new QRCode($options))->render($verifyUrl);
    }

    /**
     * Build a standards-compliant OpenXML .docx Revision Report with optional Before/After images.
     */
    public function generateDocx(Project $project): string
    {
        $project->loadMissing(['user', 'rule', 'revisionTickets']);

        $tempPath = tempnam(sys_get_temp_dir(), 'skl_docx_');
        $zip = new ZipArchive;
        if ($zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Tidak dapat membuat dokumen DOCX.');
        }

        $mediaEntries = [];
        $relEntries = [];
        $relIndex = 2; // rId1 reserved for styles or none

        $addImage = function (?string $storageRel) use ($zip, &$mediaEntries, &$relEntries, &$relIndex): ?string {
            if (! $storageRel || ! Storage::disk('local')->exists($storageRel)) {
                return null;
            }
            $abs = Storage::disk('local')->path($storageRel);
            $ext = strtolower(pathinfo($abs, PATHINFO_EXTENSION));
            if (! in_array($ext, ['png', 'jpg', 'jpeg'], true)) {
                return null;
            }
            $mediaName = 'img_'.$relIndex.'.'.$ext;
            $zip->addFile($abs, "word/media/{$mediaName}");
            $rId = 'rId'.$relIndex;
            $relEntries[] = ['id' => $rId, 'target' => "media/{$mediaName}"];
            $mediaEntries[$ext] = $ext === 'jpg' ? 'image/jpeg' : "image/{$ext}";
            $relIndex++;

            return $rId;
        };

        $ticketAssets = [];
        foreach ($project->revisionTickets as $ticket) {
            $ticketAssets[$ticket->id] = [
                'before_rid' => $addImage($ticket->before_image_path),
                'after_rid' => $addImage($ticket->after_image_path),
            ];
        }

        // [Content_Types].xml
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/contenttypes">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>';
        foreach ($mediaEntries as $ext => $mime) {
            $contentTypes .= '<Default Extension="'.htmlspecialchars($ext).'" ContentType="'.htmlspecialchars($mime).'"/>';
        }
        $contentTypes .= '<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            .'</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        // _rels/.rels
        $zip->addFromString('_rels/.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            .'</Relationships>'
        );

        // word/_rels/document.xml.rels
        $docRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        foreach ($relEntries as $rel) {
            $docRels .= '<Relationship Id="'.$rel['id'].'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="'.$rel['target'].'"/>';
        }
        $docRels .= '</Relationships>';
        $zip->addFromString('word/_rels/document.xml.rels', $docRels);

        // word/document.xml
        $zip->addFromString('word/document.xml', $this->buildDocumentXml($project, $ticketAssets));
        $zip->close();

        $bytes = (string) file_get_contents($tempPath);
        @unlink($tempPath);

        return $bytes;
    }

    private function buildDocumentXml(Project $project, array $ticketAssets): string
    {
        $w = new XMLWriter;
        $w->openMemory();
        $w->startDocument('1.0', 'UTF-8', 'yes');
        $w->startElement('w:document');
        $w->writeAttribute('xmlns:w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $w->writeAttribute('xmlns:r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
        $w->writeAttribute('xmlns:wp', 'http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing');
        $w->writeAttribute('xmlns:a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
        $w->writeAttribute('xmlns:pic', 'http://schemas.openxmlformats.org/drawingml/2006/picture');
        $w->startElement('w:body');

        $addPara = function (string $text, bool $bold = false, int $sizeHalfPts = 22, string $font = 'Calibri', ?string $color = null) use ($w): void {
            $w->startElement('w:p');
            $w->startElement('w:r');
            $w->startElement('w:rPr');
            $w->startElement('w:rFonts');
            $w->writeAttribute('w:ascii', $font);
            $w->writeAttribute('w:hAnsi', $font);
            $w->endElement();
            if ($bold) {
                $w->writeElement('w:b');
            }
            if ($color) {
                $w->startElement('w:color');
                $w->writeAttribute('w:val', $color);
                $w->endElement();
            }
            $w->startElement('w:sz');
            $w->writeAttribute('w:val', (string) $sizeHalfPts);
            $w->endElement();
            $w->endElement();
            $w->startElement('w:t');
            $w->writeAttribute('xml:space', 'preserve');
            $w->text($text);
            $w->endElement();
            $w->endElement();
            $w->endElement();
        };

        $addImageDrawing = function (string $rId, int $docPrId, string $label) use ($w): void {
            $cx = 4200000; // ~11.6cm
            $cy = 2400000; // ~6.6cm
            $w->startElement('w:p');
            $w->startElement('w:r');
            $w->startElement('w:drawing');
            $w->startElement('wp:inline');
            $w->startElement('wp:extent');
            $w->writeAttribute('cx', (string) $cx);
            $w->writeAttribute('cy', (string) $cy);
            $w->endElement();
            $w->startElement('wp:docPr');
            $w->writeAttribute('id', (string) $docPrId);
            $w->writeAttribute('name', $label);
            $w->endElement();
            $w->startElement('a:graphic');
            $w->writeAttribute('xmlns:a', 'http://schemas.openxmlformats.org/drawingml/2006/main');
            $w->startElement('a:graphicData');
            $w->writeAttribute('uri', 'http://schemas.openxmlformats.org/drawingml/2006/picture');
            $w->startElement('pic:pic');
            $w->writeAttribute('xmlns:pic', 'http://schemas.openxmlformats.org/drawingml/2006/picture');
            $w->startElement('pic:nvPicPr');
            $w->startElement('pic:cNvPr');
            $w->writeAttribute('id', (string) $docPrId);
            $w->writeAttribute('name', $label);
            $w->endElement();
            $w->writeElement('pic:cNvPicPr');
            $w->endElement();
            $w->startElement('pic:blipFill');
            $w->startElement('a:blip');
            $w->writeAttribute('r:embed', $rId);
            $w->endElement();
            $w->startElement('a:stretch');
            $w->writeElement('a:fillRect');
            $w->endElement();
            $w->endElement();
            $w->startElement('pic:spPr');
            $w->startElement('a:xfrm');
            $w->startElement('a:off');
            $w->writeAttribute('x', '0');
            $w->writeAttribute('y', '0');
            $w->endElement();
            $w->startElement('a:ext');
            $w->writeAttribute('cx', (string) $cx);
            $w->writeAttribute('cy', (string) $cy);
            $w->endElement();
            $w->endElement();
            $w->startElement('a:prstGeom');
            $w->writeAttribute('prst', 'rect');
            $w->endElement();
            $w->endElement();
            $w->endElement();
            $w->endElement();
            $w->endElement();
            $w->endElement();
            $w->endElement();
            $w->endElement();
            $w->endElement();
        };

        $addPara('LAPORAN REVISI PROYEK SKL / UKK', true, 32, 'Calibri', '07133B');
        $addPara('Generated by SKL-Validator Automated Revision Pipeline', false, 18, 'Calibri', '475569');
        $addPara('');

        $addPara('Judul Proyek: '.$project->title, true, 24);
        $addPara('Murid / NISN: '.$project->user->name.' ('.($project->user->nisn ?: '-').') — Jurusan '.$project->rule->department_code);
        $addPara('Repositori GitHub: '.($project->repo_url ?: '-'));
        $addPara('Live Demo URL: '.($project->live_url ?: '-').' (HTTP '.($project->live_url_status ?: '-').')');
        $addPara('Skor Kesiapan Sidang: '.$project->readiness_score.'/100 | Token Verifikasi: '.$project->verification_token, true, 22, 'Calibri', '07133B');
        $addPara('');

        if ($project->revisionTickets->isEmpty()) {
            $addPara('Belum ada tiket revisi sidang yang tercatat untuk proyek ini.');
        } else {
            $drawId = 1;
            foreach ($project->revisionTickets as $index => $ticket) {
                $statusText = $ticket->is_resolved ? 'SELESAI' : 'TERBUKA';
                $addPara('Revisi #'.($index + 1)." [{$statusText}] — Penguji: {$ticket->examiner_name}", true, 24, 'Calibri', '0F172A');
                $addPara('Catatan Penguji: '.$ticket->issue_description);
                if ($ticket->resolution_notes) {
                    $addPara('Tindak Lanjut Murid: '.$ticket->resolution_notes);
                }
                if ($ticket->github_commit_sha) {
                    $addPara('Commit SHA: '.$ticket->github_commit_sha, true, 20, 'Consolas', '1D4ED8');
                }
                $assets = $ticketAssets[$ticket->id] ?? [];
                if (! empty($assets['before_rid'])) {
                    $addPara('Screenshot Before:', true, 20);
                    $addImageDrawing($assets['before_rid'], $drawId++, 'before_'.$ticket->id);
                }
                if (! empty($assets['after_rid'])) {
                    $addPara('Screenshot After:', true, 20);
                    $addImageDrawing($assets['after_rid'], $drawId++, 'after_'.$ticket->id);
                }
                if ($ticket->code_diff_snippet) {
                    $addPara('Git Diff Snippet:', true, 20);
                    foreach (explode("\n", $ticket->code_diff_snippet) as $line) {
                        $addPara($line, false, 18, 'Consolas', str_starts_with($line, '+') ? '15803D' : (str_starts_with($line, '-') ? 'B91C1C' : '334155'));
                    }
                }
                $addPara('');
            }
        }

        $w->endElement();
        $w->endElement();
        $w->endDocument();

        return $w->outputMemory();
    }
}
