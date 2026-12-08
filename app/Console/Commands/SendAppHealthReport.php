<?php

namespace App\Console\Commands;

use App\Services\TelegramService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;

#[Signature('app:send-health-report')]
#[Description('Send application statistics, database info, and performance metrics to Telegram.')]
class SendAppHealthReport extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(TelegramService $telegram): int
    {
        $message = $this->buildReport();

        try {
            $response = $telegram->sendMessage($message, ['parse_mode' => 'Markdown']);
        } catch (ConnectionException $exception) {
            $this->error('Failed to send health report (connection error): '.$exception->getMessage());

            return self::FAILURE;
        }

        if (! $response->ok() || ! (bool) $response->json('ok')) {
            $this->error('Failed to send health report: '.$response->body());

            return self::FAILURE;
        }

        $this->info('Health report sent to Telegram.');

        return self::SUCCESS;
    }

    /**
     * Build the human-readable health report message.
     */
    private function buildReport(): string
    {
        $lines = [
            '🩺 *Application Health Report*',
            '━━━━━━━━━━━━━━━━━━━━',
            '',
            '*App*',
            '▪️ Name: '.config('app.name'),
            '▪️ Environment: '.config('app.env'),
            '▪️ Debug: '.var_export(config('app.debug'), true),
            '▪️ URL: '.config('app.url'),
            '▪️ Timezone: '.config('app.timezone'),
            '',
            '*System Load*',
            '▪️ CPU Load (1/5/15m): '.$this->cpuLoad(),
            '▪️ Memory Usage: '.$this->memoryUsage(),
            '▪️ Uptime: '.$this->uptime(),
            '▪️ PHP: '.PHP_VERSION,
            '▪️ Laravel: '.app()->version(),
            '▪️ Server Time: '.now()->toDateTimeString(),
        ];

        return implode("\n", $lines).$this->databaseInfo();
    }

    /**
     * Build the database information section.
     */
    private function databaseInfo(): string
    {
        return "\n\n*Database*\n"
            ."\n"
            .'▪️ Connection: '.config('database.default')."\n"
            .'▪️ Driver: '.DB::connection()->getDriverName()."\n"
            .'▪️ Database: '.DB::connection()->getDatabaseName()."\n"
            .'▪️ Tables: '.count(DB::select('select name from sqlite_master where type = "table"'));
    }

    /**
     * Read the 1-minute CPU load average.
     */
    private function cpuLoad(): string
    {
        $load = function_exists('sys_getloadavg') ? sys_getloadavg() : null;

        if (! $load) {
            return 'N/A';
        }

        return implode(' / ', array_map(fn ($value) => number_format((float) $value, 2), $load));
    }

    /**
     * Format the current memory usage of the PHP process.
     */
    private function memoryUsage(): string
    {
        return sprintf(
            '%s (peak %s)',
            $this->formatBytes(memory_get_usage(true)),
            $this->formatBytes(memory_get_peak_usage(true)),
        );
    }

    /**
     * Read the system uptime (Linux/Unix only).
     */
    private function uptime(): string
    {
        if (! function_exists('shell_exec')) {
            return 'N/A';
        }

        $uptime = @shell_exec('uptime -p 2>&1');

        return is_string($uptime) && trim($uptime) !== '' ? trim($uptime) : 'N/A';
    }

    /**
     * Convert a byte count into a human-readable string.
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $index = $bytes > 0 ? (int) floor(log($bytes, 1024)) : 0;

        return round($bytes / (1024 ** $index), 2).' '.$units[$index];
    }
}
