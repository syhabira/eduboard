You are an AI coding assistant. Help me build a small school administration web app in Laravel.

## Tech stack & assumptions

- Use Laravel 10+ (standard MVC structure).
- PHP 8+.
- MySQL/MariaDB as the database.
- Use Laravel Breeze for authentication (email + password login, register, logout) and Blade templates with Tailwind or Bootstrap for styling.
- Use Eloquent models, migrations, resource controllers, and Blade views.
- Focus on correct database relationships, validation, and clean, simple UI, not on fancy design.

---

## High-level goal

Build a **Student Management System** for a vocational high school.  
The system is used **only by admins** (no student login) to:

- Manage master data: Academic Years, Majors, Classes, and Admin Users.
- Manage student data: biodata + academic info.
- Track each student’s **class history** via a `kelas_detail` (class_detail) table, using **add new history rows**, not overwriting the old one.
- Provide search, filter, pagination, and a simple dashboard with stats.

---

## Database design

Create migrations and Eloquent models for these tables:

### 1) `tahun_ajars` (academic years)

Columns:
- `id` (bigint, PK, auto increment)
- `kode_tahun_ajar` (string, unique), e.g. "2024/2025"
- `nama_tahun_ajar` (string), e.g. "Tahun Ajaran 2024/2025"
- `created_at`, `updated_at`

Model: `TahunAjar`

Relationships:
- One `TahunAjar` has many `Kelas`.
- One `TahunAjar` has many `Siswa`.
- One `TahunAjar` has many `KelasDetail`.

---

### 2) `jurusans` (majors)

Columns:
- `id` (bigint, PK)
- `kode_jurusan` (string, unique), e.g. "RPL", "TKJ"
- `nama_jurusan` (string), e.g. "Rekayasa Perangkat Lunak"
- `created_at`, `updated_at`

Model: `Jurusan`

Relationships:
- One `Jurusan` has many `Kelas`.
- One `Jurusan` has many `Siswas` (through the `jurusan_id` on `siswas`).

---

### 3) `kelas` (classes)

Columns:
- `id` (bigint, PK)
- `nama_kelas` (string), e.g. "X RPL 1"
- `level_kelas` (enum/string): only "X", "XI", or "XII"
- `tahun_ajar_id` (FK → `tahun_ajars.id`)
- `jurusan_id` (FK → `jurusans.id`)
- `created_at`, `updated_at`

Model: `Kelas`

Relationships:
- `Kelas` belongs to `TahunAjar`.
- `Kelas` belongs to `Jurusan`.
- `Kelas` has many `KelasDetail`.

---

### 4) `siswas` (students)

This table stores core student data.

Columns (you may add more reasonable fields if needed):
- `id` (bigint, PK)
- `nisn` (string, unique) → national student number
- `nama` (string)
- `jenis_kelamin` (enum/string): "L" or "P"
- `tanggal_lahir` (date, nullable)
- `alamat` (text, nullable)
- `jurusan_id` (FK → `jurusans.id`)
- `tahun_ajar_id` (FK → `tahun_ajars.id`) – academic year of entry, or current academic year
- `foto_path` (string, nullable) – optional photo upload
- `created_at`, `updated_at`

Model: `Siswa`

Relationships:
- `Siswa` belongs to `Jurusan`.
- `Siswa` belongs to `TahunAjar`.
- `Siswa` has many `KelasDetail`.

Validation:
- `nisn` must be required and unique in `siswas`.
- All core fields required except those explicitly nullable.

---

### 5) `kelas_details` (class history)

This table stores the **history of class placement** for each student.

Columns:
- `id` (bigint, PK)
- `siswa_id` (FK → `siswas.id`)
- `kelas_id` (FK → `kelas.id`)
- `tahun_ajar_id` (FK → `tahun_ajars.id`)
- `status` (enum/string): "aktif" or "nonaktif"
- `created_at`, `updated_at`

Concept:
- There can be multiple rows per student.
- Exactly **one** row per student should be "aktif" for the current academic year.
- Old rows must be kept, but their status is set to "nonaktif" when the student moves to a new class.

Model: `KelasDetail`

Relationships:
- `KelasDetail` belongs to `Siswa`.
- `KelasDetail` belongs to `Kelas`.
- `KelasDetail` belongs to `TahunAjar`.

Logic requirement:
- When a student moves up or moves to another class:
  - Do **not** update the old `kelas_detail` row.
  - Instead, set old row `status = 'nonaktif'` and **insert a new `kelas_detail` row** with `status = 'aktif'`.

---

### 6) `users` (admin users)

Use the default `users` table from Laravel Breeze, then extend it with:

Columns:
- `id`
- `name`
- `email` (unique)
- `password` (hashed)
- `role` (string/enum) – at minimum: "admin"
- timestamps

Model: `User`

