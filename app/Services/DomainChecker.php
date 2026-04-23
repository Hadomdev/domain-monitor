<?php

namespace App\Services;

use App\Models\CheckLog;
use App\Models\Domain;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DomainChecker
{
    public function check(Domain $domain): CheckLog
    {
        $settings = $domain->settings;
        $method = $settings?->check_method ?? 'GET';
        $timeout = $settings?->request_timeout ?? 10;

        $startTime = microtime(true);
        $status = 'down';
        $responseCode = null;
        $responseTime = null;
        $errorMessage = null;

        try {
            $response = Http::timeout($timeout)
                ->withUserAgent('DomainMonitor/1.0')
                ->withOptions(['verify' => false])
                ->send($method, $domain->url);

            $responseTime = round(microtime(true) - $startTime, 3);
            $responseCode = $response->status();
            $status = $response->successful() || $response->redirect() ? 'up' : 'down';
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $responseTime = round(microtime(true) - $startTime, 3);
            $errorMessage = 'Connection error: ' . $e->getMessage();
        } catch (\Exception $e) {
            $responseTime = round(microtime(true) - $startTime, 3);
            $errorMessage = $e->getMessage();
            Log::warning("Domain check failed for {$domain->url}: {$e->getMessage()}");
        }

        $log = CheckLog::create([
            'domain_id' => $domain->id,
            'status' => $status,
            'response_code' => $responseCode,
            'response_time' => $responseTime,
            'error_message' => $errorMessage,
            'checked_at' => now(),
        ]);

        $domain->update([
            'last_checked_at' => now(),
            'last_status' => $status,
        ]);

        return $log;
    }
}
