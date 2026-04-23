<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DomainSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'domain_id',
        'check_interval',
        'request_timeout',
        'check_method',
    ];

    protected $casts = [
        'check_interval' => 'integer',
        'request_timeout' => 'integer',
    ];

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }
}
