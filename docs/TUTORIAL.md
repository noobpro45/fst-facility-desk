# BAB I PERSIAPAN & INSTALASI ENVIRONMENT

## 1.1 Gambaran Umum Aplikasi

**FST Facility Desk (Campus Service & Facility Management)** adalah aplikasi web layanan pelaporan kerusakan dan pemeliharaan fasilitas kampus untuk **Fakultas Sains dan Teknologi — UIN Syarif Hidayatullah Jakarta** (Jl. Ir. H. Juanda No. 95, Ciputat, Tangerang Selatan). Aplikasi ini dirancang untuk menghubungkan civitas akademika (mahasiswa, dosen, dan tenaga kependidikan) dengan tim sarana-prasarana serta pengelola fakultas dalam satu alur kerja digital yang terukur.

Secara fungsional, sistem mencakup siklus hidup penanganan fasilitas kampus secara utuh: registrasi dan autentikasi tiga peran pengguna (**Admin**, **Petugas**, dan **Pelapor**), pengelolaan data master kategori dan lokasi gedung/lantai/ruangan berkoordinat GPS, pengiriman tiket pengaduan disertai bukti foto kerusakan, pelacakan transisi status penanganan (`Menunggu`, `Diproses`, `Selesai`, `Ditolak`), ruang diskusi dua arah pada tiket, notifikasi in-app berbasis basis data, penilaian kualitas penanganan `1–5` bintang, dashboard analitik Bento Grid interaktif berbasis **Chart.js**, pemetaan titik gedung menggunakan **Google Maps**, serta pergantian bahasa antarmuka **Indonesia (`id`)** dan **Inggris (`en`)**.

## 1.2 Prasyarat Perangkat Lunak & Ekstensi PHP

Sebelum memulai pengembangan aplikasi, pastikan lingkungan komputer lokal telah memenuhi spesifikasi perangkat lunak berikut:

| Komponen | Versi Minimum | Fungsi Utama dalam Proyek |
| :--- | :--- | :--- |
| **PHP CLI & Web** | `>= 8.3` (Direkomendasikan `8.4` / `8.5`) | Runtime utama framework Laravel 13 dan fitur PHP Backed Enums |
| **Ekstensi PHP** | `pdo_sqlite`, `sqlite3`, `pdo_mysql`, `fileinfo`, `gd`, `mbstring`, `openssl` | Koneksi database SQLite/MySQL, validasi MIME upload gambar, dan pemrosesan foto |
| **Composer** | `2.x` | Manajemen paket PHP dan autoloading PSR-4 |
| **Node.js & npm** | Node `>= 20.x`, npm `>= 10.x` | Kompilasi aset Vite, Tailwind CSS v4, Alpine.js, dan Chart.js |
| **Git** | `>= 2.40` | Pengendalian versi kode sumber berbasis milestone |

Verifikasi ketersediaan seluruh perangkat melalui terminal:

```bash
php -v
php -m
composer -V
node -v
npm -v
```

Apabila menggunakan lingkungan Windows dengan konfigurasi direktori scan tambahan (`.php/conf.d`), pastikan ekstensi `pdo_sqlite`, `sqlite3`, `fileinfo`, dan `gd` telah aktif pada `php.ini`.

`[SCREENSHOT: Terminal menampilkan hasil verifikasi versi PHP, daftar ekstensi aktif, Composer, Node.js, dan npm]`

## 1.3 Inisialisasi Proyek Laravel & Dependensi Frontend

### 1.3.1 Pembuatan Proyek Laravel Baru

Buat kerangka proyek Laravel terbaru melalui Composer, lalu masuk ke direktori kerja proyek:

```bash
composer create-project laravel/laravel campus-facility-desk
cd campus-facility-desk
```

### 1.3.2 Instalasi Tailwind CSS v4, Alpine.js, dan Chart.js

Pasang pustaka interaktivitas ringan **Alpine.js** (untuk dropdown bahasa, lonceng notifikasi, pratinjau foto, dan direktori peta interaktif) serta **Chart.js** (untuk visualisasi grafik statistik dashboard):

```bash
npm install
npm install alpinejs chart.js
```

Konfigurasi berkas `package.json` proyek menggunakan Vite dan plugin resmi `@tailwindcss/vite`:

```json
{
    "private": true,
    "type": "module",
    "scripts": {
        "build": "vite build",
        "dev": "vite"
    },
    "devDependencies": {
        "@tailwindcss/vite": "^4.0.0",
        "concurrently": "^10.0.3",
        "laravel-vite-plugin": "^3.1",
        "tailwindcss": "^4.0.0",
        "vite": "^8.0.0"
    },
    "dependencies": {
        "alpinejs": "^3.17.6",
        "chart.js": "^4.5.1"
    }
}
```

## 1.4 Konfigurasi Environment (`.env`) & Penyimpanan Publik

Salin berkas `.env.example` menjadi `.env`, bangkitkan kunci enkripsi aplikasi, siapkan berkas basis data SQLite (atau sesuaikan kredensial MySQL), dan hubungkan penyimpanan publik (`storage/app/public`) ke `public/storage` agar foto kerusakan dapat diakses peramban:

```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan storage:link
```

Potongan konfigurasi inti pada berkas `.env`:

```ini
APP_NAME="FST Facility Desk"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=sqlite
FILESYSTEM_DISK=public
SESSION_DRIVER=database

# Opsional: Isi API Key Google Maps JS API; jika kosong otomatis memakai mode Embed Koordinat
GOOGLE_MAPS_API_KEY=
```

Tambahkan juga entri layanan Google Maps pada `config/services.php` agar kunci API dibaca melalui lapisan konfigurasi Laravel yang aman terhadap *config caching*:

```php
// File: config/services.php
'google_maps' => [
    'api_key' => env('GOOGLE_MAPS_API_KEY'),
],
```

