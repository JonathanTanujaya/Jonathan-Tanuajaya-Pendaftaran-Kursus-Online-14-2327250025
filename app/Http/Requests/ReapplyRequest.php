<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReapplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [];
    }
}
