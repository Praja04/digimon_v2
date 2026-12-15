# Panduan Alur Kerja (Workflow) Monitoring Storage Kimia

Dokumen ini menjelaskan alur kerja, peran pengguna, dan perbedaan rute halaman dalam modul **Monitoring Storage Kimia** pada aplikasi DIGIMON V2.

---

## 🗺️ Skema Alur Kerja

```
[1. Production Batch (PO)]
         │
         ▼
[2. Analis Field] ── Input Parameter Tangki & Volume ──> (Tabel monitoring_storage_kimia terisi)
         │
         ▼
[3. Analis Kimia] ── Input Hasil Lab & Status Awal (OK / NOT OK / Adjustment) ──> Notifikasi ke Foreman
         │
         ▼
[4. Foreman]      ── Peninjauan & Disposisi Final (Release / Hold / Resampling / dll) ──> Sync Server Produksi
         │
         ▼
[5. Analis Mikro & Tahap Lanjutan] ── Analisis Mikro & Dialirkan ke Storage Before Use / Filling
```

---

## 👥 Peran Pengguna & Perbedaan Halaman

| Peran User | Nama Halaman | URL Rute | Hak Akses & Deskripsi |
| :--- | :--- | :--- | :--- |
| **Analis Field** | **Daftar Monitoring Storage Kimia** | `/monitoring-storage-kimia` | • Menampilkan seluruh Batch Produksi / PO yang tersedia.<br>• Bertugas memasukkan data tangki storage, batch range, volume, dan parameter fisik lapangan. |
| **Analis Kimia** | **Daftar Analisa Monitoring Storage Kimia** | `/analisa/monitoring-storage-kimia` | • Menampilkan PO yang **sudah di-input** oleh Analis Field.<br>• Bertugas melengkapi parameter uji lab kimia dan menetapkan Status Awal (*OK*, *NOT OK*, *Adjustment*). |
| **Foreman** | **Daftar Analisa Monitoring Storage Kimia** | `/analisa/monitoring-storage-kimia` | • Menampilkan data yang siap diverifikasi.<br>• Bertugas memberikan **Disposisi Final** (*Release*, *Hold*, *Resampling*, *Leveling*, *Jalan Bareng*, dll). |
| **Analis Mikro** | **Monitoring Storage Mikro** | `/analisa/monitoring-storage-mikro` | • Menjalankan pengujian mikrobiologi pada produk yang ada di tangki storage. |

---

## 📝 Langkah-Langkah Detil Operasional

### 1. Pembuatan Batch Produksi (Production Batch)
- Data **Production Batch** (PO, Varian, Tanggal) dibuat atau ditarik dari sistem persiapan masak.
- PO ini akan otomatis terlihat di halaman **Monitoring Storage Kimia** (`/monitoring-storage-kimia`).

### 2. Input Data Storage oleh Analis Field
1. **Buka Rute:** `/monitoring-storage-kimia`
2. **Pilih PO:** Klik tombol **Detail / Eye** pada PO yang bersangkutan.
3. **Isi Form:** Masukkan Storage Tank, Batch Range, Volume, Suhu, Brix, pH awal, dll.
4. **Simpan:** Klik **Simpan**. 
> 💡 *Catatan: Setelah disimpan, data ini akan otomatis memicu record di tabel `monitoring_storage_kimia` sehingga PO tersebut akan muncul di halaman Analisa milik Analis Kimia & Foreman.*

### 3. Analisis Laboratorium & Status Awal oleh Analis Kimia
1. **Buka Rute:** `/analisa/monitoring-storage-kimia`
2. **Pilih PO:** Klik tombol **Lihat** pada PO yang sudah diisi oleh Analis Field.
3. **Isi Parameter Lab:** Masukkan parameter seperti Brix, Visco, NaCl, BJ, pH, aW, TN, Organoleptik, Aroma, Buih, Kristal, Endapan.
4. **Tentukan Status Awal:** Pilih status (`OK`, `NOT OK`, atau `Adjustment`).
5. **Simpan:** Data tersimpan dan notifikasi terkirim ke Foreman untuk minta review.

### 4. Verifikasi & Disposisi Final oleh Foreman
1. **Buka Rute:** `/analisa/monitoring-storage-kimia`
2. **Review Data:** Periksa parameter fisik & kimia yang telah diisi oleh Analis Field dan Analis Kimia.
3. **Tentukan Disposisi Final:** Pilih disposisi (misal: `Release`, `Resampling`, `Adjustment`, `Jalan Bareng`, `Leveling`).
4. **Simpan Disposisi:** Data tersimpan dan dikirimkan via API ke server produksi.
> 🔒 *Keamanan: Begitu Foreman memberikan Disposisi Final, Analis Kimia tidak dapat lagi mengubah data tanpa proses revisi resmi.*

### 5. Lanjut ke Tahap Storage Before Use & Filling
- Setelah tangki berstatus **Release** (baik secara Kimia maupun Mikro), produk dari tangki storage diperbolehkan untuk dialirkan ke proses **Storage Before Use** dan **Monitoring Daily Tank / Filling**.

---

## ❓ Troubleshooting / Pertanyaan Sering Diajukan (FAQ)

### Q: Mengapa tabel di halaman Foreman ("Analisa Monitoring Storage Kimia") kosong ("No data available in table")?
**A:** Karena query halaman Foreman menggunakan `ProductionBatch::has('monitoringStorageKimia')`. Tabel tersebut **hanya** akan menampilkan PO yang **sudah diisi data storage-nya oleh Analis Field**. Jika Analis Field belum meng-input data storage untuk PO tersebut, maka PO tersebut belum muncul di tabel Foreman.
