<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreNavigationLinkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->role === 'admin' || checkUserPermission('general_settings'));
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'lang_id' => 'required|integer',
            'title' => 'required|string|max:500',
            'link' => 'nullable|string|max:1000',
            'page_order' => 'nullable|integer|min:1',
            'parent_id' => 'nullable|integer|min:0',
            'visibility' => 'required|in:0,1',
        ];
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Menu title is required.',
            'title.max' => 'Menu title cannot exceed 500 characters.',
            'link.max' => 'Link URL cannot exceed 1000 characters.',
        ];
    }
}

