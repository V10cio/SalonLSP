

import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import morph from '@alpinejs/morph';

window.Alpine = Alpine;
Alpine.plugin(morph);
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

        if (n.toast || n.icon === 'success' || n.icon === 'info') {
            await Swal.fire({
                toast: true,
                position: 'top-end',
                icon: n.icon,
                title: n.title,
                text: n.text,
                showConfirmButton: false,
                showCloseButton: true,
                timer: 5000,
                timerProgressBar: true,
                didOpen: (el) => {
                    if (!n.url) return;
                    el.style.cursor = 'pointer';
                    el.addEventListener('click', (e) => {
                        if (!e.target.closest('.swal2-close')) window.location.href = n.url;
                    });
                },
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

// ===== Real-time: cek notifikasi dan segarkan halaman otomatis (tiap 5 detik) =====
const metaFeed = document.querySelector('meta[name="notifikasi-feed"]');
const metaLive = document.querySelector('meta[name="live-refresh"]');
const headerLive = { 'X-Requested-With': 'XMLHttpRequest', 'X-Live': '1' };

// Antrean toast: tampil satu per satu dan menunggu pop-up lain selesai
const antreanToast = [];
let antreanBerjalan = false;

const jalankanAntrean = async () => {
    if (antreanBerjalan) return;
    antreanBerjalan = true;

    while (antreanToast.length) {
        while (window.Swal.isVisible()) {
            await new Promise((r) => setTimeout(r, 400));
        }
        await window.tampilkanNotifikasi([antreanToast.shift()]);
    }

    antreanBerjalan = false;
};

// Lonceng notifikasi di navigasi
let tandaLonceng = '';

const perbaruiLonceng = (data) => {
    document.querySelectorAll('[data-notif-badge]').forEach((el) => {
        el.textContent = data.belum_dibaca > 99 ? '99+' : data.belum_dibaca;
        el.classList.toggle('hidden', data.belum_dibaca === 0);
    });

    const tanda = JSON.stringify(data.terbaru.map((n) => [n.id, n.dibaca, n.waktu]));
    if (tanda === tandaLonceng) return;
    tandaLonceng = tanda;

    document.querySelectorAll('[data-notif-list]').forEach((daftar) => {
        daftar.replaceChildren();

        if (!data.terbaru.length) {
            const kosong = document.createElement('div');
            kosong.className = 'px-4 py-8 text-center text-sm text-neutral-400';
            kosong.textContent = 'Belum ada notifikasi.';
            daftar.appendChild(kosong);
            return;
        }

        data.terbaru.forEach((n) => {
            const item = document.createElement('a');
            item.href = n.buka;
            item.className = 'block px-4 py-3 border-b border-neutral-100 hover:bg-neutral-50 '
                + (n.dibaca ? '' : 'bg-amber-50');

            const judul = document.createElement('div');
            judul.className = 'text-sm font-medium';
            judul.textContent = n.judul;

            const pesan = document.createElement('div');
            pesan.className = 'text-xs text-neutral-600 mt-0.5';
            pesan.textContent = n.pesan;

            const waktu = document.createElement('div');
            waktu.className = 'text-[10px] uppercase tracking-[.15em] text-neutral-400 mt-1';
            waktu.textContent = n.waktu;

            item.append(judul, pesan, waktu);
            daftar.appendChild(item);
        });
    });
};

const cekNotifikasi = async () => {
    if (!metaFeed) return;

    const res = await fetch(metaFeed.content, {
        headers: { ...headerLive, Accept: 'application/json' },
        credentials: 'same-origin',
        cache: 'no-store',
    });

    if (res.status === 401 || res.status === 419) {
        window.location.reload();
        return;
    }
    if (!res.ok) return;

    const data = await res.json();

    // Badge menu admin
    Object.entries(data.badge ?? {}).forEach(([rute, jumlah]) => {
        document.querySelectorAll(`[data-badge="${rute}"]`).forEach((el) => {
            el.textContent = jumlah;
            el.classList.toggle('hidden', jumlah === 0);
        });
    });

    perbaruiLonceng(data);

    if (data.baru.length > 3) {
        antreanToast.push({
            icon: 'info',
            toast: true,
            title: 'Notifikasi baru',
            text: `Anda memiliki ${data.baru.length} notifikasi baru.`,
        });
    } else {
        data.baru.forEach((n) => antreanToast.push({
            icon: n.tipe,
            toast: true,
            title: n.judul,
            text: n.pesan,
            url: n.buka,
        }));
    }

    jalankanAntrean();
};

// Halaman: ambil versi terbaru dari server, perbarui hanya bagian yang berubah
let htmlTerakhir = null;

const segarkanHalaman = async () => {
    const akar = document.querySelector('[data-live-root]');
    if (!metaLive || !akar) return;

    const res = await fetch(window.location.href, {
        headers: { ...headerLive, Accept: 'text/html' },
        credentials: 'same-origin',
        cache: 'no-store',
    });

    // sesi habis: server mengalihkan ke halaman lain
    if (res.redirected && new URL(res.url).pathname !== window.location.pathname) {
        window.location.href = res.url;
        return;
    }
    if (!res.ok) return;

    const dokumen = new DOMParser().parseFromString(await res.text(), 'text/html');
    const baru = dokumen.querySelector('[data-live-root]');
    if (!baru || baru.dataset.liveRoot !== akar.dataset.liveRoot) return;

    const html = baru.innerHTML;

    if (htmlTerakhir === null) {
        htmlTerakhir = html;
        return;
    }

    if (html === htmlTerakhir) return;
    if (window.Swal.isVisible()) return; // coba lagi di siklus berikutnya

    htmlTerakhir = html;

    try {
        window.Alpine.morph(akar, baru.outerHTML, {
    updating(el, toEl, childrenOnly, skip) {
        // elemen bertanda data-live-skip (misalnya form pencarian) tidak disentuh
        if (el.hasAttribute && el.hasAttribute('data-live-skip')) skip();
    },
});
    } catch (e) {
        console.error('Gagal memperbarui halaman otomatis:', e);
    }
};

let sedangBerjalan = false;

const siklus = async () => {
    if (sedangBerjalan || document.hidden) return;
    sedangBerjalan = true;

    try {
        await Promise.allSettled([cekNotifikasi(), segarkanHalaman()]);
    } finally {
        sedangBerjalan = false;
    }
};

if (metaFeed || metaLive) {
    setTimeout(siklus, 800);
    setInterval(siklus, 5000);
    document.addEventListener('visibilitychange', siklus);
}
