<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::updated(function (User $user): void {
            if ($user->wasChanged('role')) {
                AuditLog::record('user.role_changed', $user, [
                    'email' => $user->email,
                    'old_role' => $user->getOriginal('role'),
                    'new_role' => $user->role,
                ]);
            }
        });
    }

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
            'is_active' => 'boolean',
        ];
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    public function foodcourt()
    {
        return $this->belongsTo(Foodcourt::class);
    }

    public function isSuperadmin()
    {
        return $this->role === 'superadmin';
    }

    public function isOwner()
    {
        return $this->role === 'owner';
    }

    public function isMerchant()
    {
        return $this->role === 'merchant';
    }
}