`[SCREENSHOT: Output terminal saat menjalankan php artisan key:generate dan php artisan storage:link]`

## 1.5 Standar Sistem Desain Visual & Struktur Direktori

### 1.5.1 Konfigurasi Tipografi & Palet Warna (`resources/css/app.css`)

Antarmuka dirancang bergaya *clean institutional dashboard* dengan latar terang `#F8FAFC` (`Slate-50`), permukaan kartu `#FFFFFF`, garis batas halus `1px solid #E2E8F0`, serta warna aksen utama **Deep Emerald `#047857`** dan sekunder **Navy `#1E3A8A`**. Tipografi memadukan **Plus Jakarta Sans** untuk teks UI/heading dan **JetBrains Mono** untuk kode tiket, kode ruangan, koordinat GPS, serta angka KPI:

```css
/* File: resources/css/app.css */
@import 'tailwindcss';

@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';
@source '../**/*.blade.php';
@source '../**/*.js';

@theme {
    --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    --font-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, 'Liberation Mono', monospace;
}

@layer base {
    [x-cloak] {
        display: none !important;
    }

    html {
        font-family: var(--font-sans);
        background-color: #F8FAFC;
        color: #0F172A;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    h1, h2, h3, h4 {
        letter-spacing: -0.02em;
    }
}
```

### 1.5.2 Arsitektur Folder Proyek

Berikut adalah peta struktur folder utama aplikasi yang memisahkan lapisan Enum, Controller, Form Request, Model, Notification, Policy, Service, View, dan Translasi:

```text
app/
├── Enums/                  # UserRole, ReportStatus, ReportPriority
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # CategoryController, LocationController, UserController
│   │   ├── Auth/           # AuthenticatedSessionController, RegisteredUserController
│   │   ├── DashboardController.php
│   │   ├── FacilityMapController.php
│   │   ├── LocaleController.php
│   │   ├── NotificationController.php
│   │   ├── ProfileController.php
│   │   ├── ReportCommentController.php
│   │   ├── ReportController.php
│   │   ├── ReportRatingController.php
│   │   └── ReportStatusController.php
│   ├── Middleware/         # EnsureActiveUser, EnsureUserHasRole, SetLocale
│   └── Requests/           # Validasi FormRequest terpisah untuk seluruh form
├── Models/                 # User, Category, Location, Report, ReportComment, ReportRating
├── Notifications/          # ReportCreated, ReportStatusUpdated, ReportCommented
├── Policies/               # Otorisasi granular 6 model utama
└── Services/               # DashboardStatsService
database/
├── factories/              # Factory pengujian otomatis
├── migrations/             # Skema tabel lintas-DBMS (SQLite & MySQL)
└── seeders/                # UserSeeder, CategorySeeder, LocationSeeder, ReportSeeder
lang/
├── en/                     # 9 berkas translasi Bahasa Inggris
└── id/                     # 9 berkas translasi Bahasa Indonesia
resources/
├── css/app.css             # Konfigurasi tema Tailwind CSS v4
├── js/                     # app.js (Alpine.js) & charts.js (Chart.js)
└── views/                  # Layout, komponen SVG Lucide, halaman modul
```

---

# BAB II PERANCANGAN DATABASE & RELASI TABEL

## 2.1 Strategi Skema Lintas-DBMS & PHP Backed Enums

Agar migrasi berjalan identik baik pada **SQLite** maupun **MySQL/MariaDB** tanpa kendala perbedaan sintaks `ALTER ENUM`, kolom bertipe pilihan tetap (`role`, `priority`, `status`) disimpan sebagai `VARCHAR(20)` berindeks pada basis data, kemudian dipetakan secara *type-safe* menggunakan **PHP Backed Enums** pada layer model Eloquent.

### 2.1.1 Implementasi Enum Peran & Status Laporan

Buat tiga kelas Enum pada direktori `app/Enums/`:

```php
// File: app/Enums/UserRole.php
<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Petugas = 'petugas';
    case Pelapor = 'pelapor';

    public function label(): string
    {
        return __('enums.role.'.$this->value);
    }

    public function description(): string
    {
        return __('enums.role_desc.'.$this->value);
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Admin => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            self::Petugas => 'bg-blue-50 text-blue-900 border-blue-200',
            self::Pelapor => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
```

Untuk alur status laporan, `ReportStatus` sekaligus mendefinisikan aturan *state machine* transisi status yang diizinkan melalui metode `canTransitionTo()`:

```php
// File: app/Enums/ReportStatus.php
<?php

namespace App\Enums;

enum ReportStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return __('enums.status.'.$this->value);
    }

    public function canTransitionTo(self $next): bool
    {
        return match ($this) {
            self::Pending => in_array($next, [self::InProgress, self::Rejected], true),
            self::InProgress => in_array($next, [self::Resolved, self::Rejected], true),
            self::Resolved, self::Rejected => false,
        };
    }
}
```

## 2.2 Entity Relationship Diagram (ERD) & Spesifikasi Tabel

Basis data aplikasi terdiri atas tujuh tabel inti yang saling berelasi:

```mermaid
erDiagram
    users ||--o{ reports : "submits (user_id)"
    users ||--o{ reports : "handles (assigned_to)"
    categories ||--o{ reports : "categorizes"
    locations ||--o{ reports : "locates"
    reports ||--o{ report_comments : "has"
    users ||--o{ report_comments : "writes"
    reports ||--o| report_ratings : "receives"
    users ||--o{ report_ratings : "gives"
    users ||--o{ notifications : "receives"
```

Ringkasan fungsi setiap tabel utama:

