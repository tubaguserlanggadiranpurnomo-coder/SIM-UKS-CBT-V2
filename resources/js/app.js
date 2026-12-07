import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal;

document.addEventListener('DOMContentLoaded', () => {
    // 1. Render Lucide icons & start Alpine
    createIcons({ icons });
    Alpine.start();

    // 2. Flash messages & confirm dialogs via SweetAlert2
    const body = document.body;
    const flashSuccess = body.dataset.flashSuccess;
    const flashError = body.dataset.flashError;

    if (flashSuccess) {
        Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
        }).fire({ icon: 'success', title: flashSuccess });
    }

    if (flashError) {
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: flashError,
            confirmButtonColor: '#059669',
        });
    }

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form.dataset?.confirm || form.dataset.confirmed) return;
        e.preventDefault();
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: form.dataset.confirm,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, lanjutkan',
            cancelButtonText: 'Batal',
        }).then((r) => {
            if (r.isConfirmed) {
                form.dataset.confirmed = '1';
                form.submit();
            }
        });
    });

    // 3. Dashboard stat number counters (respect prefers-reduced-motion)
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion) return;

    document.querySelectorAll('[data-counter]').forEach((el, idx) => {
        const target = parseFloat(el.dataset.counter);
        if (isNaN(target)) return;

        const isDecimal = !Number.isInteger(target);
        const duration = 650;
        const startDelay = 60 + idx * 50;
        let startTime = null;

        const step = (timestamp) => {
            if (!startTime) startTime = timestamp;
            const elapsed = timestamp - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = target * eased;

            el.textContent = isDecimal
                ? current.toFixed(1)
                : Math.round(current).toLocaleString('id-ID');

            if (progress < 1) requestAnimationFrame(step);
        };

        setTimeout(() => requestAnimationFrame(step), startDelay);
    });
});
