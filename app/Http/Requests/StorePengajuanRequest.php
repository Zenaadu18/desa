<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'layanan_id'      => 'required|exists:layanan,id',
            'no_hp'           => 'required|string|max:15',
            'lampiran_file.*' => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
            'tanda_tangan'    => 'required|string',
        ];
    }
}
