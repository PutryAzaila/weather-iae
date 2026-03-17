<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFavoriteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'station_id'   => 'required|string|unique:favorites,station_id',
            'station_name' => 'required|string|max:100',
            'location'     => 'nullable|string|max:200',
        ];
    }

    public function messages(): array
    {
        return [
            'station_id.required'   => 'Station ID wajib diisi.',
            'station_id.unique'     => 'Station ini sudah ada di favorit.',
            'station_name.required' => 'Nama stasiun wajib diisi.',
        ];
    }
}
