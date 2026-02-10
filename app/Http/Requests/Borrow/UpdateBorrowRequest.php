<?php

namespace App\Http\Requests\Borrow;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBorrowRequest extends FormRequest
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
            'member_id' => 'integer|exists:members,id',
            'employee_id' => 'integer|exists:employees,id',
            'hall_id' => 'integer|exists:halls,id|nullable',
            'borrow_status_id' => 'integer|exists:borrow_statuses,id',
            'due_date' => 'date',
            'return_date' => 'date',
            'lectures' => 'array',
            'lectures.*' => 'integer|exists:lectures,id',
        ];
    }
}
