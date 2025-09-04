<?php

namespace App\Services;

use App\Models\Data;
use Illuminate\Support\Facades\Hash;

class DataAuthService
{
    public function register(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        return Data::create($data);
    }

    public function login(string $email, string $password)
    {
        $user = Data::where('email', $email)->first();

        if ($user && Hash::check($password, $user->password)) {
            return $user;
        }

        return null;
    }
}
