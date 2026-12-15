# Visit Flow

Visit Flow adalah prototype aplikasi untuk mengelola rencana kunjungan sales.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Frontend | Next.js 16, React 19, TypeScript |
| Styling | Tailwind CSS 4 |
| Backend | Laravel 13, PHP 8.4 |
| Database | MySQL 8 |
| Environment | Docker Compose |

## Keputusan Teknis

Memilih Next.js dengan TypeScript untuk frontend karena pengembangan UI yang terstruktur. Laravel digunakan sebagai backend karena menyediakan ekosistem yang matang untuk REST API, authentication, authorization, validasi, ORM, dan automated testing. MySQL dipilih sebagai database karena mendukung relational dan pengelolaan data yang terstruktur. Pemilihan teknologi didasarkan pada pengalaman dan penguasaan terhadap stack tersebut, proses development dapat lebih efisien dan fokus pada penyelesaian business requirements, keamanan, dan kualitas aplikasi.

Seluruh data yang ditampilkan dan dikelola frontend diperoleh melalui API backend.

## Cara Menjalankan

### Menggunakan Docker

#### 1. Persiapan Environment

Salin file `.env.example` pada root project:

```bash
cp .env.example .env
```

Salin file `.env.example` pada backend:

```bash
cp backend/.env.example backend/.env
```

#### 2. Generate Laravel Application Key

Jalankan perintah:

```bash
docker compose run --rm backend php artisan key:generate --show
```

Masukkan key yang dihasilkan ke variabel `APP_KEY` pada root `.env`.

Pastikan `APP_KEY` diteruskan melalui konfigurasi environment service backend di `docker-compose.yml`.

#### 3. Menjalankan Aplikasi

Build dan jalankan seluruh service:

```bash
docker compose up -d --build
```

Periksa status container:

```bash
docker compose ps
```

Aplikasi dapat diakses melalui:

- Frontend: `http://localhost:3000`
- Backend: `http://localhost:8000`

#### 4. Menjalankan Seeder

Setelah seluruh container aktif dan database siap, jalankan seeder untuk mengisi database dengan data dummy:

```bash
docker compose exec backend php artisan db:seed
```

Seeder dijalankan saat pertama kali menyiapkan database atau ketika ingin mengisi ulang data dummy.

### Tanpa Docker

#### 1. Persiapan Environment

Salin file environment:

```bash
cp backend/.env.example backend/.env
cp frontend/.env.example frontend/.env
```

Sesuaikan konfigurasi koneksi database pada `backend/.env` agar mengarah ke MySQL lokal.

Gunakan `DB_HOST=127.0.0.1` untuk koneksi database lokal.

Pastikan konfigurasi API frontend menggunakan:

```env
NEXT_PUBLIC_API_URL=http://localhost:8000/api
```

#### 2. Persiapan Database

Buat database MySQL dengan nama sesuai konfigurasi `DB_DATABASE` pada `backend/.env`.

Import schema database secara manual menggunakan file `database/001_schema.sql`:

```bash
mysql -u root -p visit_flow < database/001_schema.sql
```

Sesuaikan username dan nama database dengan konfigurasi lokal.

#### 3. Menjalankan Backend

Masuk ke direktori backend:

```bash
cd backend
```

Install dependency:

```bash
composer install
```

Generate Laravel Application Key:

```bash
php artisan key:generate
```

Jalankan backend:

```bash
php artisan serve
```

Backend dapat diakses melalui `http://localhost:8000`.

#### 4. Menjalankan Frontend

Buka terminal baru dan masuk ke direktori frontend:

```bash
cd frontend
```

Install dependency:

```bash
npm install
```

Jalankan frontend:

```bash
npm run dev
```

Frontend dapat diakses melalui `http://localhost:3000`.

#### 5. Menjalankan Seeder

Setelah database siap dan backend sudah dikonfigurasi, jalankan:

```bash
cd backend
php artisan db:seed
```

Seeder dijalankan saat pertama kali menyiapkan database atau ketika ingin mengisi ulang data dummy.

## Menjalankan Unit Test

Jalankan seluruh unit test backend melalui Docker:

```bash
docker compose exec backend php artisan test
```

## Login

Gunakan akun sales berikut untuk masuk ke aplikasi:

| Field | Value |
|---|---|
| Email | sales1@email.com |
| Password | password123 |

Akun tersebut telah dibuat melalui database seeder.

## Penggunaan AI

Estimasi penggunaan AI dalam proses development: **30%**.

AI digunakan sebagai alat bantu untuk:
- Membantu membuat unit test untuk menguji fungsionalitas aplikasi.
- Membantu menyusun konfigurasi Docker dan Docker Compose.
- Membantu mengidentifikasi dan memperbaiki error selama proses development.

## Batasan yang Diketahui

- Aplikasi menggunakan MySQL lokal.
- Data database disimpan secara lokal dan ditujukan untuk kebutuhan prototype dan pengujian.
- Frontend bergantung pada backend API untuk memperoleh dan mengelola data aplikasi.