| Nama Tabel | Primary Key | Relasi Foreign Key | Fungsi Utama |
| :--- | :--- | :--- | :--- |
| `users` | `id` (`BIGINT`) | - | Menyimpan akun Admin, Petugas, dan Pelapor beserta identitas, unit, bahasa pilihan, dan status aktif |
| `categories` | `id` (`BIGINT`) | - | Master 8 kategori fasilitas dwibahasa (`name_id`, `name_en`), slug unik, dan nama ikon SVG Lucide |
| `locations` | `id` (`BIGINT`) | - | Master lokasi terstruktur (`code`, `building`, `floor`, `room`) lengkap dengan `latitude` dan `longitude` |
| `reports` | `id` (`BIGINT`) | `user_id`, `assigned_to`, `category_id`, `location_id` | Tiket pengaduan kerusakan fasilitas, foto bukti awal, foto perbaikan, prioritas, status, dan waktu proses |
| `report_comments` | `id` (`BIGINT`) | `report_id`, `user_id` | Percakapan diskusi pada detail laporan sekaligus catatan otomatis perubahan status (`is_status_update`) |
| `report_ratings` | `id` (`BIGINT`) | `report_id` (`UNIQUE`), `user_id` | Penilaian kepuasan `1–5` bintang dan ulasan tertulis dari pelapor (maksimal 1 rating per laporan) |
| `notifications` | `id` (`UUID`) | `notifiable_type`, `notifiable_id` | Penyimpanan notifikasi in-app bawaan Laravel untuk laporan baru, perubahan status, dan komentar baru |

`[SCREENSHOT: Visualisasi ERD atau daftar tabel hasil migrasi pada aplikasi pengelola database]`

## 2.3 Implementasi Migration Tabel Inti

### 2.3.1 Migration Tabel `users`

Tabel `users` diperluas untuk mendukung role tiga tingkat, nomor identitas (NIM/NIP/NIDN), nomor telepon, unit/jurusan, preferensi bahasa (`id`/`en`), serta penanda akun aktif:

```php
// File: database/migrations/0001_01_01_000000_create_users_table.php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name', 120);
    $table->string('email', 150)->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->string('role', 20)->default('pelapor')->index();
    $table->string('identity_number', 40)->nullable()->index();
    $table->string('phone', 25)->nullable();
    $table->string('unit_or_department', 120)->nullable();
    $table->string('preferred_locale', 5)->default('id');
    $table->boolean('is_active')->default(true);
    $table->rememberToken();
    $table->timestamps();
});
```

### 2.3.2 Migration Tabel `categories` dan `locations`

Tabel `categories` menyimpan nama kategori dalam dua bahasa agar label master data ikut berubah saat pengguna mengganti Language Switcher, sedangkan tabel `locations` menyimpan struktur `building`, `floor`, `room` serta koordinat `DECIMAL(10, 7)` untuk integrasi Google Maps:

```php
// File: database/migrations/2026_01_01_000100_create_categories_table.php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name_id', 100);
    $table->string('name_en', 100);
    $table->string('slug', 120)->unique();
    $table->string('icon', 50)->nullable();
    $table->text('description')->nullable();
    $table->boolean('is_active')->default(true)->index();
    $table->timestamps();
});
```

```php
// File: database/migrations/2026_01_01_000101_create_locations_table.php
Schema::create('locations', function (Blueprint $table) {
    $table->id();
    $table->string('code', 30)->unique();
    $table->string('building', 100);
    $table->string('floor', 30);
    $table->string('room', 100);
    $table->decimal('latitude', 10, 7)->nullable();
    $table->decimal('longitude', 10, 7)->nullable();
    $table->text('description')->nullable();
    $table->boolean('is_active')->default(true)->index();
    $table->timestamps();

    $table->index(['building', 'floor']);
});
```

### 2.3.3 Migration Tabel `reports`, `report_comments`, dan `report_ratings`

Tabel `reports` menerapkan `restrictOnDelete()` pada `category_id` dan `location_id` demi menjaga integritas riwayat laporan, serta dilengkapi *composite index* untuk mempercepat query filter dan agregasi grafik dashboard:

```php
// File: database/migrations/2026_01_01_000200_create_reports_table.php
Schema::create('reports', function (Blueprint $table) {
    $table->id();
    $table->string('ticket_code', 25)->unique();
    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
    $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
    $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
    $table->string('title', 160);
    $table->text('description');
    $table->string('photo_path', 255);
    $table->string('resolution_photo_path', 255)->nullable();
    $table->string('priority', 20)->default('medium');
    $table->string('status', 20)->default('pending');
    $table->text('status_note')->nullable();
    $table->timestamp('processed_at')->nullable();
    $table->timestamp('resolved_at')->nullable();
    $table->timestamps();

    $table->index(['status', 'created_at']);
    $table->index(['category_id', 'status']);
    $table->index('location_id');
    $table->index(['user_id', 'created_at']);
    $table->index(['assigned_to', 'status']);
});
```

```php
// File: database/migrations/2026_01_01_000300_create_report_comments_table.php
Schema::create('report_comments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
    $table->text('body');
    $table->boolean('is_status_update')->default(false);
    $table->timestamps();

    $table->index(['report_id', 'created_at']);
});
```

```php
// File: database/migrations/2026_01_01_000301_create_report_ratings_table.php
Schema::create('report_ratings', function (Blueprint $table) {
    $table->id();
    $table->foreignId('report_id')->unique()->constrained('reports')->cascadeOnDelete();
    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
    $table->unsignedTinyInteger('rating');
    $table->text('feedback')->nullable();
    $table->timestamps();
});
```

## 2.4 Pemodelan Relasi Eloquent & Seeder Data Awal

Pada model `Report` (`app/Models/Report.php`), seluruh relasi ke pelapor (`reporter`), teknisi penanggung jawab (`assignee`), kategori (`category`), lokasi (`location`), komentar (`comments`), dan penilaian (`rating`) didefinisikan secara eksplisit:

