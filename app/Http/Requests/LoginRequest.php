<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class LoginRequest extends FormRequest
{
    public function __construct(
        protected ?string $userName,
        protected ?string $password
    ){}

    public static function fromLoginRequest(Request $request): self
    {
        return new self(
            userName : $request->input('username'),
            password : $request->input('password')
        );
    }
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:12'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Vui lòng nhập email',
            'username.email' => 'Email không hợp lệ',
            'username.max' => 'Email không được vượt quá 255 ký tự',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự',
            'password.max' => 'Mật khẩu không được vượt quá 12 ký tự',
        ];
    }
}
