<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulanKasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bulan'          => 'required|string|max:50',
            'jumlah_target'  => 'required|integer|min:1000',
        ];
    }
}
