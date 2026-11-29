@props(['title', 'confirmText', 'placeholder', 'submitLabel'])

<div
    x-show="rejectModalOpen"
    x-cloak
    role="dialog"
    aria-modal="true"
    aria-labelledby="reject-modal-title"
    @keydown.escape.window="rejectModalOpen = false"
    class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4"
>
    <div @click.outside="rejectModalOpen = false" class="max-h-[90vh] w-full max-w-md overflow-y-auto rounded-xl border border-gray-200 bg-white p-6 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
        <h2 id="reject-modal-title" class="text-lg font-semibold text-gray-900 dark:text-white">{{ $title }}</h2>
        <p class="mt-1 text-sm font-medium text-gray-600 dark:text-gray-300" x-text="rejectLabel"></p>

        <form
            method="POST"
            :action="rejectUrl"
            data-confirm="{{ $confirmText }}"
            data-confirm-title="Konfirmasi Penolakan"
            data-confirm-button="Ya, Tolak"
            class="mt-4 space-y-4"
        >
            @csrf
            @method('PATCH')

            <div>
                <label for="rejection_reason" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Alasan Penolakan <span class="text-error-500">*</span>
                </label>
                <textarea
                    id="rejection_reason"
                    name="rejection_reason"
                    rows="3"
                    required
                    minlength="5"
                    placeholder="{{ $placeholder }}"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-800 placeholder:text-gray-500 focus:border-brand-400 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                ></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button
                    type="button"
                    @click="rejectModalOpen = false"
                    class="min-h-11 rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                >
                    Batal
                </button>
                <button type="submit" class="min-h-11 rounded-lg bg-error-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-error-700">
                    {{ $submitLabel }}
                </button>
            </div>
        </form>
    </div>
</div>