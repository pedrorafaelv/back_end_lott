<?php
namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('create', \App\Models\Event::class); }

    public function rules(): array
    {
        return [
            'name'        => ['required','string','max:100'],
            'description' => ['nullable','string','max:255'],
            'time_zone'   => ['required','string','timezone'],
            'start_date'  => ['required','date'],
            'end_date'    => ['required','date','after:start_date'],
            'privacy'     => ['required','in:0,1'],
        ];
    }
}