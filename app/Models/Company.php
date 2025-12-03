<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'email',
    ];


    public function invites()
    {
        return $this->hasMany(InviteUser::class, 'company_id', 'id');
    }
}
