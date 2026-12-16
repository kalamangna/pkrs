<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'password', 'role', 'innovation_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'innovation_id' => 'integer',
        ];
    }

    public function innovation(): BelongsTo
    {
        return $this->belongsTo(Innovation::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function canManageIkanLele(): bool
    {
        return $this->isSuperAdmin() || $this->innovation?->slug === 'ikan-lele';
    }

    public function canManageInnovation(Innovation $innovation): bool
    {
        return $this->isSuperAdmin() || $this->innovation_id === $innovation->id;
    }
}
