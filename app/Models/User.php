<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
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
        'document',
        'phone',
        'status',
        'role',
        'last_payment_date',
        'expiration_date',
        'weight',
        'height',
        'birth_date',
        'emergency_contact',
        'emergency_phone',
        'medical_conditions',
        'gender',
        'slug',
    ];

    protected static function booted()
    {
        static::creating(function ($user) {
            if (!$user->slug && $user->name) {
                $user->slug = strtolower(str_replace(' ', '-', $user->name));
            }
        });

        static::updating(function ($user) {
            if ($user->isDirty('name') && !$user->isDirty('slug')) {
                $user->slug = strtolower(str_replace(' ', '-', $user->name));
            }
        });
    }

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
            'last_payment_date' => 'date',
            'expiration_date' => 'date',
            'birth_date' => 'date',
        ];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && $this->expiration_date && $this->expiration_date->isFuture();
    }

    public function getIsAdminAttribute(): bool
    {
        return $this->role === 'admin';
    }

    public function getUsernameSlugAttribute(): string
    {
        return strtolower(str_replace(' ', '-', $this->name));
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
