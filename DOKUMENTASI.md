# Dokumentasi Sistem Mesin Absen Tazkia

> Sistem manajemen absensi berbasis web untuk STEI Tazkia, terintegrasi dengan mesin absen ZKTeco via protokol iClock Push Communication.

---

## Daftar Isi

1. [Gambaran Umum](#gambaran-umum)
2. [Arsitektur Sistem](#arsitektur-sistem)
3. [Teknologi yang Digunakan](#teknologi-yang-digunakan)
4. [Instalasi & Setup](#instalasi--setup)
5. [Struktur Database](#struktur-database)
6. [Protokol iClock (Komunikasi Mesin)](#protokol-iclock-komunikasi-mesin)
7. [Endpoint API Mesin](#endpoint-api-mesin)
8. [Fitur Aplikasi](#fitur-aplikasi)
9. [Struktur Direktori](#struktur-direktori)
10. [Konfigurasi Mesin ZKTeco](#konfigurasi-mesin-zkteco)
11. [Pengujian Protokol](#pengujian-protokol)
12. [Referensi](#referensi)

---

## Gambaran Umum

Sistem ini adalah aplikasi web Laravel yang berfungsi sebagai **server penerima data** dari mesin absen ZKTeco (fingerprint/face recognition). Mesin absen mengirimkan data kehadiran secara otomatis ke server menggunakan protokol HTTP proprietary ZKTeco (iClock Push Protocol v3.7).

```
┌─────────────────┐     HTTP Push      ┌──────────────────────┐
│  Mesin Absen    │ ─────────────────► │   Server Laravel      │
│  ZKTeco         │                    │   (mesin-absen-tazkia)│
│  (Fingerprint/  │ ◄───────────────── │                       │
│   Face/Card)    │   Command Response │   /iclock/cdata       │
└─────────────────┘                    │   /iclock/getrequest  │
                                       │   /iclock/devicecmd   │
                                       └──────────────────────┘
                                                  │
                                                  ▼
                                       ┌──────────────────────┐
                                       │     Database MySQL    │
                                       │  - devices           │
                                       │  - checkinout        │
                                       │  - user_infos        │
                                       │  - template_fingers  │
                                       │  - device_cmds       │
                                       │  - devlogs           │
                                       └──────────────────────┘
```

---

## Arsitektur Sistem

### Alur Kerja Utama

```
1. HANDSHAKE
   Mesin nyala → GET /iclock/cdata?SN=xxx&options=all
   Server → kirim konfigurasi (stamp values, interval sync, dll)

2. PUSH DATA ABSENSI
   Mesin → POST /iclock/cdata?table=ATTLOG
   Body  → data absensi tab-separated
   Server → simpan ke tabel checkinout

3. PUSH DATA PEGAWAI & SIDIK JARI
   Mesin → POST /iclock/cdata?table=OPERLOG
   Body  → data USER dan FP
   Server → simpan ke user_infos dan template_fingers

4. COMMAND POLLING
   Mesin → GET /iclock/getrequest?SN=xxx (setiap 10 detik)
   Server → kirim command jika ada antrian (C:1:CHECK, C:2:REBOOT, dll)

5. COMMAND RESPONSE
   Mesin → POST /iclock/devicecmd
   Body  → ID=1&Return=0&CMD=CHECK&Result=...
   Server → update status command di device_cmds
```

---

## Teknologi yang Digunakan

| Komponen | Teknologi | Versi |
|---|---|---|
| Framework Backend | Laravel | ^12.0 |
| PHP | PHP | ^8.2 |
| Database | MySQL | 8.x |
| Auth Scaffolding | Laravel Breeze | ^2.x |
| UI Reaktif | Livewire | ^3.x |
| Tabel Interaktif | ramonrietdijk/livewire-tables | ^4.x |
| CSS Framework | Tailwind CSS | ^4.x |
| Build Tool | Vite | ^7.x |
| Font | Instrument Sans (bunny.net) | — |

---

## Instalasi & Setup

### Prasyarat

- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL 8.x

### Langkah Instalasi

```bash
# 1. Clone / masuk ke direktori proyek
cd mesin-absen-tazkia

# 2. Install dependensi PHP
composer install

# 3. Install dependensi Node
npm install

# 4. Salin file environment
cp .env.example .env
php artisan key:generate

# 5. Konfigurasi database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mesin_absensi
DB_USERNAME=root
DB_PASSWORD=your_password

# 6. Jalankan migrasi
php artisan migrate

# 7. (Opsional) Seed data awal
php artisan db:seed

# 8. Build assets frontend
npm run build

# 9. Jalankan server
php artisan serve
```

### Akses Aplikasi

| URL | Keterangan |
|---|---|
| `http://localhost:8000/login` | Halaman login admin |
| `http://localhost:8000/dashboard` | Dashboard utama |
| `http://localhost:8000/devices` | Manajemen mesin |
| `http://localhost:8000/attendance` | Data kehadiran |

---

## Struktur Database

### Tabel `devices` — Master Mesin Absen

| Kolom | Tipe | Keterangan |
|---|---|---|
| `SN` | VARCHAR(20) PK | Serial number mesin (identifier unik) |
| `DeviceName` | VARCHAR(50) | Nama mesin |
| `IPAddress` | VARCHAR(50) | Alamat IP mesin |
| `Platform` | VARCHAR(50) | Platform/hardware mesin |
| `FWVersion` | VARCHAR(50) | Versi firmware |
| `State` | TINYINT | Status: 0=offline, 1=online |
| `LastActivity` | TIMESTAMP | Waktu aktivitas terakhir |
| `LogStamp` | VARCHAR(50) | Stamp absensi (untuk resume sync) |
| `OpLogStamp` | VARCHAR(50) | Stamp operasi (untuk resume sync) |
| `AttPhotoStamp` | VARCHAR(50) | Stamp foto absensi |
| `TransTimes` | VARCHAR(100) | Jadwal sync (format: `HH:MM;HH:MM`) |
| `TransInterval` | SMALLINT | Interval cek data baru (menit) |
| `UserCount` | INT | Jumlah pengguna terdaftar di mesin |
| `FPCount` | INT | Jumlah sidik jari terdaftar |
| `TransactionCount` | INT | Jumlah record transaksi |
| `PushVersion` | VARCHAR(20) | Versi protokol push yang digunakan mesin |

### Tabel `checkinout` — Record Absensi

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | BIGINT PK | Auto increment |
| `sn` | VARCHAR(20) | Serial number mesin (FK ref: devices.SN) |
| `employee_id` | VARCHAR(20) | ID pegawai |
| `checktime` | DATETIME | Waktu absensi |
| `checktype` | TINYINT | Tipe: 0=Masuk, 1=Pulang, 2=Istirahat Keluar, 3=Istirahat Masuk, 4=Lembur Masuk, 5=Lembur Pulang |
| `verifycode` | TINYINT | Metode verifikasi: 0=Password, 1=Sidik Jari, 2=Kartu, 3=Wajah |
| `WorkCode` | VARCHAR(10) | Kode pekerjaan (opsional) |
| `stamp` | BIGINT | Timestamp integer untuk resume sync |

> **UNIQUE constraint:** `(sn, employee_id, checktime, checktype)` — mencegah duplikasi data absensi.

### Tabel `device_cmds` — Antrian Command ke Mesin

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | BIGINT PK | Auto increment |
| `SN` | VARCHAR(20) | Serial number mesin target |
| `CmdOrder` | INT | Urutan command (incrementing per device) |
| `CmdContent` | LONGTEXT | Isi command (misal: `CHECK`, `REBOOT`) |
| `CmdCommitTime` | TIMESTAMP | Waktu command dibuat di server |
| `CmdTransTime` | TIMESTAMP | Waktu command dikirim ke mesin (null = belum) |
| `CmdOverTime` | TIMESTAMP | Waktu mesin selesai eksekusi |
| `CmdReturn` | INT | Return code: 0=sukses, 1=gagal, 2=timeout |
| `user_id` | BIGINT | User yang membuat command |

### Tabel `user_infos` — Data Pegawai dari Mesin

| Kolom | Tipe | Keterangan |
|---|---|---|
| `userid` | INT PK | Auto increment |
| `badgenumber` | VARCHAR(20) | ID pegawai (PIN di mesin) |
| `name` | VARCHAR(100) | Nama pegawai |
| `Card` | VARCHAR(50) | Nomor kartu |
| `Privilege` | TINYINT | Level akses: 0=User, 6=Enroller, 14=Admin, 15=SuperAdmin |
| `SN` | VARCHAR(20) | Mesin asal data |

### Tabel `template_fingers` — Template Sidik Jari

| Kolom | Tipe | Keterangan |
|---|---|---|
| `templateid` | INT PK | Auto increment |
| `userid` | INT | ID pegawai |
| `FingerID` | SMALLINT | Nomor jari (0-9, lihat mapping di bawah) |
| `Template` | LONGTEXT | Data template dalam Base64 |
| `Valid` | SMALLINT | 1=valid, 0=tidak valid |
| `SN` | VARCHAR(20) | Mesin asal |

**Mapping FingerID:**

| ID | Jari |
|---|---|
| 0 | Kelingking Kiri |
| 1 | Manis Kiri |
| 2 | Tengah Kiri |
| 3 | Telunjuk Kiri |
| 4 | Ibu Jari Kiri |
| 5 | Ibu Jari Kanan |
| 6 | Telunjuk Kanan |
| 7 | Tengah Kanan |
| 8 | Manis Kanan |
| 9 | Kelingking Kanan |

### Tabel `devlogs` — Log Operasi Mesin

| Kolom | Tipe | Keterangan |
|---|---|---|
| `SN` | VARCHAR(20) | Serial number mesin |
| `OP` | VARCHAR(50) | Tipe operasi |
| `Object` | VARCHAR(100) | Objek yang dioperasikan |
| `Cnt` | INT | Jumlah sukses |
| `ECnt` | INT | Jumlah error |
| `OpTime` | TIMESTAMP | Waktu operasi |

---

## Protokol iClock (Komunikasi Mesin)

### Tentang Protokol

Protokol **iClock Push Communication** (ZKTeco, v3.7) adalah protokol HTTP proprietary yang digunakan mesin absen ZKTeco untuk mengirim data ke server. Karakteristik utama:

- **Client-initiated**: Mesin yang memulai semua komunikasi
- **HTTP-based**: Berjalan di atas HTTP/1.1 biasa (port 80 atau custom)
- **Stamp-based sync**: Mesin hanya mengirim data baru sejak stamp terakhir
- **Pull command**: Server menaruh command di antrian, mesin polling setiap N detik
- **Encoding**: UTF-8 (atau GB2312 untuk teks Chinese)
- **Delimiter**: Tab (`\t`) untuk antar field, newline (`\n`) untuk antar record

### Format Data ATTLOG

```
ATTLOG	PIN=<employee_id>	Datetime=<YYYYMMDDHHmmss>	Verify=<mode>	Status=<type>	Workcode=<code>
```

Contoh nyata:
```
ATTLOG	PIN=1001	Datetime=20240601083012	Verify=1	Status=0	Workcode=
ATTLOG	PIN=1002	Datetime=20240601083145	Verify=2	Status=0	Workcode=
ATTLOG	PIN=1001	Datetime=20240601170005	Verify=1	Status=1	Workcode=
```

### Format Data USER (OPERLOG)

```
USER	PIN=<id>	Name=<nama>	Pri=<level>	Passwd=<pass>	Card=<card>	Grp=<group>	TZ=<tz>	Verify=<mode>
```

### Format Data FP / Sidik Jari (OPERLOG)

```
FP	PIN=<id>	FID=<finger_id>	Size=<size>	Valid=<0/1>	TMP=<base64_template>
```

### Format Command dari Server

```
C:<CmdOrder>:<CommandName> <Parameters>
```

Contoh:
```
C:1:CHECK
C:2:INFO
C:3:REBOOT
C:4:DATA UPDATE USERINFO PIN=1001	Name=Budi	Pri=0
```

---

## Endpoint API Mesin

> ⚠️ Endpoint-endpoint ini **tidak dilindungi auth middleware** karena diakses langsung oleh mesin absen.

### `GET /iclock/cdata` — Handshake Awal

Dipanggil mesin saat pertama kali connect atau setelah reboot.

**Query Parameters:**

| Parameter | Wajib | Keterangan |
|---|---|---|
| `SN` | Ya | Serial number mesin |
| `options` | Ya | Harus berisi `all` |
| `pushver` | Tidak | Versi protokol push mesin |
| `INFO` | Tidak | Info perangkat (fw, jumlah user, dll) |

**Contoh Request:**
```
GET /iclock/cdata?SN=ABC123456&options=all&pushver=2.2.14
```

**Contoh Response:**
```
GET OPTION FROM: ABC123456
ATTLOGStamp=None
OPERLOGStamp=9999
ATTPHOTOStamp=None
ErrorDelay=30
Delay=10
TransTimes=00:00;14:05
TransInterval=1
TransFlag=TransData AttLog OpLog AttPhoto
TimeZone=7
Realtime=1
Encrypt=None
```

---

### `POST /iclock/cdata` — Menerima Data dari Mesin

Digunakan mesin untuk mengirim berbagai jenis data.

**Query Parameters:**

| Parameter | Keterangan |
|---|---|
| `SN` | Serial number mesin |
| `table` | Tipe data: `ATTLOG`, `OPERLOG`, `ATTPHOTO` |
| `Stamp` | Nilai stamp terakhir mesin |

**Contoh: Push Absensi**
```http
POST /iclock/cdata?SN=ABC123456&table=ATTLOG&Stamp=9999

ATTLOG	PIN=1001	Datetime=20240601083012	Verify=1	Status=0	Workcode=
ATTLOG	PIN=1002	Datetime=20240601083145	Verify=2	Status=0	Workcode=
```

**Response:**
```
OK:2
```
*(angka = jumlah record yang diproses)*

---

### `GET /iclock/getrequest` — Polling Command

Dipanggil mesin secara berkala untuk mengambil command yang antri.

**Contoh Request:**
```
GET /iclock/getrequest?SN=ABC123456
```

**Response (ada command):**
```
C:5:CHECK
```

**Response (tidak ada command):**
```
OK
```

---

### `POST /iclock/devicecmd` — Laporan Hasil Command

Mesin melaporkan hasil eksekusi command.

**Contoh Request Body:**
```
ID=5&Return=0&CMD=CHECK&Result=
```

| Field | Keterangan |
|---|---|
| `ID` | CmdOrder yang dilaporkan |
| `Return` | 0=sukses, 1=gagal, 2=timeout |
| `CMD` | Nama command |
| `Result` | Data hasil (untuk command INFO berisi info perangkat) |

---

## Fitur Aplikasi

### Dashboard
- Ringkasan total mesin terdaftar
- Total absensi hari ini
- Status mesin (online/offline real-time)
- Grafik absensi per hari (opsional)

### Manajemen Mesin (`/devices`)
- Daftar semua mesin dengan status online/offline (real-time Livewire polling 5 detik)
- Tambah mesin manual
- Edit konfigurasi mesin (nama, interval sync, jadwal sync)
- Hapus mesin
- **Aksi command via tombol:**
  - **Check** — paksa mesin kirim data sekarang
  - **Info** — ambil info perangkat terkini
  - **Transfer Ulang** — reset stamp, paksa kirim semua data dari awal
  - **Reboot** — restart mesin dari jarak jauh

### Data Kehadiran (`/attendance`)
- Tabel semua record absensi dengan filter:
  - Filter tanggal (range)
  - Filter mesin (by SN)
  - Filter status (Masuk / Pulang / dll)
- Polling real-time (opsional, setiap 5 detik)
- Badge warna per status absensi

### Data Pegawai
- Daftar pegawai yang tersinkron dari mesin
- Jumlah sidik jari terdaftar per pegawai

### Log Mesin
- Log operasi mesin (connect, transfer data, error)
- Log upload sidik jari

---

## Struktur Direktori

```
mesin-absen-tazkia/
├── app/
│   ├── Custom/                    # Parser & DTO protokol iClock
│   │   ├── CDataParser.php        # Parser data ATTLOG
│   │   ├── OperLog.php            # Parser data OPERLOG (USER, FP)
│   │   ├── DeviceOptions.php      # Generate response handshake
│   │   ├── UserInfo.php           # DTO data pegawai
│   │   └── FP.php                 # DTO data sidik jari
│   ├── Http/Controllers/
│   │   ├── IclockController.php   # Handler protokol mesin (inti)
│   │   └── DeviceController.php   # CRUD + command mesin (UI)
│   ├── Livewire/
│   │   ├── DevicesTable.php       # Tabel mesin real-time
│   │   └── AttendedTable.php      # Tabel absensi real-time
│   └── Models/
│       ├── Device.php             # Model mesin absen
│       ├── Attendance.php         # Model record absensi
│       ├── DeviceCmd.php          # Model antrian command
│       ├── DeviceLog.php          # Model log operasi
│       ├── UserInfo.php           # Model data pegawai
│       └── TemplateFinger.php     # Model template sidik jari
├── database/migrations/
│   ├── ..._create_devices_table.php
│   ├── ..._create_devlogs_table.php
│   ├── ..._create_device_cmds_table.php
│   ├── ..._create_checkinout_table.php
│   ├── ..._create_user_infos_table.php
│   └── ..._create_template_fingers_table.php
├── resources/views/
│   ├── auth/login.blade.php       # Halaman login (custom design)
│   ├── layouts/app.blade.php      # Layout utama dengan sidebar
│   ├── dashboard.blade.php        # Halaman dashboard
│   ├── devices/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── show.blade.php
│   └── attendance/
│       └── index.blade.php
└── routes/
    ├── web.php                    # Routes utama + iClock endpoints
    └── auth.php                   # Routes auth (dari Breeze)
```

---

## Konfigurasi Mesin ZKTeco

Untuk menghubungkan mesin absen ZKTeco ke server ini:

1. **Masuk ke menu mesin** → Communication → ADMS / Cloud Server
2. **Isi pengaturan:**
   ```
   Server Address : <IP server atau domain>
   Port           : 80 (atau port aplikasi)
   HTTPS          : No (gunakan HTTP biasa)
   ```
3. **Aktifkan Real-time Upload:**
   ```
   Realtime Upload : Enabled
   Upload Interval : 1 menit
   ```
4. **Test koneksi** — mesin akan melakukan handshake ke `/iclock/cdata`
5. **Cek di aplikasi** → menu Perangkat, mesin baru akan muncul otomatis

> **Catatan:** Pastikan server dapat diakses dari jaringan mesin (bukan localhost saat mesin di jaringan berbeda). Gunakan IP publik atau domain jika mesin dan server di jaringan berbeda.

---

## Pengujian Protokol

Anda bisa menguji endpoint protokol menggunakan `curl` tanpa mesin fisik:

### Test Handshake
```bash
curl "http://localhost:8000/iclock/cdata?SN=TEST001&options=all&pushver=2.2.14"
```
**Expected output:**
```
GET OPTION FROM: TEST001
ATTLOGStamp=None
...
```

### Test Push Absensi
```bash
curl -X POST \
  "http://localhost:8000/iclock/cdata?SN=TEST001&table=ATTLOG&Stamp=0" \
  --data-binary $'ATTLOG\tPIN=1001\tDatetime=20240601083012\tVerify=1\tStatus=0\tWorkcode=\nATTLOG\tPIN=1002\tDatetime=20240601083145\tVerify=1\tStatus=0\tWorkcode='
```
**Expected output:** `OK:2`

### Test Polling Command
```bash
curl "http://localhost:8000/iclock/getrequest?SN=TEST001"
```
**Expected output:** `OK` (atau `C:1:CHECK` jika ada command pending)

### Test Report Command
```bash
curl -X POST \
  "http://localhost:8000/iclock/devicecmd?SN=TEST001" \
  --data "ID=1&Return=0&CMD=CHECK&Result="
```

---

## Referensi

| Dokumen | Keterangan |
|---|---|
| `ilide.info-attendance-push-communication-protocol-*.pdf` | Dokumentasi resmi protokol ZKTeco iClock Push v3.7 |
| `C:\Users\User\Documents\project\IclockLaravel` | Proyek referensi implementasi |
| [ZKTeco Official Docs](https://www.zkteco.com) | Website resmi ZKTeco |

---

*Dibuat untuk STEI Tazkia — Sistem Absensi Terpadu*
