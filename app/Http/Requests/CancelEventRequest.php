<?php
namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class CancelEventRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('cancel', $this->route('event')); }
    public function rules(): array { return ['reason' => ['required','string','max:255']]; }
}