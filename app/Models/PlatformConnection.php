<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlatformConnection extends Model
{
    protected $guarded = [];
    protected $casts = [
        'metadata' => 'array',
        'token_expires_at' => 'datetime'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired(): bool
    {
        if (!$this->token_expires_at) {
            return false;
        }

        return $this->token_expires_at->isPast();
    }


    public function getMetadata(string $key = null, $default = null)
    {
        if ($key === null) {
            return $this->metadata;
        }

        return data_get($this->metadata, $key, $default);
    }

    public function getToken(): string
    {
        if ($this->token_expires_at && $this->token_expires_at->isPast()) {
            $this->refresh_token();
        }
        return $this->access_token;
    }
}
