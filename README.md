# BaliRental Mobile

## Tentang Project

BaliRental Mobile merupakan aplikasi rental motor dan mobil berbasis Flutter yang dibuat sebagai project mata kuliah. Aplikasi ini berfungsi sebagai media bagi pelanggan untuk melihat kendaraan yang tersedia, melakukan pemesanan (booking), serta melihat riwayat penyewaan. Seluruh data pada aplikasi diambil dari REST API yang dibuat menggunakan Laravel.

Project ini juga menjadi sarana untuk mempelajari pengembangan aplikasi mobile menggunakan Flutter serta komunikasi antara frontend dengan backend menggunakan API.

---

## Fitur Aplikasi

### Pelanggan

- Login
- Register
- Melihat daftar kendaraan
- Melihat detail kendaraan
- Booking kendaraan
- Melihat riwayat booking
- Profil pengguna
- Chat dengan admin

### Admin

- Login Admin
- Dashboard
- Mengelola data kendaraan
- Melihat data booking
- Menyetujui atau menolak booking
- Melihat laporan penyewaan

---

## Teknologi yang Digunakan

- Flutter
- Dart
- REST API
- Firebase
- Shared Preferences
- HTTP Package
- Firebase Firestore
- Firebase Cloud Messaging
---

## Struktur Folder

```
lib/
├── models/
├── services/
├── screens/
│   ├── auth/
│   ├── customer/
│   └── admin/
├── firebase_options.dart
└── main.dart
```

---

## Cara Menjalankan Project

Clone repository

```bash
git clone https://github.com/peltod-tod/bali-rental-mobile.git
```

Masuk ke folder project

```bash
cd bali-rental-mobile
```

Install package

```bash
flutter pub get
```

Menjalankan aplikasi Android

```bash
flutter run
```

Menjalankan aplikasi Web

```bash
flutter run -d chrome
```

---


## Database

Data aplikasi disimpan menggunakan database MySQL melalui backend Laravel.

Tabel utama yang digunakan yaitu:

- users
- kendaraan
- rental
- chat

---

## Tujuan Project

Project ini dibuat sebagai media pembelajaran dalam mengembangkan aplikasi mobile menggunakan Flutter yang terhubung dengan backend Laravel. Selain itu, project ini juga digunakan sebagai tugas mata kuliah dan portofolio pengembangan aplikasi.

---

## Pengembang

Nama : Rivaldo Dwi R

Program Studi : Sistem Komputer

Semester : 6

---

## Catatan

Project ini masih terus dikembangkan sehingga beberapa fitur akan diperbaiki dan ditambahkan pada versi berikutnya.
