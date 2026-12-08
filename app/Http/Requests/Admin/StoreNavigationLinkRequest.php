<?php

namespace App\Http\Requests\Admin;

use App\Services\NavigationService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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
            'lang_id' => ['required', 'integer', Rule::in(array_keys(NavigationService::getLanguages()))],
            'title' => 'required|string|max:500',
            'link' => 'nullable|string|max:1000',
            'page_order' => 'nullable|integer|min:1',
            'parent_id' => 'nullable|integer|min:0',
            'parent_type' => 'nullable|string|in:category,subcategory,page,link',
            'visibility' => 'required|in:0,1',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $parentId = (int) $this->input('parent_id', 0);
            $langId = (int) $this->input('lang_id', 0);
            $parentType = $this->input('parent_type');

            if ($parentId > 0) {
                $error = app(NavigationService::class)->validateParentAssignment(
                    'link',
                    null,
                    $parentId,
                    $langId,
                    is_string($parentType) ? $parentType : null
                );

                if ($error !== null) {
                    $validator->errors()->add('parent_id', $error);
                }
            }
        });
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
            'lang_id.in' => 'Selected language is not supported.',
        ];
    }
}
