<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\StatusPengajuan;
use Illuminate\Validation\Rules\Enum;

class UpdateStatusPengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Admin and Super Admin authorization is handled by middleware
    }

    public function rules(): array
    {
        return [
            'status' => ['required', new Enum(StatusPengajuan::class)],
            'catatan_admin' => 'nullable|string'
        ];
    }
}
