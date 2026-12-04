<?php
namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('update', $this->route('event')); }

    public function rules(): array
    {
        return [
            'name'        => ['sometimes','required','string','max:100'],
            'description' => ['sometimes','nullable','string','max:255'],
            'privacy'     => ['sometimes','in:0,1'],
            'time_zone'   => ['sometimes','string','timezone'],
        ];
    }
}