<?php
namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class ExtendEventRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('manage', $this->route('event')); }

    public function rules(): array
    {
        return [
            'end_date'   => ['required','date'],
            'start_date' => ['sometimes','date','before_or_equal:end_date'],
        ];
    }
}