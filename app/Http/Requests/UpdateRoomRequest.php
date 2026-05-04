<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255'],
            'floor'        => ['nullable', 'string', 'max:100'],
            'capacity'     => ['required', 'integer', 'min:1'],
            'description'  => ['nullable', 'string'],
            'image'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'       => ['required', 'in:available,used,maintenance'],
            'facilities'   => ['nullable', 'array'],
            'facilities.*' => ['exists:facilities,id'],
        ];
    }
}
