<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'product_type' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'size' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:255'],
            'material' => ['nullable', 'string', 'max:255'],
            'entry_date' => ['required', 'date'],
            'deadline' => ['required', 'date', 'after_or_equal:entry_date'],
            'total_price' => ['nullable', 'numeric', 'min:0'],
            'dp_amount' => ['nullable', 'numeric', 'min:0'],
            'design_files' => ['nullable', 'array'],
            'design_files.*' => ['file', 'mimes:jpg,jpeg,png,pdf,ai,cdr', 'max:5120'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
