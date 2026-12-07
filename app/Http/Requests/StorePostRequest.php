<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): bool|array
    {
        return [
            'post_type' => 'required|string|in:article,gallery,sorted_list,video,audio,trivia_quiz,personality_quiz',
            'title' => 'required|string|max:500',
            'title_slug' => 'nullable|string|max:500',
            'summary' => 'nullable|string|max:1000',
            'keywords' => 'nullable|string|max:500',
            'lang_id' => 'nullable|integer',
            'category_id' => 'nullable|integer',
            'subcategory_id' => 'nullable|integer',
            'content' => 'nullable|string',
            'tags' => 'nullable|string|max:1000',
            'optional_url' => 'nullable|url|max:1000',
            'image_url' => 'nullable|url|max:1000',
            'image_description' => 'nullable|string|max:500',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'additional_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'post_files.*' => 'nullable|file|max:20480',
            'video_url' => 'nullable|string|max:1000',
            'video_embed_code' => 'nullable|string',
            'video_file' => 'nullable|mimes:mp4,mov,avi,webm|max:51200',
            'audio_file' => 'nullable|mimes:mp3,wav,ogg,m4a|max:30720',
            'visibility' => 'nullable|boolean',
            'show_right_column' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_breaking' => 'nullable|boolean',
            'is_slider' => 'nullable|boolean',
            'is_recommended' => 'nullable|boolean',
            'need_auth' => 'nullable|boolean',
            'scheduled_post' => 'nullable|boolean',
            'date_published' => 'nullable|date',
            'status' => 'nullable|integer|in:0,1',
        ];
    }
}

