<?php

namespace App\Http\Requests\Lookup;

use App\Models\Tag;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TagRequest extends FormRequest
{
    /**
     * Admin access is checked by the policy in the controller.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Used for both create and update; on update the current row may keep its name.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Tag|null $tag */
        $tag = $this->route('tag');

        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('tags', 'name')->ignore($tag)],
            // Six-digit hex colours such as #198754.
            'color' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'text_color' => ['sometimes', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ];
    }
}
