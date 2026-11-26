

import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Alpine = Alpine;

Alpine.start();
window.Swal = Swal;

// Pop-up konfirmasi untuk form/tombol yang punya atribut data-confirm
document.addEventListener('submit', (event) => {
    const form = event.target;
    const pesan = event.submitter?.dataset.confirm ?? form.dataset.confirm;

    if (!pesan || form.dataset.confirmed === '1') {
        return;
    }

    event.preventDefault();

    Swal.fire({
        title: 'Konfirmasi',
        text: pesan,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, lanjutkan',
        cancelButtonText: 'Batal',
    }).then((hasil) => {
        if (hasil.isConfirmed) {
            form.dataset.confirmed = '1';
            form.requestSubmit(event.submitter ?? undefined);
        }
    });
});

// Animasi muncul saat di-scroll
document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
});
