<?php

namespace App\Domain\Admin\Content\Service\Request;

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
            'id'                    => 'required|exists:services,id',
            'title'                 => 'required|max:255',
            'description'           => 'required',
            'icon'                  => 'required',
            'status'                => 'nullable|in:Y,N',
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
            'title'                 => 'Judul',
            'description'           => 'Deskripsi',
            'icon'                  => 'Icon',
            'status'                => 'Status',
        ];
    }
}