```php
// File: app/Models/Report.php (potongan relasi Eloquent)
public function reporter(): BelongsTo
{
    return $this->belongsTo(User::class, 'user_id');
}

public function assignee(): BelongsTo
{
    return $this->belongsTo(User::class, 'assigned_to');
}

public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}

public function location(): BelongsTo
{
    return $this->belongsTo(Location::class);
}

public function comments(): HasMany
{
    return $this->hasMany(ReportComment::class)->orderBy('created_at')->orderBy('id');
}

public function rating(): HasOne
{
    return $this->hasOne(ReportRating::class);
}
```

`DatabaseSeeder` memanggil empat seeder berurutan: `UserSeeder` (5 akun demo 3 role), `CategorySeeder` (8 kategori fasilitas wajib: Ruang Kelas, Laboratorium, Komputer, Jaringan Internet, AC, Proyektor, Lift, Fasilitas Lainnya), `LocationSeeder` (12 ruangan tersebar di 4 gedung FST beserta koordinat GPS), dan `ReportSeeder` (8 contoh tiket berbagai status beserta foto dokumentasi otomatis, diskusi, dan rating).

---

# BAB III CODING AUTENTIKASI, HAK AKSES 3 ROLE & MASTER DATA

## 3.1 Registrasi Publik, Login, dan Isolasi Role Middleware

### 3.1.1 Registrasi Otomatis Berperan `Pelapor`

Sesuai matriks keamanan, pendaftaran akun publik hanya diperuntukkan bagi civitas pelapor. Sekalipun seseorang memanipulasi payload request dengan mengirimkan field `role=admin`, `RegisteredUserController` secara tegas mengunci `role` menjadi `UserRole::Pelapor`:

```php
// File: app/Http/Controllers/Auth/RegisteredUserController.php (metode store)
$user = User::create([
    'name' => $validated['name'],
    'email' => strtolower($validated['email']),
    'identity_number' => $validated['identity_number'] ?? null,
    'phone' => $validated['phone'] ?? null,
    'unit_or_department' => $validated['unit_or_department'] ?? null,
    'role' => UserRole::Pelapor,
    'preferred_locale' => app()->getLocale(),
    'is_active' => true,
    'password' => Hash::make($validated['password']),
]);
```

`[SCREENSHOT: Halaman Login dan Halaman Registrasi Akun Pelapor dengan desain dua kolom institusional FST]`

### 3.1.2 Middleware `EnsureUserHasRole` dan Pendaftaran pada `bootstrap/app.php`

Pemisahan hak akses pada level rute dikawal oleh `EnsureActiveUser` (memutus sesi otomatis jika akun dinonaktifkan Admin) dan `EnsureUserHasRole` (mengembalikan `403 Forbidden` jika role pengguna tidak termasuk dalam parameter rute):

```php
// File: app/Http/Middleware/EnsureUserHasRole.php
public function handle(Request $request, Closure $next, string ...$roles): Response
{
    $user = $request->user();

    if (! $user) {
        return redirect()->route('login');
    }

    if (! $user->is_active) {
        $locale = $request->session()->get('locale', app()->getLocale());
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('locale', $locale);

        return redirect()
            ->route('login')
            ->withErrors(['email' => __('auth.account_inactive')]);
    }

    $allowedRoles = collect($roles)
        ->flatMap(fn (string $role) => explode('|', $role))
        ->map(fn (string $role) => strtolower(trim($role)))
        ->filter()
        ->values()
        ->all();

    if ($allowedRoles !== [] && ! $user->hasRole(...$allowedRoles)) {
        abort(403, __('auth.forbidden_role'));
    }

    return $next($request);
}
```

Ketiga middleware (`SetLocale`, `EnsureActiveUser`, dan `EnsureUserHasRole`) didaftarkan secara terpusat di `bootstrap/app.php`:

```php
// File: bootstrap/app.php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->web(append: [
        SetLocale::class,
    ]);

    $middleware->alias([
        'active' => EnsureActiveUser::class,
        'role' => EnsureUserHasRole::class,
    ]);
})
```

## 3.2 Implementasi Language Switcher (`id` / `en`)

Middleware `SetLocale` dijalankan pada setiap request grup `web`. Middleware ini memeriksa session `locale`, lalu membaca preferensi akun `users.preferred_locale`, dan menyetel `App::setLocale()` beserta `Carbon::setLocale()`:

```php
// File: app/Http/Middleware/SetLocale.php
public const SUPPORTED_LOCALES = ['id', 'en'];

public function handle(Request $request, Closure $next): Response
{
    $locale = $request->session()->get('locale');

    if (! is_string($locale) || ! in_array($locale, self::SUPPORTED_LOCALES, true)) {
        $userLocale = $request->user()?->preferred_locale;
        if (is_string($userLocale) && in_array($userLocale, self::SUPPORTED_LOCALES, true)) {
            $locale = $userLocale;
            $request->session()->put('locale', $locale);
        } else {
            $fallback = config('app.locale', 'id');
            $locale = in_array($fallback, self::SUPPORTED_LOCALES, true) ? $fallback : 'id';
        }
    }

    App::setLocale($locale);
    Carbon::setLocale($locale);

    return $next($request);
}
```

Seluruh teks antarmuka dikelola pada sembilan berkas kamus yang simetris di `lang/id/*.php` dan `lang/en/*.php` (`auth`, `dashboard`, `enums`, `maps`, `master`, `profile`, `reports`, `ui`, dan `validation`). Untuk data master kategori, model `Category` menyediakan helper `localizedName()` yang otomatis memilih `name_en` saat bahasa aktif `en` dan `name_id` saat `id`.

`[SCREENSHOT: Dropdown Language Switcher pada topbar saat berpindah dari Bahasa Indonesia ke Bahasa Inggris]`

## 3.3 CRUD Master Data Khusus Admin (Kategori, Lokasi & Pengguna)

Seluruh rute administrasi dibungkus dalam grup `Route::middleware('role:admin')->prefix('admin')->name('admin.')` serta diperkuat oleh `CategoryPolicy`, `LocationPolicy`, dan `UserPolicy`.

