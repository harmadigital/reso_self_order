# UI/UX BRIEF
## RESO Prime – Self Order (QR Table Ordering)

---

## 1. Latar Belakang
Modul **RESO Prime Self Order** dirancang untuk memungkinkan customer melakukan pemesanan mandiri dengan cara **scan QR di meja**, memilih menu melalui perangkat mobile, dan melakukan pembayaran langsung tanpa interaksi dengan kasir.

Brief ini berfokus pada **desain UI/UX (User Interface & User Experience)** yang:
- Mobile-first
- Mudah digunakan oleh first-time user
- Terintegrasi secara teknis dengan ekosistem **RESO Prime (POS, Order, Kitchen, Payment)**

Dokumen ini menjadi acuan utama bagi:
- UI/UX Designer
- Frontend Engineer
- Product Owner / Business Analyst

---

## 2. Tujuan UX (UX Goals)

### Tujuan Utama
1. Mempercepat proses pemesanan customer
2. Mengurangi beban kasir dan waiter
3. Meminimalkan kesalahan input pesanan
4. Memberikan pengalaman pemesanan yang intuitif

### Indikator Keberhasilan (UX KPI)
- Time to first item: < 10 detik
- Jumlah tap dari entry ke checkout: ≤ 6 tap
- Checkout success rate: > 90%
- Drop-off rate di menu page: < 15%

---

## 3. Profil Pengguna (User Context)

| Aspek | Karakteristik |
|------|--------------|
| Perangkat | Smartphone (Android / iOS) |
| Posisi | Duduk di meja makan |
| Kondisi | Satu tangan, waktu terbatas |
| Tingkat literasi digital | Umum / awam |
| Kebutuhan utama | Cepat pesan & bayar |

Implikasi desain:
- One-hand usage
- Touch target besar
- Minim input teks
- Tanpa login

---

## 4. Prinsip Desain UI/UX

### 4.1 Mobile First
- Lebar desain utama: 360–430px
- Tidak mengandalkan layout desktop
- Semua aksi utama dapat dijangkau ibu jari

### 4.2 Simplicity & Clarity
- Satu tujuan utama per layar
- CTA (Call To Action) jelas
- Tidak ada fitur non-esensial

### 4.3 Progressive Disclosure
- Informasi detail (modifier, catatan) muncul saat dibutuhkan
- Tidak menampilkan semua opsi di awal

### 4.4 Persistent Action
- Sticky bottom bar untuk keranjang & checkout

---

## 5. Struktur Alur UI (UI Flow)

```
Scan QR
  ↓
Konfirmasi Meja
  ↓
Menu List
  ↓
Detail Item (Bottom Sheet)
  ↓
Keranjang
  ↓
Checkout
  ↓
Pembayaran
  ↓
Status Pesanan
```

---

## 6. Spesifikasi UI per Layar

### 6.1 Konfirmasi Meja
**Tujuan:**
Memberikan kejelasan bahwa customer berada di meja yang benar.

**Elemen UI:**
- Nama outlet
- Logo outlet (opsional)
- Label besar: Nomor Meja
- Tombol: Mulai Pesan

**Catatan UX:**
- Tanpa input form
- QR tidak valid menampilkan error sederhana

---

### 6.2 Menu List
**Tujuan:**
Menampilkan menu dengan cepat dan mudah dipahami.

**Elemen UI:**
- Header: nama outlet + ikon search
- Category tabs (horizontal scroll)
- Kartu menu item

**Kartu Menu:**
- Nama menu
- Harga
- Foto (opsional)
- Tombol tambah (+)

**Aturan UX:**
- Item habis (sold out) nonaktif
- Scroll tetap smooth

---

### 6.3 Detail Item (Bottom Sheet)
**Tujuan:**
Menampilkan detail item tanpa memutus konteks menu.

**Elemen UI:**
- Nama & harga
- Foto item
- Modifier (radio / checkbox)
- Catatan khusus
- Pengatur jumlah
- Tombol: Tambah ke Keranjang

**Aturan UX:**
- Modifier wajib harus dipilih
- Default qty = 1

---

### 6.4 Keranjang
**Tujuan:**
Memberikan kontrol penuh terhadap item yang dipesan.

**Elemen UI:**
- Daftar item
- Edit jumlah
- Hapus item
- Ringkasan harga

**Aturan UX:**
- Update total harga real-time
- Keranjang kosong diarahkan kembali ke menu

---

### 6.5 Checkout
**Tujuan:**
Memastikan user memahami total pembayaran sebelum bayar.

**Elemen UI:**
- Ringkasan akhir
- Pajak & service
- Pilihan metode pembayaran

**Aturan UX:**
- Metode bayar tidak tersedia disembunyikan
- QRIS ditampilkan paling atas

---

### 6.6 Pembayaran
**Tujuan:**
Menyelesaikan transaksi pembayaran.

**Elemen UI:**
- QR pembayaran (QRIS)
- Countdown timer
- Status pembayaran

**Aturan UX:**
- Tidak auto-refresh halaman
- Bisa melanjutkan jika user kembali ke halaman

---

### 6.7 Status Pesanan
**Tujuan:**
Memberikan visibilitas progres pesanan.

**Elemen UI:**
- Nomor order
- Nomor meja
- Timeline status pesanan
- Tombol: Tambah Pesanan
- Tombol: Panggil Staff (opsional)

**Aturan UX:**
- Update status real-time
- Tambah pesanan tidak menghapus session

---

## 7. Komponen UI Wajib

| Komponen | Spesifikasi |
|--------|-------------|
| Button | Tinggi minimal 44px |
| Bottom Bar | Sticky + shadow ringan |
| Card | Radius 12–16px |
| Bottom Sheet | Swipeable |
| Toast | Feedback singkat |
| Skeleton Loader | Saat loading |

---

## 8. Integrasi UX dengan RESO Prime

- Semua order berasal dari channel: `SELF_ORDER`
- UI tidak menampilkan detail teknis POS
- Session meja dijaga oleh backend
- Error teknis ditampilkan dengan bahasa user-friendly

---

## 9. Error Handling UX

| Kondisi | Respon UX |
|-------|-----------|
| Pembayaran gagal | Dialog + retry |
| Session habis | Reload halus |
| Menu habis | Label & disable |
| Koneksi lambat | Loader + retry |

---

## 10. Teknologi yang Direkomendasikan

- Platform: Web App / PWA
- Framework: React / Vue / Svelte
- Realtime: SSE / Polling fallback
- Asset: WebP + lazy loading

---

## 11. Output yang Diharapkan

1. Wireframe semua layar
2. Prototype high-fidelity (mobile)
3. Design system & component list
4. Handoff spec ke frontend

---

**Dokumen ini menjadi acuan resmi desain UI/UX untuk modul RESO Prime Self Order.**

