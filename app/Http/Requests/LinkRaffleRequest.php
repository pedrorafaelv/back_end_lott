<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class LinkRaffleRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('manage', $this->route('event')); }
    public function rules(): array { return ['raffle_id' => ['required','integer','exists:raffles,id']]; }
}