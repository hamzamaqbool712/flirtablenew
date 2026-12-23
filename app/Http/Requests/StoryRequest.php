<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $required = $this->input('action') === 'review' ? 'required' : 'nullable';

        return ['action' => 'required|in:save,auto,review', 'id' => 'nullable|integer', 'revision' => 'required|integer|min:0',
            'title' => "$required|string|max:150", 'category_id' => 'required|integer|exists:categories,id', 'anonymous' => 'sometimes|accepted',
            'alias' => 'nullable|string|max:60', 'body' => "$required|string|max:100000", 'consent' => $required === 'required' ? 'accepted' : 'nullable',
            'seo_title' => 'nullable|string|max:100', 'description' => 'nullable|string|max:300', 'keyword' => 'nullable|string|max:60', 'secondary' => 'nullable|string|max:180',
            'cover_image_id' => 'nullable|integer|exists:image_library_images,id',
            'thumbnail_image_id' => 'nullable|integer|exists:image_library_images,id',
            'gallery_image_ids' => 'nullable|array|max:20',
            'gallery_image_ids.*' => 'integer|exists:image_library_images,id',
            'slug' => ['nullable', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('stories')->ignore($this->integer('id'))]];
    }
}
