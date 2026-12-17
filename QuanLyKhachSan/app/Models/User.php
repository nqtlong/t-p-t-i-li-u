<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'avatar',
        'address',
        'date_of_birth',
        'gender',
        'role',
        'status',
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
            'date_of_birth' => 'date',
        ];
    }

    // User có nhiều đơn đặt phòng
    public function datphongs()
    {
        return $this->hasMany(\App\Models\DatPhong::class, 'user_id', 'id');
    }

    // User có nhiều chi tiết đặt phòng thông qua DatPhong
    public function bookings()
    {
        return $this->hasManyThrough(
            \App\Models\ChiTietDP::class,
            \App\Models\DatPhong::class,
            'user_id',        // foreign key trên DatPhong
            'datphong_id',    // foreign key trên ChiTietDP
            'id',             // primary key của User
            'id'              // primary key của DatPhong
        );
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar && file_exists(public_path('storage/' . $this->avatar))) {
            return asset('storage/' . $this->avatar);
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=52d3aa&color=fff&size=200';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isCustomer()
    {
        return $this->role === 'customer';
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    /** Tổng số booking */
    public function getTotalBookingsAttribute()
    {
        return $this->bookings()->count();
    }

    /** Booking đang active (đã hoặc chờ xác nhận) */
    public function getActiveBookingsAttribute()
    {
        return $this->bookings()
            ->whereHas('datphong', function ($query) {
                $query->whereIn('TrangThai', ['Đã xác nhận', 'Chờ xác nhận'])
                      ->where('NgayTraPhong', '>=', now());
            })
            ->count();
    }

    /** Tổng tiền đã chi tiêu */
    public function getTotalSpentAttribute()
    {
        return $this->bookings()
            ->whereHas('datphong', function ($query) {
                $query->where('TrangThai', 'Đã xác nhận');
            })
            ->sum('gia');
    }

    /** Scope: customers */
    public function scopeCustomers($query)
    {
        return $query->where('role', 'customer');
    }

    /** Scope: admins */
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    /** Scope: active users */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
