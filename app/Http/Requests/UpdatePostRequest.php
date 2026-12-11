<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Post;
use App\Services\HtmlSanitizerService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');

        return auth()->check() && $post instanceof Post && checkPostOwnership($post);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:500',
            'title_slug' => 'nullable|string|max:500',
            'summary' => 'nullable|string|max:1000',
            'keywords' => 'nullable|string|max:500',
            'lang_id' => 'nullable|integer',
            'category_id' => 'nullable|integer|exists:categories,id',
            'subcategory_id' => 'nullable|integer|exists:categories,id',
            'content' => 'nullable|string',
            'tags' => 'nullable|string|max:1000',
            'optional_url' => 'nullable|url:http,https|max:1000',
            'image_url' => 'nullable|url:http,https|max:1000',
            'image_description' => 'nullable|string|max:500',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'remove_main_image' => 'nullable|boolean',
            'additional_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'remove_additional_images' => 'nullable|array',
            'remove_additional_images.*' => 'integer',
            'post_files.*' => 'nullable|file|mimes:pdf,doc,docx,txt,epub,zip|max:20480',
            'remove_post_files' => 'nullable|array',
            'remove_post_files.*' => 'integer',
            'video_url' => 'nullable|url:http,https|max:1000',
            'video_embed_code' => [
                'nullable',
                'string',
                'max:2000',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (is_string($value) && trim($value) !== '') {
                        $sanitizer = app(HtmlSanitizerService::class);
                        if (!$sanitizer->isApprovedVideoEmbed($value)) {
                            $fail('Video embed code must be a valid HTTPS iframe from an approved provider (YouTube, Vimeo, or Dailymotion).');
                        }
                    }
                },
            ],
            'video_file' => 'nullable|file|mimes:mp4,mov,avi,webm|max:51200',
            'remove_video_file' => 'nullable|boolean',
            'audio_file' => 'nullable|file|mimes:mp3,wav,ogg,m4a|max:30720',
            'remove_audio_file' => 'nullable|boolean',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'list_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'quiz_question_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'quiz_answer_images.*.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'quiz_result_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'visibility' => 'nullable|boolean',
            'show_right_column' => 'nullable|boolean',
            'show_item_numbers' => 'nullable|boolean',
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

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $subId = $this->input('subcategory_id');
            if ($subId !== null && $subId !== '') {
                $sub = Category::find((int) $subId);
                $parentId = $this->input('category_id');
                if (!$sub || (int) $sub->parent_id <= 0 || ($parentId && (int) $sub->parent_id !== (int) $parentId)) {
                    $validator->errors()->add('subcategory_id', 'Selected subcategory does not belong to the chosen parent category.');
                }
            }
        });
    }
}
