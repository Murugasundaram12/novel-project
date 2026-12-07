<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->isActive();
    }

    public function rules(): array
    {
        return [
            'post_id' => 'required|integer|exists:posts,id',
            'parent_id' => 'nullable|integer',
            'comment' => 'required|string|max:5000',
        ];
    }

    public function messages(): array
    {
        return [
            'comment.required' => 'கருத்துரை அவசியம் (Comment cannot be empty).',
        ];
    }
}

