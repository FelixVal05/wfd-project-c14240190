<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function topups()
    {
        return $this->hasMany(Topup::class);
    }

    public function isSwitched(): bool
    {
        return $this->role !== $this->original_role;
    }

    public function ban()
    {
        return $this->hasOne(Ban::class)->where('banned_until', '>', now());
    }

    public function isBanned(): bool
    {
        return $this->ban()->exists();
    }

    public function isCS(): bool
    {
        return $this->role === 'customer_support';
    }
}
