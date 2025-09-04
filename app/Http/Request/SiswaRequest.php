<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiswaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('siswa')?->id;
        return [
            'nama' => ['required','string','max:255'],
            'nis'  => ['required','string','max:50','unique:siswas,nis'.($id?','.$id:'')],
            'jenis_kelamin' => ['required','in:L,P'],
            'alamat' => ['required','string'],
        ];
    }
}
