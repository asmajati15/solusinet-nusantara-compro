<?php

namespace App\Domain\Admin\Content\Gallery\Request;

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
            'id'                    => 'required|exists:galleries,id',
            'image'                 => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'title'                 => 'required|max:255',
            'category'              => 'required|max:255',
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
            'image'                 => 'Gambar',
            'title'                 => 'Judul',
            'category'               => 'Kategori',
            'status'                 => 'Status',
        ];
    }
}

