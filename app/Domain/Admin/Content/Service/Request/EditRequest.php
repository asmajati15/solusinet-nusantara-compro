<?php

namespace App\Domain\Admin\Content\Service\Request;

use Illuminate\Foundation\Http\FormRequest;

class EditRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $data = \Facades\App\Domain\Admin\Content\Service\ServiceRepositoryEloquent::findForEdit($this->id);
        if (is_null($data)) {
            abort(404);
        }

        $this->merge([
            'data' => $data,
        ]);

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
            //
        ];
    }
}
