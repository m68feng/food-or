<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class AdminUser extends Authenticatable
{
    protected $fillable = ['username', 'password'];

    protected $hidden = ['password'];

    public function verifyPassword(string $password): bool
    {
        return Hash::check($password, $this->password);
    }
}
