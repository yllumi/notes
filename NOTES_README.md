# Aplikasi Notes Sederhana

Aplikasi notes sederhana yang dibuat menggunakan CodeIgniter 4 dengan pattern MVC.

## Fitur

- ✅ **CRUD Lengkap**: Create, Read, Update, Delete catatan
- ✅ **Search**: Pencarian berdasarkan judul dan konten
- ✅ **Responsive Design**: Menggunakan Bootstrap 5
- ✅ **Pagination**: Pembagian halaman untuk daftar catatan
- ✅ **Validasi**: Validasi input form
- ✅ **Flash Messages**: Notifikasi sukses/error
- ✅ **Timestamps**: Otomatis menyimpan waktu dibuat dan diupdate

## Struktur Database

### Tabel `notes`
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `title` (VARCHAR 255, REQUIRED)
- `content` (TEXT, NULLABLE)
- `created_at` (DATETIME)
- `updated_at` (DATETIME)

## Struktur MVC

### Model
- `app/Models/NoteModel.php` - Model untuk operasi database

### Controller
- `app/Controllers/Notes.php` - Controller untuk semua operasi CRUD

### Views
- `app/Views/layout/main.php` - Layout utama
- `app/Views/notes/index.php` - Halaman daftar catatan
- `app/Views/notes/show.php` - Halaman detail catatan
- `app/Views/notes/create.php` - Halaman buat catatan baru
- `app/Views/notes/edit.php` - Halaman edit catatan

## Routes

| Method | URL | Action | Description |
|--------|-----|--------|-------------|
| GET | `/` | Notes::index | Redirect ke daftar catatan |
| GET | `/notes` | Notes::index | Menampilkan daftar catatan |
| GET | `/notes/show/{id}` | Notes::show | Menampilkan detail catatan |
| GET | `/notes/create` | Notes::create | Form buat catatan baru |
| POST | `/notes/store` | Notes::store | Menyimpan catatan baru |
| GET | `/notes/edit/{id}` | Notes::edit | Form edit catatan |
| POST | `/notes/update/{id}` | Notes::update | Mengupdate catatan |
| GET | `/notes/delete/{id}` | Notes::delete | Menghapus catatan |

## Instalasi

1. **Clone atau download project ini**

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Setup database**
   - Buat database MySQL
   - Copy `.env` dan sesuaikan konfigurasi database:
   ```env
   database.default.hostname = localhost
   database.default.database = notes
   database.default.username = your_username
   database.default.password = your_password
   ```

4. **Jalankan migration**
   ```bash
   php spark migrate
   ```

5. **Jalankan seeder (optional)**
   ```bash
   php spark db:seed NotesSeeder
   ```

6. **Jalankan server development**
   ```bash
   php spark serve
   ```

7. **Buka browser**
   ```
   http://localhost:8080
   ```

## Screenshot Fitur

### Daftar Catatan
- Grid responsive dengan card layout
- Search functionality
- Pagination
- Quick action buttons (View, Edit, Delete)

### Detail Catatan
- Tampilan lengkap konten catatan
- Informasi waktu dibuat dan diupdate
- Action buttons untuk edit dan delete

### Form Create/Edit
- Validasi input
- Auto-resize textarea
- User-friendly interface

## Teknologi yang Digunakan

- **Backend**: CodeIgniter 4.6.3
- **Frontend**: Bootstrap 5.1.3
- **Icons**: Font Awesome 6.0.0
- **Database**: MySQL/MariaDB
- **PHP**: >= 8.1

## Lisensi

MIT License - silakan gunakan dan modifikasi sesuai kebutuhan.