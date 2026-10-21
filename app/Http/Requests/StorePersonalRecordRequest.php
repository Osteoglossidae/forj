<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePersonalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Autentikasi ditangani middleware sanctum
    }

    public function rules(): array
    {
        return [
            'exercise_id'        => ['required', 'exists:exercises,id'],
            'weight'             => ['required', 'numeric', 'min:1', 'max:1000'],
            'reps'               => ['required', 'integer', 'min:1', 'max:10'],
            'bodyweight_at_lift' => ['nullable', 'numeric', 'min:20', 'max:300'],
            'youtube_url'        => ['required', 'url', 'max:255'],
            'achieved_at'        => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'exercise_id.exists'         => 'Latihan yang dipilih tidak valid.',
            'weight.min'                 => 'Beban minimal adalah 1 kg.',
            'reps.min'                   => 'Repetisi minimal 1 kali.',
            'youtube_url.url'            => 'Format link YouTube tidak valid.',
            'achieved_at.before_or_equal'=> 'Tanggal angkatan tidak boleh di masa depan.',
        ];
    }
}