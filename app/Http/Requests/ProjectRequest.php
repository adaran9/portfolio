<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'alpha_dash', 'max:140', Rule::unique('projects', 'slug')->ignore($this->route('project'))],
            'summary' => ['required', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:50000'],
            'stack' => ['nullable', 'string', 'max:255'],
            'github_url' => ['nullable', 'url:https', 'max:255'],
            'live_url' => ['nullable', 'url:https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['boolean'],
            'new_images' => ['array', 'max:30'],
            'new_images.*' => ['image', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
            'remove_images' => ['array'],
            'remove_images.*' => ['string'],
            'cover' => ['nullable', 'string'],
        ];
    }
}