### 3.3.1 Proteksi Integritas Saat Menghapus Kategori & Lokasi

Pada `CategoryController@destroy` dan `LocationController@destroy`, sistem menolak penghapusan apabila master data sudah pernah direferensikan oleh laporan pengaduan:

```php
// File: app/Http/Controllers/Admin/CategoryController.php (metode destroy)
public function destroy(Category $category): RedirectResponse
{
    Gate::authorize('delete', $category);

    if ($category->isReferencedByReports()) {
        return redirect()
            ->route('admin.categories.index')
            ->with('error', __('master.categories.delete_blocked'));
    }

    $category->delete();

    return redirect()
        ->route('admin.categories.index')
        ->with('status', __('master.categories.deleted'));
}
```

### 3.3.2 Proteksi Akun Diri Sendiri pada Manajemen Pengguna

Pada `UserPolicy` dan `UserController`, Administrator dapat membuat akun Petugas/Admin baru, mengubah role, serta menonaktifkan akun bermasalah, tetapi dicegah menonaktifkan atau menghapus akunnya sendiri agar sistem tidak pernah kehilangan pengelola utama.

`[SCREENSHOT: Halaman Master Kategori, Master Lokasi beserta koordinat GPS, dan Manajemen Pengguna pada akun Admin]`

---

# BAB IV CODING FORM PENGADUAN, UPLOAD FOTO, FILTER & MANAJEMEN STATUS

## 4.1 Generator Kode Tiket Otomatis & Validasi Upload Foto

### 4.1.1 Generator Kode Tiket `FST-YYYY-XXXX`

Setiap kali objek `Report` dibuat, *model event* `creating` pada `app/Models/Report.php` secara otomatis membangkitkan nomor tiket berurutan dengan format monospasi `FST-2026-0001`:

```php
// File: app/Models/Report.php
public static function generateTicketCode(?int $year = null): string
{
    $year = $year ?? (int) now()->format('Y');
    $prefix = "FST-{$year}-";

    $latestCode = static::query()
        ->where('ticket_code', 'like', "{$prefix}%")
        ->orderByDesc('ticket_code')
        ->value('ticket_code');

    $nextNumber = 1;
    if ($latestCode !== null && preg_match('/-(\d+)$/', $latestCode, $matches)) {
        $nextNumber = ((int) $matches[1]) + 1;
    }

    return sprintf('%s%04d', $prefix, $nextNumber);
}
```

### 4.1.2 Validasi Ketat Form Pengaduan & Bukti Foto (`StoreReportRequest`)

Validasi input dipisahkan ke dalam `StoreReportRequest` yang memastikan kategori dan lokasi berstatus aktif, serta membatasi unggahan bukti foto hanya untuk ekstensi `JPG`, `JPEG`, atau `PNG` dengan ukuran maksimal `2048 KB` (`2MB`):

```php
// File: app/Http/Requests/StoreReportRequest.php
public function rules(): array
{
    return [
        'category_id' => [
            'required',
            'integer',
            Rule::exists('categories', 'id')->where('is_active', true),
        ],
        'location_id' => [
            'required',
            'integer',
            Rule::exists('locations', 'id')->where('is_active', true),
        ],
        'priority' => ['required', Rule::enum(ReportPriority::class)],
        'title' => ['required', 'string', 'max:160'],
        'description' => ['required', 'string', 'max:5000'],
        'photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
    ];
}
```

Saat berkas lolos validasi, `ReportController@store` menyimpannya menggunakan nama hash acak ke disk publik `storage/app/public/reports`:

```php
$photoPath = Storage::disk('public')->putFile('reports', $request->file('photo'));
```

Pada sisi antarmuka (`resources/views/reports/_form.blade.php`), Alpine.js menangani pemilihan lokasi bertingkat (**Gedung -> Lantai -> Ruangan**) sekaligus menampilkan pratinjau foto secara langsung (*live image preview*) sebelum formulir dikirim.

`[SCREENSHOT: Formulir Buat Laporan Kerusakan dengan dropdown lokasi bertingkat Gedung-Lantai-Ruangan dan pratinjau foto kerusakan]`

## 4.2 Otorisasi `ReportPolicy`, Filter Multi-Kriteria & Pagination

### 4.2.1 Kebijakan Akses Granular (`ReportPolicy`)

`ReportPolicy` mengatur batas kewenangan tiap peran secara presisi:
- **Pelapor** hanya dapat melihat daftar dan detail laporannya sendiri (`$report->user_id === $user->id`), serta hanya boleh mengedit atau menghapus laporan selama statusnya masih `pending`.
- **Petugas** dapat melihat seluruh laporan, melakukan *self-claim* pada laporan `pending` yang belum memiliki petugas, serta memperbarui status pengerjaan.
- **Admin** memiliki wewenang penuh termasuk menugaskan petugas mana pun (`assign`) dan mengelola seluruh tiket.

```php
// File: app/Policies/ReportPolicy.php (potongan metode kunci)
public function view(User $user, Report $report): bool
{
    if ($user->hasRole(UserRole::Admin, UserRole::Petugas)) {
        return true;
    }

    return $report->user_id === $user->id;
}

public function update(User $user, Report $report): bool
{
    if ($user->isAdmin()) {
        return true;
    }

    if ($user->isPelapor()) {
        return $report->user_id === $user->id && $report->isPending();
    }

    return false;
}

public function claim(User $user, Report $report): bool
{
    return $user->isPetugas()
        && $report->isPending()
        && $report->assigned_to === null;
}
```

### 4.2.2 Query Scope Filter & Pagination (`scopeFilter`)

Pencarian berdasarkan kode tiket/judul, kategori, gedung, lokasi, status, prioritas, serta rentang tanggal (`date_from` hingga `date_to`) dirangkum dalam `scopeFilter` pada model `Report` dan dipasangkan dengan `.paginate(10)->withQueryString()` agar parameter filter tetap terjaga ketika pengguna berpindah halaman pagination:

