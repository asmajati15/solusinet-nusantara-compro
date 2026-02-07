<?php

namespace App\Domain\Admin\Content\Subscription\Request;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'product_id'  => 'required|exists:products,id',
            'name'        => 'required|max:255',
            'phone'       => 'required|max:20',
            'email'       => 'required|email|max:255',
            'address'     => 'required',
            'city'        => 'required|max:255',
            'district'    => 'required|max:255',
            'postal_code' => 'required|max:10',
            'latitude'    => 'required|numeric|between:-90,90',
            'longitude'   => 'required|numeric|between:-180,180',
            'notes'       => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'product_id.required' => 'Paket harus dipilih.',
            'product_id.exists'   => 'Paket tidak valid.',
            'name.required'       => 'Nama lengkap wajib diisi.',
            'phone.required'      => 'Nomor telepon wajib diisi.',
            'email.required'      => 'Email wajib diisi.',
            'email.email'         => 'Format email tidak valid.',
            'address.required'    => 'Alamat wajib diisi.',
            'city.required'       => 'Kota wajib diisi.',
            'district.required'   => 'Kecamatan wajib diisi.',
            'postal_code.required'=> 'Kode pos wajib diisi.',
            'latitude.required'   => 'Lokasi GPS wajib diisi.',
            'longitude.required'  => 'Lokasi GPS wajib diisi.',
        ];
    }
}
