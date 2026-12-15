<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Models\Ticket;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', [Ticket::class,(int) $this->input('project_id'),]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', new Enum(TicketCategory::class)],
            'priority' => ['required', new Enum(TicketPriority::class)],

            'assigned_to' => ['nullable','integer',
                Rule::exists('project_user', 'user_id')->where('project_id', $this->input('project_id')),
                
                Rule::exists('users', 'id')->where('role', UserRole::USER->value),
            ],

            'due_date' => ['nullable','date','after_or_equal:today',],
        ];
    }
}
