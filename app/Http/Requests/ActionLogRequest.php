<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\ActionLogType;
use Illuminate\Validation\Rule;

class ActionLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'account_id' => 'nullable|integer',
            'service_id' => 'nullable|integer',
            'action' => 'required|string|max:255',
            'service' => 'required|string|max:255',
            'service_name' => 'required|string|max:255',
            'host' => 'nullable|string|max:255',
            'message' => 'required|string',
            'result' => 'nullable|string|max:255',
            'level' => 'nullable|string|in:debug,info,warning,error,critical',
            'type' => ['nullable', Rule::enum(ActionLogType::class)],
            'logs' => 'nullable|array',
            'data' => 'nullable|array',
            'user_id' => 'nullable|integer',
            'ip_address' => 'nullable|ip',
            'duration' => 'nullable|integer|min:0'
        ];
    }
}
