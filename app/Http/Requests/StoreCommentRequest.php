<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'post_id' => 'required|integer|exists:posts,id',
            'parent_id' => 'nullable|integer',
            'comment' => 'required|string|max:5000',
        ];

        // If user is a guest, name and email are required
        if (!auth()->check()) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|email|max:255';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'comment.required' => 'கருத்துரை அவசியம் (Comment cannot be empty).',
            'name.required' => 'பெயர் அவசியம் (Name is required for guest comments).',
            'email.required' => 'மின்னஞ்சல் அவசியம் (Email is required for guest comments).',
            'email.email' => 'சரியான மின்னஞ்சலை உள்ளிடவும் (Please enter a valid email).',
        ];
    }
}