```php
// File: app/Models/Report.php (potongan scopeFilter)
public function scopeFilter(Builder $query, array $filters): Builder
{
    $search = trim((string) ($filters['search'] ?? ''));
    if ($search !== '') {
        $query->where(function (Builder $q) use ($search) {
            $q->where('ticket_code', 'like', "%{$search}%")
                ->orWhere('title', 'like', "%{$search}%");
        });
    }

    if (! empty($filters['category_id'])) {
        $query->where('category_id', (int) $filters['category_id']);
    }

    if (! empty($filters['building'])) {
        $building = (string) $filters['building'];
        $query->whereHas('location', fn (Builder $q) => $q->where('building', $building));
    }

    if (! empty($filters['status']) && $filters['status'] !== 'all') {
        $query->where('status', (string) $filters['status']);
    }

    if (! empty($filters['date_from'])) {
        $query->whereDate('created_at', '>=', (string) $filters['date_from']);
    }

    if (! empty($filters['date_to'])) {
        $query->whereDate('created_at', '<=', (string) $filters['date_to']);
    }

    return $query;
}
```

`[SCREENSHOT: Halaman Daftar Laporan dengan bar pencarian, filter kategori/gedung/status/tanggal, badge status, dan pagination]`

## 4.3 Penugasan Petugas & Manajemen Transisi Status Laporan

Pada `ReportStatusController@update`, setiap perubahan status diverifikasi melalui `$report->status->canTransitionTo($nextStatus)`. Ketika status diubah menjadi `in_progress`, kolom `processed_at` dicatat otomatis; ketika `resolved` atau `rejected`, kolom `resolved_at` diisi, foto bukti perbaikan (`resolution_photo`) disimpan bila diunggah, entri log sistem dicatat ke `report_comments`, dan notifikasi dikirimkan kepada Pelapor:

```php
// File: app/Http/Controllers/ReportStatusController.php (potongan metode update)
$nextStatus = ReportStatus::from($request->string('status')->toString());

if (! $report->status->canTransitionTo($nextStatus)) {
    throw ValidationException::withMessages([
        'status' => __('reports.validation.invalid_transition'),
    ]);
}

if ($nextStatus === ReportStatus::InProgress && $report->processed_at === null) {
    $data['processed_at'] = now();
}

if (in_array($nextStatus, [ReportStatus::Resolved, ReportStatus::Rejected], true)) {
    $data['resolved_at'] = now();
}

if ($request->hasFile('resolution_photo')) {
    $data['resolution_photo_path'] = Storage::disk('public')->putFile('reports', $request->file('resolution_photo'));
}

$report->update($data);
```

Apabila petugas atau admin memilih status **Ditolak (`rejected`)**, `UpdateReportStatusRequest` mewajibkan pengisian alasan penolakan pada `status_note`.

`[SCREENSHOT: Halaman Detail Laporan dari sudut pandang Petugas/Admin saat memperbarui status dan mengunggah foto bukti perbaikan]`

---

# BAB V CODING DISKUSI, NOTIFIKASI, RATING, DASHBOARD STATISTIK & GOOGLE MAPS

## 5.1 Ruang Diskusi Komentar & Notifikasi Database Real-Time

### 5.1.1 Diskusi Dua Arah (`ReportCommentController`)

Pada bagian bawah halaman detail laporan, Pelapor pemilik tiket, Petugas, dan Admin dapat saling bertukar pesan klarifikasi. Setiap komentar baru secara cerdas menentukan daftar penerima notifikasi (`resolveRecipients`): jika Pelapor berkomentar, notifikasi dikirim ke Petugas penanggung jawab dan Admin; sebaliknya jika Petugas/Admin berkomentar, notifikasi dikirim ke Pelapor:

```php
// File: app/Http/Controllers/ReportCommentController.php (metode store)
public function store(StoreReportCommentRequest $request, Report $report): RedirectResponse
{
    $actor = $request->user();

    $comment = ReportComment::create([
        'report_id' => $report->id,
        'user_id' => $actor->id,
        'body' => $request->string('body')->toString(),
        'is_status_update' => false,
    ]);

    $recipients = $this->resolveRecipients($report, $actor);

    if ($recipients->isNotEmpty()) {
        Notification::send($recipients, new ReportCommentedNotification($report, $comment, $actor));
    }

    return redirect()
        ->route('reports.show', ['report' => $report, '#comments'])
        ->with('status', __('reports.messages.comment_added'));
}
```

### 5.1.2 Notifikasi In-App (`notifications`)

Tiga kelas notifikasi (`ReportCreatedNotification`, `ReportStatusUpdatedNotification`, dan `ReportCommentedNotification`) menggunakan kanal `database`. Payload disimpan secara terstruktur sehingga pesan notifikasi pada dropdown lonceng topbar otomatis diterjemahkan mengikuti bahasa aktif (`id`/`en`):

```php
// File: app/Notifications/ReportStatusUpdatedNotification.php
public function via(object $notifiable): array
{
    return ['database'];
}

public function toArray(object $notifiable): array
{
    return [
        'type' => 'status_updated',
        'report_id' => $this->report->id,
        'ticket_code' => $this->report->ticket_code,
        'title' => $this->report->title,
        'status' => $this->newStatus->value,
        'actor_name' => $this->actor->name,
    ];
}
```

`[SCREENSHOT: Dropdown lonceng notifikasi pada topbar dengan penghitung unread badge monospasi serta thread diskusi komentar pada detail laporan]`

## 5.2 Fitur Rating Penanganan Layanan (`1–5` Bintang)

Setelah laporan mencapai status **Selesai (`resolved`)**, Pelapor pemilik laporan memperoleh akses formulir penilaian kepuasan satu kali. Kebijakan ini ditegakkan oleh `ReportRatingPolicy` dan constraint `UNIQUE (report_id)` pada tabel `report_ratings`:

