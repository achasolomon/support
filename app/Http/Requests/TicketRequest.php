<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Allow all users to submit
    }

    public function rules(): array
    {
        return [
            'product_id' => 'nullable|exists:products,id',
            'zoho_product_id' => 'nullable|string',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'nullable|in:Low,Medium,High,Urgent',
            'assistant_data' => 'nullable|array',
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Please provide your name.',
            'customer_email.required' => 'Your email address is required.',
            'subject.required' => 'Please enter a subject for your issue.',
            'description.required' => 'Please describe your issue in detail.',
        ];
    }
}
