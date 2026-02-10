<?php

namespace App\Http\Requests\Borrow;

use Illuminate\Foundation\Http\FormRequest;

class StoreBorrowRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'member_id' => 'required|integer|exists:members,id',
            'employee_id' => 'required|integer|exists:employees,id',
            'hall_id' => 'nullable|integer|exists:halls,id',
            'due_date' => 'required|date',
            'lectures' => 'required|array',
            'lectures.*' => 'integer|exists:lectures,id',
        ];
    }
}
