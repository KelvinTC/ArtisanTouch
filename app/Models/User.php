<?php

namespace App\Models;

use App\filters\core\HasModelFilter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use OwenIt\Auditing\Auditable;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property mixed password
 * @property mixed status
 * @property mixed two_factor
 * @property mixed email
 * @property mixed phone
 * @property mixed full_name
 * @property mixed name
 * @property mixed last_name
 * @property mixed id
 * @property mixed otp
 * @property mixed otp_expiry
 * @property mixed password_reset_token
 * @property mixed password_reset_token_expiry
 * @property mixed login_attempts
 * @property mixed otp_login_email
 * @property mixed otp_login_sms
 * @property mixed passwords
 * @property mixed reset_attempts
 * @property mixed password_last_changed
 * @property mixed password_expiry_days
 * @property mixed password_reset
 */
class User extends Authenticatable implements \OwenIt\Auditing\Contracts\Auditable
{
    use HasApiTokens, HasFactory, Notifiable , HasRoles , Auditable , HasModelFilter;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'last_name',
        'phone',
        'email',
        'reset_attempts',
        'login_attempts',
        'password_expiry_days',
        'otp_login_sms',
        'otp_login_email',
        'otp',
        'two_factor',
        'status',
        'email_verified_at',
        'password_reset',
        'password_reset_token',
        'password_reset_token_expiry',
        'otp_expiry',
        'last_login',
        'password_last_changed',
        'password',
        'role',
        'city',
        'state',
        'country',
        'is_activated',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp',
        'email_verified_at',
        'password_reset',
        'password_reset_token',
        'password_reset_token_expiry',
        'password_last_changed',
        'otp_expiry',
        'password',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'otp_expiry' => 'datetime',
        'password_reset_token_expiry' => 'datetime',
        'last_login' => 'datetime',
    ];

    protected $appends = [
        'full_name' , 'avatar_name'
    ];


    /**
     * @return string
     */
    public function getFullNameAttribute()
    {
        return $this->name . " " . $this->last_name;
    }

    public function getAvatarNameAttribute()
    {
        return strtoupper(substr($this->name ,  0 , 1 ).substr($this->last_name ,  0 , 1 ));
    }

    public function passwords()
    {
        return $this->hasMany(PasswordHistory::class , 'user_id' , 'id');
    }

    public function artisanProfile()
    {
        return $this->hasOne(ArtisanProfile::class);
    }

    public function clientProfile()
    {
        return $this->hasOne(ClientProfile::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function clientOrders()
    {
        return $this->hasMany(Order::class, 'client_id');
    }

    public function artisanOrders()
    {
        return $this->hasMany(Order::class, 'artisan_id');
    }

    public function orders()
    {
        // Dynamic relationship based on user role
        if ($this->role === 'client') {
            return $this->hasMany(Order::class, 'client_id');
        } else {
            return $this->hasMany(Order::class, 'artisan_id');
        }
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function givenReviews()
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function receivedReviews()
    {
        return $this->hasMany(Review::class, 'artisan_id');
    }

    public function reviews()
    {
        // For artisans, return reviews they received
        if ($this->role === 'artisan') {
            return $this->hasMany(Review::class, 'artisan_id');
        } else {
            // For clients, return reviews they gave
            return $this->hasMany(Review::class, 'reviewer_id');
        }
    }

    public function portfolioItems()
    {
        return $this->hasMany(PortfolioItem::class, 'artisan_id');
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'client_id');
    }

    public function clientInvoices()
    {
        return $this->hasMany(Invoice::class, 'client_id');
    }

    public function artisanInvoices()
    {
        return $this->hasMany(Invoice::class, 'artisan_id');
    }

    public function invoices()
    {
        if ($this->role === 'client') {
            return $this->hasMany(Invoice::class, 'client_id');
        } else {
            return $this->hasMany(Invoice::class, 'artisan_id');
        }
    }

    public function promotions()
    {
        return $this->hasMany(Promotion::class, 'artisan_id');
    }

}
