<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($this->user()->id)],
        ];
    }
}


//  method while update profile 
//  Rule::unique(User::class)->ignore($this->user()->id)]
//  Rule::unique(User::class)->withoutTrashed()
//  Rule::unique('users')->where('status', 'active')
//  Rule::unique('users')->whereNot('role', 'admin');
//  Rule::unique(User::class)->withoutTrashed()
//  Rule::unique('users')->exclude('id', $id)
