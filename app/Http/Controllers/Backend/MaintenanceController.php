<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MaintenanceController extends Controller
{
    private const MAX_READ_BYTES = 196608; // 192 KB tail limit (safe for huge log files)
    private const MAX_ENTRIES = 20;

    public function index()
    {
        return view('backend.admin.maintenance', [
            'logMeta' => $this->getLogMeta(),
            'cacheStatus' => $this->getCacheStatus(),
            'logEntries' => null,
            'logFilter' => 'all',
        ]);
    }

    public function readLogs(Request $request)
    {
        $filter = in_array($request->input('level'), ['all', 'error'], true)
            ? (string) $request->input('level')
            : 'all';

        $logMeta = $this->getLogMeta();
        $entries = $this->parseTailEntries($filter);

        return view('backend.admin.maintenance', [
            'logMeta' => $logMeta,
            'cacheStatus' => $this->getCacheStatus(),
            'logEntries' => $entries,
            'logFilter' => $filter,
        ]);
    }

    public function migrate()
    {
        Artisan::call('migrate', ['--force' => true]);

        return back()->with('success', 'Migration berhasil dijalankan.');
    }

    public function clearCache()
    {
        Artisan::call('optimize:clear');

        return back()->with('success', 'Cache berhasil dibersihkan.');
    }

    public function optimize()
    {
        $succeeded = [];
        $failed = [];

        if (app()->configurationIsCached()) {
            try {
                Artisan::call('config:clear');
            } catch (\Throwable $e) {
                Log::warning('Maintenance optimize config:clear gagal: ' . $e->getMessage(), ['exception' => $e]);
            }
        }

        $commands = [
            'Config' => 'config:cache',
            'Route' => 'route:cache',
            'View' => 'view:cache',
        ];

        foreach ($commands as $label => $command) {
            try {
                Artisan::call($command);
                $succeeded[] = $label;
            } catch (\Throwable $e) {
                Log::warning("Maintenance optimize {$command} gagal: " . $e->getMessage(), ['exception' => $e]);
                $failed[] = "{$label}: " . $e->getMessage();
            }
        }

        if (empty($failed)) {
            return back()->with('success', 'Optimize Cache berhasil dijalankan (Config, Route, dan View sudah di-cache).');
        }

        $message = 'Sebagian Optimize Cache gagal.';
        if (!empty($succeeded)) {
            $message .= ' Berhasil: ' . implode(', ', $succeeded) . '.';
        }
        $message .= ' Gagal: ' . implode(' | ', $failed);

        return back()->with('error', $message);
    }

    public function fixQrTokens()
    {
        $users = User::where('role', 'mahasiswa')->get();
        $count = 0;
        foreach ($users as $user) {
            if (empty($user->qr_token) || strlen($user->qr_token) < 30) {
                $user->qr_token = (string) Str::uuid();
                $user->save();
                $count++;
            }
        }

        return back()->with('success', "Berhasil men-generate QR Token untuk $count mahasiswa lama!");
    }

    public function gitReset()
    {
        try {
            shell_exec('git reset --hard HEAD 2>&1');

            return back()->with('success', 'Perubahan lokal di server berhasil dibuang. Sekarang silakan coba PUSH/DEPLOY lagi dari cPanel!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal melakukan reset: ' . $e->getMessage());
        }
    }

    public function clearServerCache()
    {
        Artisan::call('view:clear');
        Artisan::call('cache:clear');
        Artisan::call('config:clear');

        return back()->with('success', 'Server cache (view/cache/config) berhasil dibersihkan.');
    }

    /**
     * @return array{config_cached: bool, routes_cached: bool, views_cached_count: int}
     */
    private function getCacheStatus(): array
    {
        return [
            'config_cached' => app()->configurationIsCached(),
            'routes_cached' => app()->routesAreCached(),
            'views_cached_count' => count(glob(storage_path('framework/views/*.php')) ?: []),
        ];
    }

    public function clearLogs()
    {
        $path = storage_path('logs/laravel.log');
        if (is_file($path) && is_writable($path)) {
            file_put_contents($path, '');

            return redirect()->route('backend.admin.maintenance')
                ->with('success', 'File storage/logs/laravel.log berhasil dikosongkan.');
        }

        return redirect()->route('backend.admin.maintenance')
            ->with('error', 'File laravel.log tidak ditemukan atau tidak bisa ditulis.');
    }

    /**
     * @return array{exists: bool, size_human: string, updated_at: ?string, app_env: string, app_debug: bool}
     */
    private function getLogMeta(): array
    {
        $path = storage_path('logs/laravel.log');
        $exists = is_file($path);
        $bytes = $exists ? (int) filesize($path) : 0;

        return [
            'exists' => $exists,
            'size_human' => $this->formatBytes($bytes),
            'updated_at' => $exists ? date('d M Y, H:i:s', (int) filemtime($path)) : null,
            'app_env' => (string) config('app.env', 'production'),
            'app_debug' => (bool) config('app.debug', false),
        ];
    }

    /**
     * Read only the tail bytes of laravel.log and parse into newest-first entries.
     *
     * @return array<int, array{timestamp: string, env: string, level: string, message: string, trace: string, raw: string}>
     */
    private function parseTailEntries(string $filter): array
    {
        $path = storage_path('logs/laravel.log');
        if (!is_file($path) || !is_readable($path)) {
            return [];
        }

        $size = (int) filesize($path);
        if ($size === 0) {
            return [];
        }

        $readBytes = min($size, self::MAX_READ_BYTES);
        $fp = fopen($path, 'rb');
        if ($fp === false) {
            return [];
        }

        try {
            fseek($fp, -$readBytes, SEEK_END);
            $chunk = (string) fread($fp, $readBytes);
        } finally {
            fclose($fp);
        }

        // Split on Laravel timestamp headers: [YYYY-MM-DD HH:MM:SS] env.LEVEL:
        $pattern = '/^\[(\d{4}-\d{2}-\d{2}\s+\d{2}:\d{2}:\d{2})\]\s+([a-zA-Z0-9_.-]+)\.([A-Z]+):\s*/m';
        $matches = [];
        preg_match_all($pattern, $chunk, $matches, PREG_OFFSET_CAPTURE);

        if (empty($matches[0])) {
            $trimmed = trim($chunk);
            if ($trimmed === '') {
                return [];
            }

            return [[
                'timestamp' => '-',
                'env' => (string) config('app.env', 'production'),
                'level' => 'RAW',
                'message' => mb_strimwidth(strtok($trimmed, "\n") ?: $trimmed, 0, 220, '...'),
                'trace' => mb_strimwidth($trimmed, 0, 4000, "\n... (terpotong)"),
                'raw' => mb_strimwidth($trimmed, 0, 4000, "\n... (terpotong)"),
            ]];
        }

        $entries = [];
        $total = count($matches[0]);

        for ($i = 0; $i < $total; $i++) {
            $headerStart = $matches[0][$i][1];
            $bodyStart = $headerStart + strlen($matches[0][$i][0]);
            $nextStart = ($i + 1 < $total) ? $matches[0][$i + 1][1] : strlen($chunk);

            $timestamp = $matches[1][$i][0];
            $env = $matches[2][$i][0];
            $level = strtoupper($matches[3][$i][0]);
            $body = trim(substr($chunk, $bodyStart, $nextStart - $bodyStart));

            if ($filter === 'error' && !in_array($level, ['ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY'], true)) {
                continue;
            }

            $lines = preg_split("/\r\n|\n|\r/", $body) ?: [$body];
            $headline = trim((string) ($lines[0] ?? ''));
            $trace = count($lines) > 1 ? trim(implode("\n", array_slice($lines, 1))) : '';

            if (strlen($trace) > 4500) {
                $trace = substr($trace, 0, 4500) . "\n... (stack trace dipersingkat)";
            }

            $raw = "[{$timestamp}] {$env}.{$level}: {$headline}" . ($trace !== '' ? "\n{$trace}" : '');

            $entries[] = [
                'timestamp' => $timestamp,
                'env' => $env,
                'level' => $level,
                'message' => $headline,
                'trace' => $trace,
                'raw' => $raw,
            ];
        }

        $entries = array_reverse($entries);

        return array_slice($entries, 0, self::MAX_ENTRIES);
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes . ' B';
        }
        if ($bytes < 1048576) {
            return number_format($bytes / 1024, 1, ',', '.') . ' KB';
        }

        return number_format($bytes / 1048576, 2, ',', '.') . ' MB';
    }
}

