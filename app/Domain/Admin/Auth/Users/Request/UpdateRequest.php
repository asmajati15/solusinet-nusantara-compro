<?php

namespace App\Domain\Admin\Auth\Users\Request;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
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
            'id'                    => 'required|exists:admin_users,id',
            'name'                  => 'required|max:255',
            'username'              => 'required|unique:admin_users,username,' . $this->id,
            'email'                 => 'email|max:255',
            'role_id'               => 'required|exists:admin_roles,id',
        ];
    }

    /**
     * Attributes
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'id'                    => 'ID',
            'name'                  => 'Nama',
            'username'              => 'Username',
            'email'                 => 'Email',
            'role_id'               => 'Role',
        ];
    }
}
