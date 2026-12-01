<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ApiKey extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'abilities' => 'array',
        'is_active' => 'boolean',
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            });
    }

    /**
     * Generate a new API Key record and return both the model and the plain-text key.
     */
    public static function generate(string $name, ?int $userId = null, ?int $expiresInDays = null, ?array $abilities = null): array
    {
        $prefix = 'avr_live_';
        $random = Str::random(40);
        $plainKey = $prefix . $random;
        $hashedKey = hash('sha256', $plainKey);
        $lastFour = substr($plainKey, -4);
        $expiresAt = $expiresInDays ? now()->addDays($expiresInDays) : null;

        $record = static::create([
            'user_id' => $userId,
            'name' => $name,
            'key' => $hashedKey,
            'prefix' => $prefix,
            'last_four' => $lastFour,
            'abilities' => $abilities,
            'expires_at' => $expiresAt,
            'is_active' => true,
        ]);

        return [
            'record' => $record,
            'plain_key' => $plainKey,
        ];
    }

    /**
     * Get masked display key e.g. avr_live_••••••••4b8c
     */
    public function getMaskedKeyAttribute(): string
    {
        return $this->prefix . '••••••••••••••••' . $this->last_four;
    }
}

