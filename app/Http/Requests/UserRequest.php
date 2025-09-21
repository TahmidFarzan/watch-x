<?php
namespace App\Http\Requests;

use App\Models\User as User;
use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'                  => ["required", "max:255"],
            'email'                 => ["required", "email", "max:255"],

            'birth_date'            => ["nullable", "date"],
            'gender'                => ["required", "in:Male,Female,Other"],
            'religion'              => ["required", "in:Islam,Hindu,Chistian,Other"],
            'marital_status'        => ["required", "in:Single,Married,Divorce,Separated,Other"],
            'mobile'                => ["nullable", "max:20", "regex:/^[+0-9 ]+$/"],

            'profession'            => ["nullable", "max:255"],
            'profile_image'         => ["nullable", "image", "mimes:jpg,jpeg,png,webp"],

            "set_as_verify_email"   => ["required", "boolean"],
            "change_password"       => ["required", "boolean"],

            "password"              => ["nullable", "required_if:change_password,1", "string", "min:8", "confirmed"],
            "password_confirmation" => ["nullable", "required_if:change_password,1", "string"],
        ];
    }

    public function messages()
    {
        return [
            'name.required'                     => __('form-requests.user.name.required'),
            'name.string'                       => __('form-requests.user.name.string'),
            'name.max'                          => __('form-requests.user.name.max'),

            'email.required'                    => __('form-requests.user.email.required'),
            'email.string'                      => __('form-requests.user.email.string'),
            'email.max'                         => __('form-requests.user.email.max'),
            'email.unique'                      => __('form-requests.user.email.unique'),

            'birth_date.date'                   => __('form-requests.user.birth_date.date'),

            'gender.required'                   => __('form-requests.user.gender.required'),
            'religion.required'                 => __('form-requests.user.religion.required'),
            'marital_status.required'           => __('form-requests.user.marital_status.required'),

            'mobile.max'                        => __('form-requests.user.mobile.max'),
            'mobile.regex'                      => __('form-requests.user.mobile.regex'),

            'profession.required'               => __('form-requests.user.profession.required'),
            'profession.string'                 => __('form-requests.user.profession.string'),
            'profession.max'                    => __('form-requests.user.profession.max'),

            'profile_image.image'               => __('form-requests.user.profile_image.image'),
            'profile_image.mimes'               => __('form-requests.user.profile_image.mimes'),
            'profile_image.dimensions'          => __('form-requests.user.profile_image.dimensions'),

            'change_password.required'          => __('form-requests.user.change_password.required'),
            'change_password.boolean'           => __('form-requests.user.change_password.boolean'),


            'set_as_verify_email.required'      => __('form-requests.user.set_as_verify_email.required'),
            'set_as_verify_email.boolean'       => __('form-requests.user.set_as_verify_email.boolean'),

            'password.required_if'              => __('form-requests.user.password.required_if'),
            'password.string'                   => __('form-requests.user.password.string'),
            'password.min'                      => __('form-requests.user.password.min'),
            'password.confirmed'                => __('form-requests.user.password.confirmed'),

            'password_confirmation.required_if' => __('form-requests.user.password_confirmation.required_if'),
        ];
    }

    public function withValidator($validator)
    {
        $record = User::where('slug', $this->route('slug'))->first();

        $validator->after(function ($validator) use ($record) {
            $aVData = $validator->getData();

            if (isset($aVData["email"])) {
                $sameCount = User::where("email", $aVData["email"]);
                if ($record) {
                    $sameCount = $sameCount->where("id", "!=", $record->id);
                }

                $sameCount = $sameCount->count();

                if ($sameCount > 0) {
                    $validator->errors()->add(
                        'email', __("form-requests.user.email.unique"),
                    );
                }
            }

        });
    }
}
