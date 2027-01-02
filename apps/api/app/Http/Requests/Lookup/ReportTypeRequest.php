<?php

namespace App\Http\Requests\Lookup;

use App\Models\ReportType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportTypeRequest extends FormRequest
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
        /** @var ReportType|null $reportType */
        $reportType = $this->route('report_type');

        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('report_types', 'name')->ignore($reportType)],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
