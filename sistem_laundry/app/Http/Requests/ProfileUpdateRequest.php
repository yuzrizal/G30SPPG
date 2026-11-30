<?php

namespace App\Http\Requests;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $pelangganId = Schema::hasTable('pelanggan')
            ? Pelanggan::where('user_id', $this->user()->id)->value('id')
            : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'telepon' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('pelanggan', 'telepon')->ignore($pelangganId),
            ],
            'alamat' => ['nullable', 'string', 'max:255'],
        ];
    }
}
