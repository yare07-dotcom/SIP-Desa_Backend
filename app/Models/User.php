<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'role',
        'role_label',
        'name',
        'initials',
        'email',
        'nik',
        'masked_nik',
        'alamat',
        'rt_scope',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Format user payload matching frontend authService expectations.
     */
    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'role' => $this->role,
            'roleLabel' => $this->role_label,
            'name' => $this->name,
            'initials' => $this->initials,
            'email' => $this->email,
            'nik' => $this->nik,
            'maskedNik' => $this->masked_nik,
            'alamat' => $this->alamat,
            'rtScope' => $this->rt_scope,
            'isDemo' => false,
        ];
    }
}
