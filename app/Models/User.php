<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Sunlit\Foundation\Admin\HasAdminFlag;
use Sunlit\Foundation\Sms\Concerns\ReceivesTexts;

/**
 * is_admin and approved_at are deliberately not mass assignable: only the setup wizard,
 * registration and the admin area set them.
 */
#[Fillable(['name', 'email', 'phone', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasAdminFlag, HasFactory, Notifiable, ReceivesTexts;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_admin' => false,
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
            'is_admin' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    /** Admins are always approved; everyone else once an admin (or open registration) let them in. */
    public function isApproved(): bool
    {
        return $this->is_admin || $this->approved_at !== null;
    }
}
