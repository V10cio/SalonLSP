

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

// Notifikasi: toast untuk berhasil/info, pop-up untuk gagal/peringatan
window.tampilkanNotifikasi = async (daftar) => {
    for (const n of daftar) {
        // Pop-up dengan tombol WhatsApp
        if (n.wa) {
            await Swal.fire({
                icon: n.icon,
                title: n.title,
                text: n.text,
                showCancelButton: true,
                reverseButtons: true,
                confirmButtonText: n.wa.tombol,
                cancelButtonText: 'Nanti saja',
                confirmButtonColor: '#25D366',
                preConfirm: () => {
                    window.open(n.wa.url, '_blank', 'noopener');
                    return true;
                },
            });
            continue;
        }

        if (n.icon === 'success' || n.icon === 'info') {
            await Swal.fire({
                toast: true,
                position: 'top-end',
                icon: n.icon,
                title: n.title,
                text: n.text,
                showConfirmButton: false,
                showCloseButton: true,
                timer: 4500,
                timerProgressBar: true,
            });
        } else {
            await Swal.fire({
                icon: n.icon,
                title: n.title,
                text: n.text,
                html: n.html,
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#111111',
            });
        }
    }
};

// Cegah klik ganda: tombol submit berubah jadi "Memproses..."
document.addEventListener('submit', (event) => {
    if (event.defaultPrevented) return;

    const tombol = event.submitter ?? event.target.querySelector('button[type="submit"]');
    if (!tombol || tombol.dataset.loading === '1') return;

    const teksAsli = tombol.innerHTML;

    // ditunda agar nilai tombol (misal status=diterima) tetap ikut terkirim
    setTimeout(() => {
        tombol.dataset.loading = '1';
        tombol.dataset.teksAsli = teksAsli;
        tombol.disabled = true;
        tombol.classList.add('opacity-60', 'cursor-wait');
        tombol.textContent = 'Memproses...';
    }, 0);
});

// Kembalikan tombol kalau halaman dibuka lewat tombol Back
window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;
    document.querySelectorAll('button[data-loading="1"]').forEach((t) => {
        t.disabled = false;
        t.dataset.loading = '0';
        t.innerHTML = t.dataset.teksAsli;
        t.classList.remove('opacity-60', 'cursor-wait');
    });
});

// Admin: perbarui badge dan beri toast saat ada data baru (cek tiap 20 detik)
const penanda = document.querySelector('meta[name="admin-notifikasi-url"]');

if (penanda) {
    const namaMenu = {
        'admin.akun.index': 'pendaftaran akun',
        'admin.reservasi.index': 'reservasi',
        'admin.pembayaran.index': 'pembayaran',
    };
    let terakhir = null;

    const cek = async () => {
        try {
            const res = await fetch(penanda.content, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            if (!res.ok) return;

            const data = await res.json();

            Object.entries(data).forEach(([rute, jumlah]) => {
                document.querySelectorAll(`[data-badge="${rute}"]`).forEach((el) => {
                    el.textContent = jumlah;
                    el.classList.toggle('hidden', jumlah === 0);
                });
            });

            // jangan menimpa pop-up konfirmasi yang sedang terbuka
            if (window.Swal.isVisible()) return;

            if (terakhir) {
                const baru = Object.keys(data).filter((r) => data[r] > (terakhir[r] ?? 0));
                if (baru.length) {
                    window.tampilkanNotifikasi([{
                        icon: 'info',
                        title: 'Ada yang perlu diverifikasi',
                        text: 'Masuk: ' + baru.map((r) => namaMenu[r]).join(', ') + ' baru.',
                    }]);
                }
            }

            terakhir = data;
        } catch (e) {
            // abaikan kegagalan jaringan sesaat
        }
    };

    cek();
    setInterval(cek, 20000);
}