<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rules\Enum;
use App\Enums\TicketStatus;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class UpdateTicketStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('updateStatus', $this->route('ticket'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = ['required', new Enum(TicketStatus::class)];

        if ($this->route('ticket')->status === TicketStatus::CLOSED) {
            $rules[] = Rule::in([TicketStatus::OPEN->value]);
        }

        return [
            'status' => $rules,
        ];
    }
}
