<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'avatar',
        'username',
        'email',
        'password',
        'role_id',
        'wants_manager',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'wants_manager'     => 'boolean',
    ];

    public function setPasswordAttribute($password)
    {
        $this->attributes['password'] = bcrypt($password);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function isAdmin()
    {
        return (int) $this->role->code === (int) Role::ADMIN_CODE;
    }

    public function isManager()
    {
        return (int) $this->role->code === (int) Role::MANAGER_CODE;
    }

    public function isCustomer()
    {
        return (int) $this->role->code === (int) Role::CUSTOMER_CODE;
    }

    // ✅ Helper សម្រាប់ get avatar URL
    public function avatarUrl()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return asset('images/default-avatar.png');
    }
}