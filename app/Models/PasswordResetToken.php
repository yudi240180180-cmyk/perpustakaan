<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordResetToken extends Model
{
    protected $table = 'password_reset_tokens';
    
    public $timestamps = false;
    
    protected $fillable = [
        'email',
        'token',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Scope untuk mencari token yang masih valid (tidak lebih dari 1 jam)
     */
    public function scopeValid($query)
    {
        return $query->where('created_at', '>', now()->subHour());
    }

    /**
     * Scope untuk mencari token berdasarkan email
     */
    public function scopeForEmail($query, $email)
    {
        return $query->where('email', $email);
    }
}
