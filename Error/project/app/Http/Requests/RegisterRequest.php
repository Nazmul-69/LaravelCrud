<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    // Authorize all for now (you can add your logic)
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'username' => 'required|string|unique:datas,username',
            'email' => 'required|email|unique:datas,email',
            'password' => 'required|string|min:6|confirmed',
        ];
    }
}
