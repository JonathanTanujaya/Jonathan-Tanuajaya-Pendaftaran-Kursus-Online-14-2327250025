@php
    $flashSuccess = session('success');
    $flashInfo = session('info');
    $flashWarning = session('warning');
    $flashError = session('error');
    $validationErrors = (isset($errors) && $errors->any()) ? $errors->all() : [];
@endphp

@if ($flashSuccess || $flashInfo || $flashWarning || $flashError || ! empty($validationErrors))
    <div
        id="kelasin-flash-messages"
        class="sr-only"
        aria-live="polite"
        data-success="{{ $flashSuccess }}"
        data-info="{{ $flashInfo }}"
        data-warning="{{ $flashWarning }}"
        data-error="{{ $flashError }}"
    >
        @if ($flashSuccess)<span>{{ $flashSuccess }}</span>@endif
        @if ($flashInfo)<span>{{ $flashInfo }}</span>@endif
        @if ($flashWarning)<span>{{ $flashWarning }}</span>@endif
        @if ($flashError)<span>{{ $flashError }}</span>@endif
        @foreach ($validationErrors as $validationError)
            <span>{{ $validationError }}</span>
        @endforeach
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (!window.Swal) return;

                const success = @json($flashSuccess);
                const info = @json($flashInfo);
                const warning = @json($flashWarning);
                const error = @json($flashError);
                const validationErrors = @json($validationErrors);

                if (success) {
                    window.Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: success,
                        showConfirmButton: false,
                        timer: 3500,
                        timerProgressBar: true,
                    });
                } else if (info) {
                    window.Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'info',
                        title: info,
                        showConfirmButton: false,
                        timer: 3500,
                        timerProgressBar: true,
                    });
                }

                if (error) {
                    window.Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        text: error,
                        confirmButtonColor: '#465fff',
                        confirmButtonText: 'Tutup',
                    });
                } else if (warning) {
                    window.Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: warning,
                        confirmButtonColor: '#465fff',
                        confirmButtonText: 'Mengerti',
                    });
                } else if (validationErrors.length > 0) {
                    window.Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: validationErrors.join(' | '),
                        confirmButtonColor: '#465fff',
                        confirmButtonText: 'Perbaiki',
                    });
                }
            });
        </script>
    @endpush
@endif
