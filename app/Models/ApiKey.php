<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Override;

class ApiKey extends Model
{
    #[Override]
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    protected $fillable = ['user_id', 'name'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::creating(function (ApiKey $apiKey) {
            $apiKey->uuid = (string) Str::uuid();
            $apiKey->key = Str::random(40);
        });
    }
}
