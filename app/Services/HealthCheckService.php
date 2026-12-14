<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class HealthCheckService
{
    public function checkLiveUrl(?string $url): array
    {
        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return [
                'ok' => false,
                'status' => null,
                'latency_ms' => null,
                'message' => 'URL Live Demo belum diisi atau format tidak valid.',
            ];
        }

        $parts = parse_url($url);
        $scheme = strtolower($parts['scheme'] ?? '');
        $host = strtolower($parts['host'] ?? '');

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            return [
                'ok' => false,
                'status' => null,
                'latency_ms' => null,
                'message' => 'Skema URL harus http:// atau https://.',
            ];
        }

        // Prevent SSRF to cloud metadata or internal loopback
        if (in_array($host, ['169.254.169.254', 'metadata.google.internal', 'localhost', '127.0.0.1', '::1'], true)) {
            return [
                'ok' => false,
                'status' => null,
                'latency_ms' => null,
                'message' => 'URL lokal atau metadata internal tidak dapat diperiksa oleh server linter.',
            ];
        }

        $start = microtime(true);
        try {
            $response = Http::timeout(8)
                ->withHeaders(['User-Agent' => 'SKL-Validator-Bot/1.0'])
                ->get($url);

            $latency = (int) round((microtime(true) - $start) * 1000);
            $status = $response->status();

            return [
                'ok' => $status === 200,
                'status' => $status,
                'latency_ms' => $latency,
                'message' => $status === 200
                    ? "Live Demo merespons HTTP 200 OK ({$latency} ms)."
                    : "Live Demo merespons HTTP {$status} (wajib 200 OK).",
            ];
        } catch (\Throwable $e) {
            $latency = (int) round((microtime(true) - $start) * 1000);

            return [
                'ok' => false,
                'status' => 0,
                'latency_ms' => $latency,
                'message' => 'Gagal menghubungi Live URL: '.$e->getMessage(),
            ];
        }
    }

    /**
     * @return array{owner: string, repo: string}|null
     */
    public function parseGitHubRepo(?string $repoUrl): ?array
    {
        if (! $repoUrl) {
            return null;
        }

        if (preg_match('#github\.com/([A-Za-z0-9_.-]+)/([A-Za-z0-9_.-]+?)(?:\.git)?/?$#i', trim($repoUrl), $m)) {
            return [
                'owner' => $m[1],
                'repo' => $m[2],
            ];
        }

        return null;
    }

    public function checkGitHubRepo(?string $repoUrl): array
    {
        $parsed = $this->parseGitHubRepo($repoUrl);
        if (! $parsed) {
            return [
                'is_public' => false,
                'has_readme' => false,
                'default_branch' => null,
                'last_commit_sha' => null,
                'stars' => 0,
                'checked_at' => now()->toIso8601String(),
                'message' => 'Format URL repositori GitHub tidak valid (contoh: https://github.com/user/repo).',
            ];
        }

        $base = "https://api.github.com/repos/{$parsed['owner']}/{$parsed['repo']}";
        $headers = [
            'User-Agent' => 'SKL-Validator-Bot/1.0',
            'Accept' => 'application/vnd.github+json',
        ];

        try {
            $repoRes = Http::timeout(8)->withHeaders($headers)->get($base);
            if (! $repoRes->successful()) {
                return [
                    'is_public' => false,
                    'has_readme' => false,
                    'default_branch' => null,
                    'last_commit_sha' => null,
                    'stars' => 0,
                    'checked_at' => now()->toIso8601String(),
                    'message' => "Repositori tidak ditemukan atau bersifat private (HTTP {$repoRes->status()}).",
                ];
            }

            $repoData = $repoRes->json();
            $isPublic = ! ($repoData['private'] ?? false);

            $readmeRes = Http::timeout(6)->withHeaders($headers)->get("{$base}/readme");
            $hasReadme = $readmeRes->successful();

            $commitsRes = Http::timeout(6)->withHeaders($headers)->get("{$base}/commits", ['per_page' => 1]);
            $lastSha = $commitsRes->successful() ? ($commitsRes->json('0.sha') ?? null) : null;

            return [
                'is_public' => $isPublic,
                'has_readme' => $hasReadme,
                'default_branch' => $repoData['default_branch'] ?? 'main',
                'last_commit_sha' => $lastSha ? substr($lastSha, 0, 12) : null,
                'stars' => (int) ($repoData['stargazers_count'] ?? 0),
                'checked_at' => now()->toIso8601String(),
                'message' => $isPublic && $hasReadme
                    ? 'Repositori publik valid & README.md terdeteksi.'
                    : ($isPublic ? 'Repositori publik, namun README.md belum ditemukan.' : 'Repositori masih private.'),
            ];
        } catch (\Throwable $e) {
            return [
                'is_public' => false,
                'has_readme' => false,
                'default_branch' => null,
                'last_commit_sha' => null,
                'stars' => 0,
                'checked_at' => now()->toIso8601String(),
                'message' => 'Tidak dapat menjangkau GitHub API: '.$e->getMessage(),
            ];
        }
    }

    public function fetchGitCommitDiff(?string $repoUrl, string $commitSha): array
    {
        $parsed = $this->parseGitHubRepo($repoUrl);
        $sha = trim($commitSha);

        if (! $parsed || $sha === '') {
            return [
                'ok' => false,
                'diff' => null,
                'message' => 'URL GitHub proyek atau Commit SHA belum valid.',
            ];
        }

        $url = "https://api.github.com/repos/{$parsed['owner']}/{$parsed['repo']}/commits/{$sha}";
        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'SKL-Validator-Bot/1.0',
                    'Accept' => 'application/vnd.github+json',
                ])
                ->get($url);

            if (! $response->successful()) {
                return [
                    'ok' => false,
                    'diff' => null,
                    'message' => "Commit {$sha} tidak ditemukan di GitHub (HTTP {$response->status()}).",
                ];
            }

            $files = $response->json('files') ?? [];
            $commitMsg = $response->json('commit.message') ?? '';
            $chunks = [];
            if ($commitMsg) {
                $chunks[] = "# Commit: {$sha} — ".strtok($commitMsg, "\n");
            }
            foreach (array_slice($files, 0, 5) as $file) {
                $filename = $file['filename'] ?? 'unknown';
                $patch = $file['patch'] ?? '[Binary or large diff omitted]';
                $chunks[] = "--- a/{$filename}\n+++ b/{$filename}\n{$patch}";
            }

            return [
                'ok' => true,
                'diff' => implode("\n\n", $chunks),
                'message' => 'Diff kode berhasil ditarik dari GitHub API ('.count($files).' file berubah).',
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'diff' => null,
                'message' => 'Gagal menarik Git Diff: '.$e->getMessage(),
            ];
        }
    }
}
