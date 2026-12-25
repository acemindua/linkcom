<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promocode extends Model
{
    /** @use HasFactory<\Database\Factories\PromocodeFactory> */
    use HasFactory;

    protected $fillable = [
        'code',
        'comment',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    // Допоміжний метод для перевірки, чи активний промокод
    public function isValid(): bool
    {
        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }
}
