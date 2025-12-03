<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InviteUser extends Model
{
    protected $fillable = [
        'company_id',
        'email',
        'token',
        'status',
        'invited_by',
        'accepted_at',
    ];

    public function  user()
    {
        return $this->belongsTo(User::class, 'invited_by', 'id');
    }
}
