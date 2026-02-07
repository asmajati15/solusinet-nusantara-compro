<?php

namespace App\Domain\Admin\Auth\Users\Request;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'                  => 'required|max:255',
            'email'                 => '',
            'username'              => 'required|max:255|unique:admin_users,username',
            'role_id'               => 'required|exists:admin_roles,id',
            'password'              => 'required|confirmed',
        ];
    }

    /**
     * Attributes
     */
    public function attributes()
    {
        return [
            'name'                  => 'Nama',
            'email'                 => 'Email',
            'username'              => 'Username',
            'role_id'               => 'Role',
            'password'              => 'Password',
            'password_confirmation' => 'Konfirmasi Password',
        ];
    }
}
