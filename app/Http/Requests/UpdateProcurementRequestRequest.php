<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProcurementRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        $procurementRequest = $this->route('procurementRequest');

        return $this->user() !== null
            && $this->user()->isClient()
            && $procurementRequest->ownedBy($this->user());
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'deadline' => ['required', 'date'],
            'status' => ['sometimes', Rule::in(['open', 'closed', 'cancelled'])],
        ];
    }
}
