<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'siswa_id'   => 'required|exists:siswas,id',
            'tanggal'    => 'required|date',
            'jumlah'     => 'required|integer|min:1000',
            'keterangan' => 'nullable|string|max:255',
        ];
    }
}
