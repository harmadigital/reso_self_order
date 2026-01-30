# RESO Prime - Self Order Module

Modul pemesanan mandiri (Self Order) berbasis web untuk customer, terintegrasi dengan ekosistem RESO Prime. Memungkinkan customer melakukan scan QR, memilih menu, dan checkout secara mandiri melalui browser smartphone.

## 📱 Tech Stack
- **Framework**: Laravel 10 (PHP)
- **Frontend Logic**: Alpine.js (Lightweight reactive framework)
- **Styling**: Tailwind CSS
- **Icons**: Heroicons (SVG)
- **State Management**: Alpine.js Reactive State + LocalStorage (untuk persistensi Keranjang)

## 🚀 Fitur & Progress Pekerjaan

### 1. Landing & Konfirmasi Meja ✅
- [x] Deteksi nomor meja dari URL (`/order/{table}/menu`).
- [x] UI Landing page sederhana untuk konfirmasi lokasi.

### 2. Halaman Menu (Menu Browser) ✅
- [x] **Mobile-first Design**: Layout dioptimalkan untuk layar 360-430px.
- [x] **Sticky Category Tabs**: Navigasi kategori yang menempel di atas saat scroll.
- [x] **ScrollSpy**: Tab aktif otomatis berubah mengikuti posisi scroll konten.
- [x] **Search & Filter**: Pencarian menu real-time (Debounced search untuk performa).
- [x] **Item Cards**: Menampilkan foto, harga, badge (Bestseller/Sold Out).

### 3. Detail Item & Kustomisasi ✅
- [x] **Bottom Sheet Modal**: Tampilan detail produk yang muncul dari bawah (UX mobile friendly).
- [x] **Sticky Back Button**: Tombol tutup/kembali yang selalu terlihat jelas di atas gambar.
- [x] **Logic Varian & Harga**:
  - **Varian (Radio)**: Single selection. Memilih varian akan **mengganti harga dasar** produk (Full Price Override). Contoh: *Size Regular (350rb)* vs *Jumbo (500rb)*.
  - **Add-ons (Checkbox)**: Multiple selection. Menambah harga ekstra di atas harga varian. Contoh: *Extra Sauce (+15rb)*.
- [x] **Catatan Khusus**: Textarea untuk request customer.

### 4. Keranjang & Checkout (Frontend) ✅
- [x] **Cart Persistence**: Data keranjang disimpan di Browser LocalStorage (tidak hilang saat refresh).
- [x] **Cart Actions**: Tambah/Kurang Qty, Hapus Item.
- [x] **Halaman Checkout**:
  - Ringkasan pesanan dengan detail varian & addons.
  - **Kalkulasi Biaya**: Subtotal + Tax (10%) + Service (5%) = Grand Total.
  - UI Metode Pembayaran (Mockup QRIS & Cash).

### 5. Backend Logic (Controller) ⚠️
- [x] Struktur Data Dummy (`getDummyMenuData`) yang kompleks (mendukung varian harga & addons).
- [x] Endpoint Search JSON.
- [ ] *Pending*: Submit Order ke Database.
- [ ] *Pending*: Integrasi Payment Gateway.

## 📋 Requirement & UX Brief (Ringkasan)
Mengacu pada `ui_ux_brief_reso_prime_self_order.md`:

- **UX Goals**: Zero learning curve, "Time to first item" < 10 detik.
- **Batasan**: Web based (bukan native app), harus ringan.
- **Karakteristik**: Penggunaan satu tangan (Thumb zone friendly).

## 🛠️ Cara Menjalankan Project

1.  **Clone Repository**
2.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```
3.  **Setup Environment**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
4.  **Run Development**
    ```bash
    # Terminal 1 (Laravel Server)
    php artisan serve

    # Terminal 2 (Vite Hot Reload)
    npm run dev
    ```
5.  **Akses Browser**
    Buka `http://127.0.0.1:8000/order/5` (Angka 5 adalah contoh nomor meja).
