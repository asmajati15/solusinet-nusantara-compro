<?php

namespace App\Domain\Admin\Content\Product\Request;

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
            'price'                 => 'required|max:255',
            'icon'                  => 'required|max:255',
            'features'              => 'required|array',
            'features.*'            => 'required|string',
            'badge'                 => 'nullable|max:255',
            'status'                => 'nullable|in:Y,N',
        ];
    }

    /**
     * Attributes
     */
    public function attributes()
    {
        return [
            'name'                  => 'Nama Paket',
            'price'                 => 'Harga',
            'icon'                  => 'Icon',
            'features'               => 'Fitur',
            'features.*'            => 'Fitur',
            'badge'                 => 'Badge',
            'status'                => 'Status',
        ];
    }
}