Requirements:
- Email must be unique.
- Password must be encrypted (bcrypt via Laravel).
- At least one Admin user exists.
- Admin can manage other users (CRUD).

---

## Required modules & features

Implement **CRUD** (Create, Read, Update, Delete) using resource controllers, routes, and Blade views for:

1. Tahun Ajar
2. Jurusan
3. Kelas
4. Siswa
5. User (Admin Management)

Use Eloquent mass-assignment via `$fillable` for each model.

### 1) CRUD Tahun Ajar

- List all academic years in a table.
- Form to create a new Tahun Ajar.
- Edit & delete existing entries.
- Server-side validation: both `kode_tahun_ajar` and `nama_tahun_ajar` are required and `kode_tahun_ajar` must be unique.

### 2) CRUD Jurusan

- List all majors with a table (kode + nama).
- Create / edit / delete jurusan.
- Validation: `kode_jurusan` unique, both fields required.

### 3) CRUD Kelas

- List all classes with:
  - `nama_kelas`, `level_kelas`, related academic year, and major.
- Form to create a new class:
  - Select `level_kelas` (X / XI / XII).
  - Dropdown for `tahun_ajar_id`.
  - Dropdown for `jurusan_id`.
- Edit / delete kelas.

### 4) CRUD Siswa

- List students, including:
  - NISN, name, gender, jurusan, academic year, and (optional) current class.
- Form to create/edit a student:
  - NISN (required, unique).
  - Name, gender, date of birth, address (basic biodata).
  - Select `jurusan_id` from dropdown.
  - Select `tahun_ajar_id` from dropdown.
  - Optional: upload a photo (store path in `foto_path`).
- On create and update, apply proper validation rules.

You do **not** have to fully implement the photo upload if it is too much; at minimum, prepare the field and basic handling.

### 5) Class history (KelasDetail) behavior

Implement logic (controller + views) to:

- Show a "Class History" section on the student detail page, listing all `kelas_details` for that student (class, academic year, status).
- Provide an action to "Move Student to New Class / Promote":
  - Form: choose new `kelas` and `tahun_ajar_id`.
  - When submitted:
    - Find the current active `kelas_detail` row for that student (`status = 'aktif'`) and set it to `status = 'nonaktif'`.
    - Create a new `kelas_detail` row with the new `kelas_id`, correct `tahun_ajar_id`, and `status = 'aktif'`.

---

## Search, filter, and pagination

Focus on the **students list** (`Siswa`):

- Implement pagination (e.g. 10 or 15 students per page) using Eloquent `paginate()`.
- Add a search input to filter by:
  - `nama` (name, partial match)
  - or `nisn` (partial match).
- Add dropdown filters:
  - Filter by `jurusan_id`.
  - Filter by `kelas_id` (this can be based on the active `kelas_detail` for each student, if you expose that in the UI).

The controller should build a query with optional filters based on request parameters, then paginate the results.

---

## Dashboard

Create a simple `/dashboard` page (protected by auth middleware) with summary cards:

- Total students (`Siswa::count()`).
- Total majors (`Jurusan::count()`).
- Total classes (`Kelas::count()`).
- Total users (`User::count()`).

---

## Authentication & Authorization

- Use Laravel Breeze for:
  - Register, login, logout.
  - Email + password.
- Protect all admin pages with `auth` middleware.
- Add a `role` field on `users`:
  - At minimum: "admin".
- For now, you can assume:
  - Only "admin" users access the backend.
  - You may implement a simple middleware or gate if needed, but a basic `auth` middleware is required.

---

## Blade templates & UX

- Use a basic layout file (`layouts/app.blade.php`) with:
  - A navbar or sidebar containing links to:
    - Dashboard
    - Tahun Ajar
    - Jurusan
    - Kelas
    - Siswa
    - User Management
- All Blade views should:
  - Use responsive tables for listings.
  - Show validation errors under each invalid input field.
  - Show success/error flash messages on create/update/delete.
  - Have clear buttons ("Simpan", "Update", "Hapus", etc.).

---

## What I want from you

1. Generate the full Laravel code needed:
   - Migrations for all tables.
   - Eloquent models with `$fillable` and relationships.
   - Resource controllers for TahunAjar, Jurusan, Kelas, Siswa, and User.
   - Routes (web.php) for these resources (grouped under `auth` middleware).
   - Blade views for:
     - Index + create + edit for each module.
     - Dashboard page.
     - Student detail page with class history.

2. Make sure:
   - Validation rules follow the constraints above (unique fields, required fields).
   - Relationships are correctly defined and used (eager load where appropriate).
   - Pagination, search, and filters work for the students list.
   - KelasDetail logic correctly handles class history: new row for any promotion/move, and old row set to non-active instead of overwritten.

You can assume that Laravel Breeze auth scaffolding is already installed and working before implementing these features.
