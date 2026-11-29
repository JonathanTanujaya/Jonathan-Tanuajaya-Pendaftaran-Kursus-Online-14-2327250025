@php
    $flashSuccess = session('success');
    $flashInfo = session('info');
    $flashWarning = session('warning');
    $flashError = session('error');
    $validationErrors = (isset($errors) && $errors->any()) ? $errors->all() : [];
@endphp

@if ($flashSuccess || $flashInfo || $flashWarning || $flashError || ! empty($validationErrors))
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (!window.Swal) return;

                const showToast = (icon, title) => window.Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon,
                    title,
                    showConfirmButton: false,
                    timer: 3500,
                    timerProgressBar: true,
                });

                const showModal = (icon, title, text, confirmButtonText) => window.Swal.fire({
                    icon,
                    title,
                    text,
                    confirmButtonColor: '#465fff',
                    confirmButtonText,
                });

                const success = @json($flashSuccess);
                const info = @json($flashInfo);
                const warning = @json($flashWarning);
                const error = @json($flashError);
                const validationErrors = @json($validationErrors);

                if (success) showToast('success', success);
                else if (info) showToast('info', info);

                if (error) showModal('error', 'Terjadi Kesalahan', error, 'Tutup');
                else if (warning) showModal('warning', 'Perhatian', warning, 'Mengerti');
                else if (validationErrors.length > 0) showModal('error', 'Validasi Gagal', validationErrors.join(' | '), 'Perbaiki');
            });
        </script>
    @endpush
@endif
