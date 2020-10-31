<?php

namespace App\Http\Requests;

use App\Exceptions\PermissionException;
use App\Exceptions\ThrottleException;
use App\Models\Reply;
use App\Rules\SpamFree;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class UpdateReplyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->user()->can('update', $this->route('reply') );
    }

    protected function failedAuthorization()
    {
        throw new PermissionException(__('You do not have the permission to perform this action.'));
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'body'  => ['required', 'string', new SpamFree()],
        ];
    }
}
