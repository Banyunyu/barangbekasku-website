<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
        'password',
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
        ];
    }

    // Relasi untuk produk yang dijual user
    public function products()
    {
        return $this->hasMany(Product::class, 'user_id');
    }

    // Relasi untuk keranjang aktif
    public function activeCart()
    {
        return $this->hasOne(Cart::class)->where('status', 'active');
    }

    // Relasi untuk transaksi sebagai pembeli
    public function transactionsAsBuyer()
    {
        return $this->hasMany(Transaction::class, 'buyer_id');
    }

    // Relasi untuk transaksi sebagai penjual
    public function transactionsAsSeller()
    {
        return $this->hasMany(Transaction::class, 'seller_id');
    }

    // Helper untuk mendapatkan keranjang aktif atau buat baru
    public function getCartAttribute()
    {
        $cart = $this->activeCart;
        if (!$cart) {
            $cart = Cart::create([
                'user_id' => $this->id,
                'status' => 'active'
            ]);
        }
        return $cart;
    }
}