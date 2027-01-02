<?php

namespace App\Http\Requests\Lookup;

use App\Models\Species;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SpeciesRequest extends FormRequest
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
        /** @var Species|null $species */
        $species = $this->route('species');

        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('species', 'name')->ignore($species)],
        ];
    }
}
