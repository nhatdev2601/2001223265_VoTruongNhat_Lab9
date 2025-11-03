<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Cho phép tất cả (có thể thêm logic phân quyền sau)
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255', 'unique:articles,title,' . $this->route('article')->id],
            'body'  => ['required', 'string', 'min:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề không được để trống',
            'title.unique'   => 'Tiêu đề đã tồn tại, vui lòng chọn tiêu đề khác',
            'body.required'  => 'Nội dung không được để trống',
            'body.min'       => 'Nội dung tối thiểu phải có :min ký tự',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Tiêu đề',
            'body'  => 'Nội dung',
        ];
    }
}
