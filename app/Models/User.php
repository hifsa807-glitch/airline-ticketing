<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

   protected $fillable = [
    'name',
    'email',
    'password',
    'role',
];

// Role check functions
public function isAdmin()
{
    return $this->role === 'admin';
}

public function isStaff()
{
    return $this->role === 'staff';
}

public function isUser()
{
    return $this->role === 'user';
}

// Relationships
public function tickets()
{
    return $this->hasMany(\App\Models\Ticket::class);
}

public function assignedTickets()
{
    return $this->hasMany(\App\Models\Ticket::class, 'assigned_to');
}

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

        public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

}