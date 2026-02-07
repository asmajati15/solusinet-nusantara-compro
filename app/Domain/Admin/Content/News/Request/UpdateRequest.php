<?php

namespace App\Domain\Admin\Content\News\Request;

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
            'id'                    => 'required|exists:news,id',
            'image'                 => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'date'                  => 'required|date',
            'category'              => 'required|max:255',
            'title'                 => 'required|max:255',
            'slug'                  => 'nullable|max:255|unique:news,slug,'.$this->id,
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
            'date'                  => 'Tanggal',
            'category'               => 'Kategori',
            'title'                  => 'Judul',
            'slug'                   => 'Slug',
            'status'                 => 'Status',
        ];
    }
}

