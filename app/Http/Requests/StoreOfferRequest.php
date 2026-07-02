<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        $procurementRequest = $this->route('procurementRequest');

        return $this->user() !== null
            && $this->user()->isSupplier()
            && $procurementRequest->isOpen();
    }

    public function rules(): array
    {
        return [
            'price' => ['required', 'numeric', 'min:0.01'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
