<?php

namespace App\Domain\Admin\Content\Gallery\Request;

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
        $repository = new \App\Domain\Admin\Content\Gallery\GalleryRepositoryEloquent(new \App\Domain\Admin\Content\Gallery\Gallery());
        $data = $repository->findForEdit($this->id);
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

