<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Domain extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'url',
        'is_active',
        'last_checked_at',
        'last_status',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_checked_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function settings(): HasOne
    {
        return $this->hasOne(DomainSetting::class);
    }

    public function checkLogs(): HasMany
    {
        return $this->hasMany(CheckLog::class);
    }

    public function latestLog(): HasOne
    {
        return $this->hasOne(CheckLog::class)->latestOfMany('checked_at');
    }

    public function isUp(): bool
    {
        return $this->last_status === 'up';
    }

    public function isDown(): bool
    {
        return $this->last_status === 'down';
    }

    public function needsCheck(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if (!$this->last_checked_at) {
            return true;
        }

        $interval = $this->settings?->check_interval ?? 5;

        return $this->last_checked_at->addMinutes($interval)->isPast();
    }
}
