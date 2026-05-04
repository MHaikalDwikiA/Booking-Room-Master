<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', "unique:users,username," . $this->route('user')->id],
            'password' => ['nullable', Password::defaults(), 'confirmed'],
            'role'     => ['required', 'in:admin,user'],
            'status'   => ['required', 'in:active,inactive'],
        ];
    }
}
