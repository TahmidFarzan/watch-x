<?php
namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthUserAccountRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            "name"                  => ["required", "string", "max:200"],
            'email'                 => ["email", "max:255", Rule::unique('users')->ignore(Auth::id(), 'id')],

            "change_password"       => ["required", "boolean"],
            "password"              => ["nullable","required_if:change_password,1", "string", "min:8", "confirmed"],
            "current_password"      => ["nullable", "required_if:change_password,1","string"],
            "password_confirmation" => ["nullable", "required_if:change_password,1","string"],
        ];
    }

    public function messages()
    {
        return [
            'name.required'                     => __('form-requests.auth.user_account.name.required'),
            'name.string'                       => __('form-requests.auth.user_account.name.string'),
            'name.max'                          => __('form-requests.auth.user_account.name.max'),

            'email.required'                    => __('form-requests.auth.user_account.email.required'),
            'email.string'                      => __('form-requests.auth.user_account.email.string'),
            'email.max'                         => __('form-requests.auth.user_account.email.max'),
            'email.unique'                      => __('form-requests.auth.user_account.email.unique'),

            'change_password.required'          => __('form-requests.auth.user_account.change_password.required'),

            'password.required_if' => __('form-requests.auth.user_account.password.required_if'),
            'password.string' => __('form-requests.auth.user_account.password.string'),
            'password.min' => __('form-requests.auth.user_account.password.min'),
            'password.confirmed' => __('form-requests.auth.user_account.password.confirmed'),

            'password_confirmation.required_if' => __('form-requests.auth.user_account.password_confirmation.required_if'),
        ];
    }
}
