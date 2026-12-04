<?php
namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class CloseEventRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('close', $this->route('event')); }
    public function rules(): array { return ['reason' => ['nullable','string','max:255']]; }
}