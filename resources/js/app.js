import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal;

document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        theme: localStorage.getItem('theme') === 'dark' ? 'dark' : 'light',
        init() {
            this.apply();
        },
        toggle() {
            this.theme = this.theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('theme', this.theme);
            this.apply();
        },
        apply() {
            const isDark = this.theme === 'dark';
            document.documentElement.classList.toggle('dark', isDark);
            document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
        },
    });

    Alpine.store('sidebar', {
        isExpanded: window.innerWidth >= 1280 ? localStorage.getItem('sidebarExpanded') !== 'false' : false,
        isMobileOpen: false,
        isHovered: false,
        toggleExpanded() {
            this.isExpanded = !this.isExpanded;
            this.isMobileOpen = false;
            if (window.innerWidth >= 1280) {
                localStorage.setItem('sidebarExpanded', this.isExpanded);
            }
        },
        toggleMobileOpen() {
            this.isMobileOpen = !this.isMobileOpen;
        },
        setMobileOpen(val) {
            this.isMobileOpen = val;
        },
        setHovered(val) {
            if (window.innerWidth >= 1280 && !this.isExpanded) {
                this.isHovered = val;
            }
        },
    });
});

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.dataset.confirm) {
        return;
    }

    if (form.dataset.confirmed === 'true') {
        return;
    }

    event.preventDefault();

    Swal.fire({
        title: form.dataset.confirmTitle || 'Konfirmasi Tindakan',
        text: form.dataset.confirm,
        icon: form.dataset.confirmIcon || 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d92d20',
        cancelButtonColor: '#667085',
        confirmButtonText: form.dataset.confirmButton || 'Ya, Lanjutkan',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            form.dataset.confirmed = 'true';
            form.submit();
        }
    });
});

Alpine.start();


if (document.querySelector('.kelasin-landing')) {
    import('./landing-motion').then(({ initLandingMotion }) => initLandingMotion());
}