```php
// File: app/Policies/ReportRatingPolicy.php
public function create(User $user, Report $report): bool
{
    return $user->isPelapor()
        && $report->user_id === $user->id
        && $report->isResolved()
        && ! $report->rating()->exists();
}
```

Komponen `resources/views/reports/partials/rating-form.blade.php` menggunakan ikon bintang SVG Lucide interaktif dengan Alpine.js untuk memilih skor `1` hingga `5` beserta ulasan tertulis opsional.

`[SCREENSHOT: Formulir penilaian bintang SVG Lucide dan kartu ringkasan rating kepuasan pada laporan berstatus Selesai]`

## 5.3 Dashboard Statistik Bento Grid & Grafik Interaktif Chart.js

### 5.3.1 Layanan Agregasi Adaptif 3 Role (`DashboardStatsService`)

`DashboardStatsService` membangun seluruh indikator KPI, distribusi rating bintang, dataset grafik status dan kategori, daftar laporan terbaru, serta titik gedung terpadat (*building hotspots*) dengan cakupan yang otomatis menyesuaikan peran pengguna:
- **Admin (`global`):** Mengagregasi seluruh tiket dan ulasan kepuasan di tingkat fakultas.
- **Petugas (`operational`):** Memfokuskan metrik pada antrean `pending` yang belum bertuan serta tiket yang ditugaskan kepada petugas tersebut (`assigned_to = $user->id`).
- **Pelapor (`personal`):** Mengisolasi seluruh angka, grafik, dan daftar tiket hanya pada pengaduan milik pengguna terkait (`user_id = $user->id`).

```php
// File: app/Services/DashboardStatsService.php (potongan penentuan cakupan data)
private function scopedReportsQuery(User $user): Builder
{
    $query = Report::query();

    if ($user->isPelapor()) {
        return $query->where('user_id', $user->id);
    }

    if ($user->isPetugas()) {
        return $query->where(function (Builder $q) use ($user) {
            $q->where('assigned_to', $user->id)
                ->orWhere(function (Builder $unclaimed) {
                    $unclaimed->whereNull('assigned_to')
                        ->where('status', ReportStatus::Pending->value);
                });
        });
    }

    return $query;
}
```

### 5.3.2 Visualisasi Chart.js (`resources/js/charts.js`)

Dashboard menggunakan tata letak **Bento Grid asimetris** (baris pertama `8 + 4` kolom, baris kedua dibalik `5 + 7` kolom, baris ketiga `8 + 4` kolom). Dua elemen `<canvas>` dirender menggunakan **Chart.js** dengan palet warna institusional Deep Emerald `#047857`, Navy `#1E3A8A`, Amber `#D97706`, dan Slate `#94A3B8`/`#CBD5E1`, menggunakan font `Plus Jakarta Sans` dan angka sumbu `JetBrains Mono`:

```javascript
// File: resources/js/charts.js (potongan inisialisasi grafik status & kategori)
export function initDashboardCharts() {
    const statusCanvas = document.getElementById('reports-status-chart');
    const categoryCanvas = document.getElementById('reports-category-chart');

    if (statusCanvas) {
        renderStatusDoughnut(statusCanvas);
    }

    if (categoryCanvas) {
        renderCategoryBar(categoryCanvas);
    }
}
```

`[SCREENSHOT: Halaman Dashboard Bento Grid menampilkan strip KPI monospasi, Indeks Kepuasan Bintang, grafik Doughnut Status, grafik Horizontal Bar Kategori, dan daftar laporan terbaru]`

## 5.4 Integrasi Google Maps pada Detail Laporan & Peta Fasilitas Kampus

Aplikasi menerapkan arsitektur **Google Maps Dual-Mode** agar peta selalu tampil fungsional baik dengan API key produksi maupun saat dijalankan secara lokal tanpa konfigurasi tambahan:
1. **Mode Google Maps JavaScript API:** Aktif otomatis apabila `GOOGLE_MAPS_API_KEY` diisi pada `.env`, menampilkan peta multi-marker interaktif berwarna Deep Emerald (0 masalah aktif) dan Amber (memiliki laporan aktif) lengkap dengan *InfoWindow*.
2. **Mode Fallback Google Maps Embed Koordinat:** Aktif otomatis ketika `GOOGLE_MAPS_API_KEY` kosong atau gagal otorisasi (`window.gm_authFailure`), merender `<iframe>` resmi berbasis titik koordinat GPS `latitude,longitude`.

Pada model `Location`, kedua URL peta dibangkitkan secara presisi hingga tujuh angka desimal:

```php
// File: app/Models/Location.php
public function googleMapsUrl(): ?string
{
    if (! $this->hasCoordinates()) {
        return null;
    }

    return sprintf(
        'https://www.google.com/maps?q=%s,%s',
        number_format((float) $this->latitude, 7, '.', ''),
        number_format((float) $this->longitude, 7, '.', '')
    );
}

public function googleMapsEmbedUrl(int $zoom = 18): ?string
{
    if (! $this->hasCoordinates()) {
        return null;
    }

    return sprintf(
        'https://maps.google.com/maps?q=%s,%s&z=%d&output=embed',
        number_format((float) $this->latitude, 7, '.', ''),
        number_format((float) $this->longitude, 7, '.', ''),
        $zoom
    );
}
```

Halaman khusus **Peta Fasilitas Kampus** (`/maps`, dikelola oleh `FacilityMapController`) menampilkan direktori pencari gedung/ruangan di kolom kiri dan *viewport* peta interaktif di kolom kanan. Saat pengguna memilih salah satu ruangan, koordinat peta, jumlah laporan aktif, daftar tiket aktif (terisolasi sesuai hak akses role), serta pintasan **Laporkan Kerusakan** pada ruangan tersebut diperbarui secara instan.

