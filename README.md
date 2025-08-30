# QRIS Real Generator (Midtrans)

QRIS Real Generator adalah aplikasi web sederhana untuk **membuat QRIS yang nyata** menggunakan **Midtrans API**. QRIS yang dihasilkan bisa langsung dibayar melalui e-wallet seperti **Gopay, ShopeePay, Dana, OVO**, dll.

---

## Fitur

- Input nama merchant & nominal transaksi
- Generate QRIS resmi via Midtrans
- Tampil QR Code di web
- Bisa dibuka & dibayar langsung via e-wallet
- Link QRIS untuk download atau share

---

## Teknologi

- PHP 8+
- Composer
- Midtrans PHP SDK
- HTML + CSS sederhana

---

## Persiapan

1. Daftar di [Midtrans](https://midtrans.com/) → dapatkan **Server Key & Client Key**.
2. Install PHP & Composer.
3. Clone repository ini:

```bash
git clone https://github.com/IlyasAlhafiz/qris-generator.git
cd qris-generator
composer install
