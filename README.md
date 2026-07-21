# Halaman Login - PeduliBerbagi (Laravel)

Halaman login bertema platform donasi (mirip Kitabisa), palet warna coklat hangat/earthy — tidak mencolok, cocok untuk kesan terpercaya & hangat.

## Isi folder

```
resources/views/auth/login.blade.php   -> halaman login utama
routes/web.php                          -> contoh route (tinggal gabung ke routes/web.php kamu)
```

## Cara pakai

1. Copy `resources/views/auth/login.blade.php` ke folder `resources/views/auth/` di project Laravel kamu (timpa file lama kalau sudah ada, misalnya dari Breeze).
2. Pastikan ada route bernama `login` yang mengarah ke view ini (lihat contoh di `routes/web.php`). Kalau kamu pakai Laravel Breeze/Fortify, route ini biasanya sudah otomatis tersedia.
3. Form sudah pakai `@csrf` dan `route('login')` untuk method POST, jadi tinggal disambungkan ke `AuthController` / logic login kamu.
4. Tombol "Daftar sekarang" mengarah ke `route('register')` — sesuaikan/hapus kalau belum ada.

## Catatan styling

- Pakai Tailwind CSS via CDN (`cdn.tailwindcss.com`) supaya langsung bisa dibuka tanpa proses build. Kalau project kamu sudah setup Tailwind lewat Vite, kamu bisa hapus tag `<script src="https://cdn.tailwindcss.com">` dan pindahkan config warna di `tailwind.config.js` kamu, lalu load lewat `@vite`.
- Font: **Fraunces** (judul/display) + **Inter** (body), diambil dari Google Fonts.
- Palet warna: coklat kopi gelap (`coffee-800/900`), krem hangat (`coffee-50`), aksen terracotta (`clay`) dan hijau sage kecil untuk elemen "progress" — semua nuansa hangat, tidak neon/mencolok.
- Layout split 2 kolom: kiri panel cerita + indikator progress donasi (elemen signature), kanan form login. Otomatis jadi 1 kolom di layar kecil (mobile-responsive).

Tinggal sesuaikan nama brand "PeduliBerbagi" dan copy teksnya sesuai nama platform kamu.