`[SCREENSHOT: Halaman Peta Fasilitas Kampus menampilkan direktori gedung/ruangan, jumlah laporan aktif, dan tampilan peta Google Maps titik lokasi]`

---

# BAB VI PANDUAN INSTALASI ULANG & AKUN DEMO UJI COBA

## 6.1 Langkah Instalasi Ulang dari Kode Sumber

Untuk menjalankan proyek ini pada perangkat baru (Windows, macOS, maupun Linux), ikuti urutan perintah terminal berikut dari direktori akar proyek:

```bash
# 1. Pasang seluruh paket PHP melalui Composer
composer install

# 2. Salin konfigurasi environment dan bangkitkan APP_KEY
cp .env.example .env
php artisan key:generate

# 3. Buat berkas SQLite kosong (apabila memakai DB_CONNECTION=sqlite)
# Pada PowerShell Windows dapat menggunakan: New-Item -ItemType File database/database.sqlite -Force
touch database/database.sqlite

# 4. Jalankan migrasi tabel dari awal beserta seluruh data awal & akun demo
php artisan migrate:fresh --seed

# 5. Hubungkan direktori penyimpanan foto laporan ke public/storage
php artisan storage:link

# 6. Pasang paket Node.js dan kompilasi aset produksi Vite
npm install
npm run build

# 7. Nyalakan server web aplikasi
php artisan serve
```

Setelah server aktif, akses alamat `http://localhost:8000` menggunakan peramban web.

## 6.2 Daftar Akun Demo 3 Role (`UserSeeder`)

Perintah `php artisan migrate:fresh --seed` secara otomatis menyiapkan lima akun siap pakai dengan kata sandi seragam **`password`**:

| No | Peran (`Role`) | Nama Lengkap | Email Login | Password | Unit / Program Studi | Bahasa Awal |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | **Admin** | Dr. Hendra Wijaya, M.Kom. | `admin.fst@uinjkt.ac.id` | `password` | Subbagian Umum & Sarpras FST | `id` |
| 2 | **Petugas** | Rizky Pratama, A.Md.T. | `teknisi.sarpras@uinjkt.ac.id` | `password` | Teknisi Gedung FST | `id` |
| 3 | **Petugas** | Siti Nurhaliza, S.T. | `pranata.plt@uinjkt.ac.id` | `password` | Pranata Laboratorium PLT FST | `id` |
| 4 | **Pelapor** | Nadia Putri Maharani | `mahasiswa.ti@mhs.uinjkt.ac.id` | `password` | Mahasiswa Teknik Informatika (`11220910000045`) | `id` |
| 5 | **Pelapor** | Ir. Bagus Santoso, M.Sc. | `dosen.ti@uinjkt.ac.id` | `password` | Dosen Teknik Informatika (`198804122015031002`) | `en` |

## 6.3 Skenario Uji Coba Fungsional End-to-End

Gunakan langkah berikut untuk mendemonstrasikan seluruh fitur utama dan fitur bonus aplikasi:

1. **Uji Alur Pelapor (`mahasiswa.ti@mhs.uinjkt.ac.id`):**
   - Masuk ke aplikasi, amati **Dashboard Bento Grid** yang hanya merangkum laporan pribadi milik Nadia beserta grafik Chart.js.
   - Buka menu **Peta Fasilitas Kampus**, pilih salah satu ruang kuliah/laboratorium (misalnya `FST-U-201` Ruang Teater FST atau `PLT-201` Lab Komputasi & Pemrograman TI), lalu klik **Laporkan Kerusakan** sehingga Gedung, Lantai, dan Ruangan terisi otomatis.
   - Unggah foto bukti kerusakan (`JPG`/`PNG` maks `2MB`), kirim laporan, dan catat kode tiket `FST-2026-XXXX`.
   - Buka tiket selesai `FST-2026-0006` pada menu **Riwayat Pengaduan**, lalu berikan penilaian **Rating Penanganan `1–5` bintang** beserta ulasan singkat.
2. **Uji Alur Petugas (`teknisi.sarpras@uinjkt.ac.id`):**
   - Masuk sebagai Petugas, klik ikon **Lonceng Notifikasi** di topbar untuk melihat pemberitahuan laporan baru.
   - Buka laporan berstatus `Menunggu` yang belum memiliki petugas, klik **Ambil Tugas** (*self-claim*), ubah status menjadi **Diproses**, dan kirim komentar balasan kepada Pelapor.
   - Ubah status dari **Diproses** menjadi **Selesai** sambil mengunggah foto bukti perbaikan.
3. **Uji Alur Admin (`admin.fst@uinjkt.ac.id`):**
   - Amati **Dashboard Statistik Global** yang menampilkan rasio penyelesaian kampus dan indeks rata-rata kepuasan layanan.
   - Buka menu **Master Kategori**, **Master Lokasi**, dan **Manajemen Pengguna** untuk menguji operasi CRUD serta proteksi integritas relasi saat mencoba menghapus kategori yang sudah memiliki laporan.
   - Gunakan **Language Switcher (`ID` / `EN`)** di pojok kanan atas untuk memverifikasi perubahan bahasa antarmuka dan nama kategori secara menyeluruh.

`[SCREENSHOT: Tampilan hasil eksekusi php artisan test di terminal dengan seluruh pengujian berstatus PASS]`

## 6.4 Eksekusi Pengujian Otomatis (`PHPUnit`)

Seluruh alur bisnis, batas otorisasi role, validasi ukuran/format foto, transisi status, notifikasi database, rating satu kali, dashboard statistik, hingga peta fasilitas telah dilengkapi pengujian otomatis pada direktori `tests/Feature` dan `tests/Unit`. Jalankan seluruh rangkaian pengujian dengan perintah:

```bash
php artisan test
```

Pastikan seluruh test suite lulus (`PASS`) tanpa kegagalan sebelum melakukan finalisasi *commit* ke repositori Git.
