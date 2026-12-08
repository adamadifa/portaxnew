# Panduan Wildcard Subdomain (Cloudflare + aaPanel)

Panduan ini untuk menghubungkan semua subdomain (`*.portax.my.id`) ke 1 aplikasi Laravel di VPS aaPanel tanpa perlu menambahkan subdomain satu per satu di Cloudflare maupun aaPanel.

---

## Prasyarat

- Domain utama (`portax.my.id`) sudah menggunakan **Nameserver Cloudflare**.
- VPS sudah terinstall **aaPanel** (Nginx/Apache + PHP + Laravel project sudah terpasang).
- Anda mengetahui **IP Public VPS** aaPanel.

---

## Langkah 1: Tambah Wildcard DNS di Cloudflare

1. Login ke [Cloudflare Dashboard](https://dash.cloudflare.com) lalu pilih domain `portax.my.id`.
2. Buka menu **DNS** -> **Records**.
3. Pastikan record untuk domain utama (`@`) sudah mengarah ke IP VPS:
   - **Type**: `A`
   - **Name**: `@` (atau `portax.my.id`)
   - **IPv4 address**: `<IP_VPS_AAPANEL>`
   - **Proxy status**: **Proxied** (ikon awan oranye)
4. Klik **Add record** untuk wildcard subdomain:
   - **Type**: `A`
   - **Name**: `*`
   - **IPv4 address**: `<IP_VPS_AAPANEL>`
   - **TTL**: `Auto`
   - **Proxy status**: **Proxied** (ikon awan oranye)
5. Klik **Save**.

> **Catatan**: Paket Cloudflare Free sudah mendukung **Universal SSL** untuk wildcard 1 level (`*.portax.my.id`).

---

## Langkah 2: Buat Origin Certificate di Cloudflare (Berlaku 15 Tahun)

Origin Certificate digunakan untuk mengamankan jalur **Cloudflare <-> VPS aaPanel** tanpa perlu perpanjangan Let's Encrypt setiap 90 hari.

1. Di Cloudflare Dashboard, buka menu **SSL/TLS** -> **Origin Server**.
2. Klik **Create Certificate**.
3. Biarkan opsi default:
   - **Generate private key and CSR with Cloudflare** (RSA 2048).
   - **Hostnames**: pastikan terisi `*.portax.my.id` dan `portax.my.id`.
   - **Certificate Validity**: `15 years`.
4. Klik **Create**.
5. **Simpan/Copy** dua teks yang muncul (hanya tampil sekali):
   - **Origin Certificate** (`-----BEGIN CERTIFICATE----- ...`)
   - **Private Key** (`-----BEGIN PRIVATE KEY----- ...`)

---

## Langkah 3: Tambah Wildcard Domain di aaPanel

1. Login ke **aaPanel** VPS Anda.
2. Buka menu **Website** -> klik nama website project Laravel Anda.
3. Masuk ke tab **Domain Manager**:
   - Tambahkan domain: `*.portax.my.id`
   - Klik **Add**.
4. *(Opsional tapi disarankan)* Jika VPS hanya menjalankan project ini, klik **Default Website** (di halaman daftar Website aaPanel) lalu pilih site ini agar semua subdomain yang mengarah ke IP VPS otomatis masuk ke project ini.
5. Pastikan **Site directory** -> **Running directory** mengarah ke folder `/public` milik Laravel.

---

## Langkah 4: Pasang SSL di aaPanel & Aktifkan Full (strict)

1. Masih di pengaturan Website aaPanel, buka tab **SSL**.
2. Pilih **Other Certificate**.
3. Paste:
   - **Key (KEY)**: isi dengan **Private Key** dari Cloudflare.
   - **Certificate (PEM format)**: isi dengan **Origin Certificate** dari Cloudflare.
4. Klik **Save** lalu aktifkan **Force HTTPS** (opsional).
5. Kembali ke **Cloudflare Dashboard** -> **SSL/TLS** -> **Overview**.
6. Ubah encryption mode menjadi **Full (strict)**.

---

## Langkah 5: Penyesuaian Laravel (`.env` & Proxy)

1. **Session Domain (`.env`)**:
   - Jika tiap subdomain/PT berdiri sendiri (login terpisah per subdomain), pastikan `SESSION_DOMAIN` dikosongkan atau `null`:
     ```env
     SESSION_DOMAIN=null
     ```
   - Jika ingin 1x login berlaku untuk semua subdomain:
     ```env
     SESSION_DOMAIN=.portax.my.id
     ```
2. **APP_URL (`.env`)**:
   - Bisa diisi domain utama, misal `APP_URL=https://portax.my.id`.
3. **Nama PT di Halaman Login**:
   - `resources/views/auth/login.blade.php` sudah menggunakan `request()->getHost()`, sehingga subdomain baru otomatis terbaca sesuai daftar `$companies`.
4. Jalankan clear cache config di server setelah edit `.env`:
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

---

## Verifikasi

1. Buka salah satu subdomain di browser, misal `https://intirasapanganpersada.portax.my.id/login`.
2. Pastikan:
   - Ikon gembok HTTPS aktif (tidak ada warning sertifikat).
   - Judul halaman dan heading menampilkan nama PT sesuai subdomain.
   - Coba akses subdomain acak, misal `https://test.portax.my.id/login` -> harus tetap membuka aplikasi Laravel (menampilkan `Portax` karena tidak ada di daftar `$companies`).

---

## Troubleshooting

| Masalah | Penyebab | Solusi |
|---|---|---|
| `ERR_TOO_MANY_REDIRECTS` | Mode SSL Cloudflare masih `Flexible`, sementara aaPanel/Laravel memaksa HTTPS | Ubah mode SSL Cloudflare ke **Full (strict)** dan pastikan Origin Certificate sudah terpasang di aaPanel |
| Error `525` atau `526` | Mode SSL `Full (strict)` tapi SSL di aaPanel belum dipasang atau expired | Pasang ulang **Origin Certificate** di aaPanel -> tab **SSL** -> **Other Certificate** |
| Subdomain baru membuka halaman default aaPanel / site lain | `*.portax.my.id` belum ditambahkan di Domain Manager aaPanel | Tambahkan `*.portax.my.id` di **Domain Manager** aaPanel atau set site sebagai **Default Website** |
| Warning "Your connection is not private" | Proxy status di Cloudflare DNS masih **DNS only** (awan abu-abu) | Ubah status record `*` di Cloudflare DNS menjadi **Proxied** (awan oranye) |
