<?php

namespace App\Domain\Admin\Content\Subscription\Request;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'id'     => 'required|exists:subscription_requests,id',
            'status' => 'required|in:pending,approved,rejected,completed',
        ];
    }

    public function messages()
    {
        return [
            'id.required'     => 'ID pengajuan wajib ada.',
            'id.exists'       => 'Pengajuan tidak ditemukan.',
            'status.required' => 'Status wajib dipilih.',
            'status.in'       => 'Status tidak valid.',
        ];
    }
}
