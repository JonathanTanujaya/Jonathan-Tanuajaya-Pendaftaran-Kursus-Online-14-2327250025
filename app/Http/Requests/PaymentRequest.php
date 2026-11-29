<?php

namespace App\Http\Requests;

use App\Enums\VerificationStatus;
use App\Models\Enrollment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $enrollment = $this->route('enrollment');

        return $enrollment instanceof Enrollment
            && ($this->user()?->can('view', $enrollment) ?? false);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'bank_name' => ['required', 'string', 'max:100'],
            'account_holder' => ['required', 'string', 'max:100'],
            'amount' => ['required', 'numeric', 'gt:0', 'regex:/^\d+(\.\d{1,2})?$/'],
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('amount')) {
                    return;
                }

                $enrollment = $this->route('enrollment');
                if (! $enrollment instanceof Enrollment || $enrollment->status !== VerificationStatus::APPROVED) {
                    return;
                }

                $enrollment->loadMissing('course');

                if (bccomp((string) $this->input('amount'), (string) $enrollment->course->price, 2) !== 0) {
                    $validator->errors()->add('amount', 'Nominal pembayaran harus sama persis dengan harga kelas.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'bank_name.required' => 'Nama bank atau metode transfer wajib diisi.',
            'bank_name.max' => 'Nama bank maksimal 100 karakter.',
            'account_holder.required' => 'Nama pengirim rekening wajib diisi.',
            'account_holder.max' => 'Nama pengirim maksimal 100 karakter.',
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.numeric' => 'Nominal pembayaran harus berupa angka.',
            'amount.gt' => 'Nominal pembayaran harus lebih besar dari nol.',
            'amount.regex' => 'Nominal pembayaran maksimal 2 angka di belakang koma.',
            'paid_at.required' => 'Tanggal transfer wajib diisi.',
            'paid_at.date' => 'Format tanggal transfer tidak valid.',
            'paid_at.before_or_equal' => 'Tanggal transfer tidak boleh melebihi hari ini.',
            'proof.required' => 'Bukti transfer wajib diunggah.',
            'proof.file' => 'Bukti transfer harus berupa file yang valid.',
            'proof.mimes' => 'Bukti transfer harus berformat JPG, JPEG, PNG, atau PDF.',
            'proof.max' => 'Ukuran bukti transfer maksimal 2 MB.',
        ];
    }
}
