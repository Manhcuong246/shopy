<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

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
        'phone',
        'address',
        'role',
        'avatar',
        'password',
    ];

    public const ROLE_ADMIN = 'admin';
    public const ROLE_EMPLOYEE = 'employee';
    public const ROLE_CUSTOMER = 'customer';

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isEmployee(): bool
    {
        return $this->role === self::ROLE_EMPLOYEE;
    }

    public function isAdminOrEmployee(): bool
    {
        return $this->isAdmin() || $this->isEmployee();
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
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ProductComment::class, 'user_id');
    }

    /** Tổng tiền đã tiêu (đơn đã giao) */
    public function getTotalSpent(): float
    {
        return (float) $this->orders()->where('status', 'delivered')->sum('total');
    }

    /** Rank: đồng 10tr, bạc 20tr, vàng 50tr */
    public function getRankLabel(): string
    {
        $total = $this->getTotalSpent();
        if ($total >= 50000000) {
            return 'vàng';
        }
        if ($total >= 20000000) {
            return 'bạc';
        }
        if ($total >= 10000000) {
            return 'đồng';
        }
        return '';
    }

    /** User đã mua sản phẩm này chưa (đơn đã giao) */
    public function hasPurchasedProduct(int $productId): bool
    {
        return $this->orders()
            ->where('status', 'delivered')
            ->whereHas('items', fn ($q) => $q->where('product_id', $productId))
            ->exists();
    }
}
