<?php

namespace App\Traits;

use App\Models\TrafficLog;

trait TrackTraffic {
    public function trackView($source = 'Direct') {
        TrafficLog::create([
            'ip' => request()->ip(),
            'source' => request()->get('ref') ?? $source,
            'url' => request()->fullUrl(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}