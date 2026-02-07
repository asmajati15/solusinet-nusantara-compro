<?php

namespace App\Domain\Admin\Content\News\Request;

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
            'image'                 => 'required|image|mimes:jpeg,jpg,png,webp|max:2048',
            'date'                  => 'required|date',
            'category'              => 'required|max:255',
            'title'                 => 'required|max:255',
            'slug'                  => 'nullable|max:255|unique:news,slug',
            'status'                => 'nullable|in:Y,N',
        ];
    }

    /**
     * Attributes
     */
    public function attributes()
    {
        return [
            'image'                 => 'Gambar',
            'date'                  => 'Tanggal',
            'category'               => 'Kategori',
            'title'                  => 'Judul',
            'slug'                   => 'Slug',
            'status'                 => 'Status',
        ];
    }
}

