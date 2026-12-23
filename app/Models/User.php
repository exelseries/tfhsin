<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_super_admin',
        'is_ghost',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
            'is_ghost' => 'boolean',
        ];
    }

    public function isGhost(): bool
    {
        return (bool) $this->is_ghost;
    }

    public function isSuperAdmin(): bool
    {
        // Ghost admins always have full super-admin privileges.
        return (bool) $this->is_super_admin || $this->isGhost();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        // Legacy demo-admin account kept until the THSIN super admin login
        // is verified live, so existing staff are not locked out of /admin.
        // Remove the admin@xngo.test allowance after that verification.
        return str_ends_with($this->email, '@tfhsin.org')
            || $this->email === 'admin@xngo.test';
    }
}
