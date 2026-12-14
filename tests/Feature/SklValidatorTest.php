<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\SubmissionRule;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class SklValidatorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_landing_page_and_simulator_api_work(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Bereskan Berkas SKL');

        $res = $this->postJson('/api/simulate-check', [
            'department_code' => 'RPL',
            'video_duration_sec' => 120,
            'video_size_mb' => 45,
            'has_audio' => true,
        ]);

        $res->assertOk()
            ->assertJsonStructure(['score', 'verdict', 'naming_preview', 'checks']);
        $this->assertGreaterThanOrEqual(80, $res->json('score'));
    }

    public function test_kaprog_can_manage_rules_and_student_cannot(): void
    {
        $student = User::where('role', User::ROLE_STUDENT)->firstOrFail();
        $kaprog = User::where('role', User::ROLE_KAPROG)->firstOrFail();

        $this->actingAs($student)
            ->post('/rules', [
                'department_code' => 'TEST',
                'department_name' => 'Test Dept',
                'naming_pattern' => '[{NISN}]_{PROJECT}',
                'max_video_mb' => 100,
                'min_video_sec' => 30,
                'max_video_sec' => 180,
                'min_resolution_height' => 720,
                'required_artifacts' => ['video_demo'],
            ])
            ->assertStatus(403);

        $this->actingAs($kaprog)
            ->post('/rules', [
                'department_code' => 'SIJA',
                'department_name' => 'Sistem Informasi Jaringan',
                'naming_pattern' => '[{NISN}]_{NAME}_{PROJECT}',
                'max_video_mb' => 120,
                'min_video_sec' => 60,
                'max_video_sec' => 300,
                'min_resolution_height' => 720,
                'required_artifacts' => ['video_demo', 'documentation'],
                'require_audio_track' => '1',
                'require_readme' => '1',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('submission_rules', ['department_code' => 'SIJA']);
    }

    public function test_chunked_upload_assembly_and_zip_bundle_with_manifest(): void
    {
        Storage::fake('local');

        $student = User::where('email', 'rafi.rpl@smk-it.sch.id')->firstOrFail();
        $rule = SubmissionRule::where('department_code', 'RPL')->firstOrFail();

        $project = Project::create([
            'user_id' => $student->id,
            'rule_id' => $rule->id,
            'title' => 'Inventory Lab RPL',
        ]);

        // Simulate 2 chunks uploaded
        $init = $this->actingAs($student)->postJson("/api/projects/{$project->id}/uploads/init", [
            'artifact_type' => 'documentation',
            'original_filename' => 'manual.pdf',
            'mime_type' => 'application/pdf',
            'total_size' => 1024,
            'chunk_size' => 65536,
            'total_chunks' => 2,
        ])->assertOk();

        $uuid = $init->json('upload_uuid');

        $this->actingAs($student)->postJson("/api/uploads/{$uuid}/chunk", [
            'chunk_index' => 0,
            'chunk' => UploadedFile::fake()->createWithContent('p0.part', str_repeat('A', 512)),
        ])->assertOk();

        $this->actingAs($student)->postJson("/api/uploads/{$uuid}/chunk", [
            'chunk_index' => 1,
            'chunk' => UploadedFile::fake()->createWithContent('p1.part', str_repeat('B', 512)),
        ])->assertOk();

        $complete = $this->actingAs($student)->postJson("/api/uploads/{$uuid}/complete")->assertOk();
        $this->assertEquals('passed', $complete->json('artifact.linter_status'));
        $this->assertStringContainsString('[0074819201]_RAFI_PRATAMA_INVENTORY_LAB_RPL_DOCUMENTATION.pdf', $complete->json('artifact.standardized_filename'));

        // Build ZIP Bundle + SHA-256 manifest
        $bundleRes = $this->actingAs($student)->postJson("/projects/{$project->id}/bundle")->assertOk();
        $this->assertNotEmpty($bundleRes->json('bundle_sha256'));

        $project->refresh();
        $zipAbs = Storage::disk('local')->path($project->bundle_path);
        $this->assertFileExists($zipAbs);

        $zip = new ZipArchive;
        $this->assertTrue($zip->open($zipAbs) === true);
        $this->assertNotFalse($zip->locateName('manifest.json'));
        $zip->close();
    }

    public function test_revision_exports_pdf_and_docx_and_examiner_qr_verification(): void
    {
        $student = User::where('email', 'rafi.rpl@smk-it.sch.id')->firstOrFail();
        $examiner = User::where('role', User::ROLE_EXAMINER)->firstOrFail();
        $project = Project::where('user_id', $student->id)->firstOrFail();

        $pdf = $this->actingAs($student)->get("/projects/{$project->id}/revisions/export/pdf");
        $pdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdf->getContent());

        $docx = $this->actingAs($student)->get("/projects/{$project->id}/revisions/export/docx");
        $docx->assertOk();
        $this->assertStringContainsString('wordprocessingml.document', (string) $docx->headers->get('content-type'));
        $this->assertStringStartsWith('PK', $docx->getContent());

        $this->actingAs($examiner)->post("/examiner/projects/{$project->id}/approve")->assertRedirect();
        $this->get("/verify/{$project->verification_token}")->assertOk()->assertSee($project->title);
    }

    public function test_authenticated_workspaces_render_cleanly(): void
    {
        $student = User::where('email', 'rafi.rpl@smk-it.sch.id')->firstOrFail();
        $examiner = User::where('role', User::ROLE_EXAMINER)->firstOrFail();
        $kaprog = User::where('role', User::ROLE_KAPROG)->firstOrFail();
        $project = Project::where('user_id', $student->id)->firstOrFail();

        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();

        $this->actingAs($student)->get('/projects')->assertOk()->assertSee($project->title);
        $this->actingAs($student)->get("/projects/{$project->id}")->assertOk()->assertSee('Chunked Upload');
        $this->actingAs($student)->get("/projects/{$project->id}/revisions")->assertOk()->assertSee('Git Diff');
        $this->actingAs($student)->get("/projects/{$project->id}/card")->assertOk()->assertSee($project->verification_token);

        $this->actingAs($examiner)->get('/examiner')->assertOk()->assertSee('Panel Penguji');
        $this->actingAs($kaprog)->get('/rules')->assertOk()->assertSee('Dynamic Rule Engine');
    }

    public function test_video_linter_rejects_silent_mp4_without_audio_track(): void
    {
        Storage::fake('local');

        $student = User::where('email', 'rafi.rpl@smk-it.sch.id')->firstOrFail();
        $rule = SubmissionRule::where('department_code', 'RPL')->firstOrFail();
        $project = Project::create([
            'user_id' => $student->id,
            'rule_id' => $rule->id,
            'title' => 'Silent Video Check',
        ]);

        // Minimal MP4 box payload containing moov + mvhd (120s) + vide, WITHOUT 'soun' audio track
        $mvhd = 'mvhd'.str_repeat("\x00", 12).pack('N', 1000).pack('N', 120000);
        $silentMp4 = 'ftypisommoov'.$mvhd.'trakvide';

        $init = $this->actingAs($student)->postJson("/api/projects/{$project->id}/uploads/init", [
            'artifact_type' => 'video_demo',
            'original_filename' => 'silent_demo.mp4',
            'mime_type' => 'video/mp4',
            'total_size' => strlen($silentMp4),
            'chunk_size' => 65536,
            'total_chunks' => 1,
        ])->assertOk();

        $uuid = $init->json('upload_uuid');

        $this->actingAs($student)->postJson("/api/uploads/{$uuid}/chunk", [
            'chunk_index' => 0,
            'chunk' => UploadedFile::fake()->createWithContent('silent.part', $silentMp4),
        ])->assertOk();

        $complete = $this->actingAs($student)->postJson("/api/uploads/{$uuid}/complete")->assertOk();
        $this->assertEquals('failed', $complete->json('artifact.linter_status'));
    }
}
