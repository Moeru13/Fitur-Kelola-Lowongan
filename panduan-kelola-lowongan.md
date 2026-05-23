# Panduan Implementasi Fitur Kelola Lowongan (Job Management)

Panduan ini berisi langkah-langkah implementasi fitur **Kelola Lowongan** (Job Management) di aplikasi **Bursa Tenaga Kerja**. Desain antarmuka (UI) disesuaikan agar sama persis dengan desain premium pada gambar referensi kedua, menggunakan utility classes dari **Tailwind CSS**.

---

## 1. Database & Migrasi

Buat migrasi baru untuk tabel `jobs` yang menampung daftar lowongan pekerjaan.

Jalankan perintah ini di terminal:
```bash
php artisan make:migration create_jobs_table
```

Kemudian, buka file migrasi baru tersebut di `database/migrations/xxxx_xx_xx_xxxxxx_create_jobs_table.php` dan ganti isinya dengan kode berikut:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('team'); // e.g., 'Design', 'Engineering', 'Data Science'
            $table->string('location'); // e.g., 'Bekasi', 'Jakarta', 'Bandung'
            $table->string('type'); // e.g., 'Full-time', 'Contract', 'On-site'
            $table->enum('status', ['ACTIVE', 'DRAFT', 'CLOSED'])->default('DRAFT');
            $table->integer('applicants_count')->default(0);
            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->date('posted_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
```

Jalankan migrasi untuk memperbarui database:
```bash
php artisan migrate
```

---

## 2. Model & Relasi Eloquent

### A. Model `Job` (`app/Models/Job.php`)
Buat file model `Job.php` menggunakan perintah:
```bash
php artisan make:model Job
```

Buka `app/Models/Job.php` dan definisikan properti `$fillable` serta relasi balik ke `Company`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Job extends Model
{
    protected $fillable = [
        'company_id',
        'title',
        'team',
        'location',
        'type',
        'status',
        'applicants_count',
        'description',
        'requirements',
        'posted_at'
    ];

    protected $casts = [
        'posted_at' => 'date',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
```

### B. Hubungkan di Model `Company` (`app/Models/Company.php`)
Buka `app/Models/Company.php` dan tambahkan relasi `hasMany` untuk menghubungkan perusahaan dengan lowongan:

```php
// Tambahkan di dalam kelas Company:

public function jobs(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Job::class);
}
```

---

## 3. Seed Data Awal (Dummy Data)

Gunakan seeder untuk memasukkan data lowongan pekerjaan agar UI memiliki data yang persis seperti di gambar referensi (yaitu: *Senior Product Designer*, *Analytics Lead*, *Frontend Engineer*, dan *Marketing Strategist*).

Buka file `database/seeders/CompanySeeder.php` dan tambahkan proses pembuatan data lowongan di akhir method `run()`:

```php
// Tambahkan di bagian paling bawah method run() di database/seeders/CompanySeeder.php

$company->jobs()->createMany([
    [
        'title' => 'Senior Product Designer',
        'team' => 'Design',
        'location' => 'Bekasi',
        'type' => 'Full-time',
        'status' => 'ACTIVE',
        'applicants_count' => 126,
        'description' => 'Mendesain antarmuka produk yang intuitif dan berpusat pada pengguna.',
        'posted_at' => '2025-10-24',
    ],
    [
        'title' => 'Analytics Lead',
        'team' => 'Data Science',
        'location' => 'Jakarta',
        'type' => 'On-site',
        'status' => 'DRAFT',
        'applicants_count' => 0,
        'description' => 'Memimpin tim analis untuk menyajikan wawasan data bisnis yang berharga.',
        'posted_at' => '2025-11-02',
    ],
    [
        'title' => 'Frontend Engineer (Mid-Level)',
        'team' => 'Engineering',
        'location' => 'Jakarta',
        'type' => 'Contract',
        'status' => 'CLOSED',
        'applicants_count' => 82,
        'description' => 'Membangun antarmuka web modern dengan performa tinggi.',
        'posted_at' => '2026-01-12',
    ],
    [
        'title' => 'Marketing Strategist',
        'team' => 'Marketing',
        'location' => 'Bandung',
        'type' => 'Full-time',
        'status' => 'ACTIVE',
        'applicants_count' => 45,
        'description' => 'Merencanakan kampanye pemasaran kreatif untuk menjangkau audiens lebih luas.',
        'posted_at' => '2026-03-29',
    ]
]);
```

Jalankan perintah seed ulang database untuk memperbarui isi data:
```bash
php artisan migrate:fresh --seed
```

---

## 4. Controller & Logika Bisnis

Buat controller khusus untuk manajemen lowongan pekerjaan:
```bash
php artisan make:controller JobController
```

Buka `app/Http/Controllers/JobController.php` dan ganti isinya dengan logika untuk menampilkan daftar lowongan, menghitung statistik, serta menangani aksi (Publish, Close, Reopen, Delete):

```php
<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Company;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Tampilkan halaman utama Kelola Lowongan
     */
    public function index(Request $request)
    {
        // Ambil data perusahaan pertama sebagai simulasi login recruiter
        $company = Company::firstOrFail();

        // Hitung statistik untuk bagian header
        $activeListings = $company->jobs()->where('status', 'ACTIVE')->count();
        $totalApplicants = $company->jobs()->sum('applicants_count');
        
        // Simulasi perhitungan tingkat keberhasilan perekrutan
        $hiringSuccessRate = 94; // Statis 94% sesuai mockup

        // Ambil data lowongan dengan pagination (misal 4 data per halaman)
        $jobs = $company->jobs()
            ->orderBy('posted_at', 'desc')
            ->paginate(4);

        return view('company.jobs', compact(
            'company', 
            'jobs', 
            'activeListings', 
            'totalApplicants', 
            'hiringSuccessRate'
        ));
    }

    /**
     * Terbitkan lowongan berstatus DRAFT menjadi ACTIVE
     */
    public function publish($id)
    {
        $job = Job::findOrFail($id);
        $job->update([
            'status' => 'ACTIVE',
            'posted_at' => now()
        ]);

        return redirect()->back()->with('success', 'Lowongan pekerjaan berhasil diterbitkan.');
    }

    /**
     * Tutup lowongan berstatus ACTIVE menjadi CLOSED
     */
    public function close($id)
    {
        $job = Job::findOrFail($id);
        $job->update(['status' => 'CLOSED']);

        return redirect()->back()->with('success', 'Lowongan pekerjaan telah ditutup.');
    }

    /**
     * Buka kembali lowongan berstatus CLOSED menjadi ACTIVE
     */
    public function reopen($id)
    {
        $job = Job::findOrFail($id);
        $job->update([
            'status' => 'ACTIVE',
            'posted_at' => now()
        ]);

        return redirect()->back()->with('success', 'Lowongan pekerjaan berhasil dibuka kembali.');
    }

    /**
     * Hapus lowongan pekerjaan
     */
    public function destroy($id)
    {
        $job = Job::findOrFail($id);
        $job->delete();

        return redirect()->back()->with('success', 'Lowongan pekerjaan berhasil dihapus.');
    }
}
```

---

## 5. Routing Aplikasi

Buka file `routes/web.php` dan daftarkan routing untuk Kelola Lowongan berikut:

```php
// Tambahkan di routes/web.php

use App\Http\Controllers\JobController;

// Rute Kelola Lowongan
Route::get('/company/jobs', [JobController::class, 'index'])->name('company.jobs.index');
Route::post('/company/jobs/{id}/publish', [JobController::class, 'publish'])->name('company.jobs.publish');
Route::post('/company/jobs/{id}/close', [JobController::class, 'close'])->name('company.jobs.close');
Route::post('/company/jobs/{id}/reopen', [JobController::class, 'reopen'])->name('company.jobs.reopen');
Route::delete('/company/jobs/{id}', [JobController::class, 'destroy'])->name('company.jobs.destroy');
```

---

## 6. Integrasi Navigasi Sidebar

Perbarui file layout utama `resources/views/layouts/app.blade.php` agar navigasi menu **Kelola Lowongan** mengarah ke route yang baru dan memiliki gaya visual aktif (active state) yang konsisten.

Buka `resources/views/layouts/app.blade.php` pada baris menu **Kelola Lowongan** (sekitar baris 68-79) dan ubah kodenya menjadi:

```html
<!-- Kelola Lowongan (Aktif & Dinamis) -->
<a href="{{ route('company.jobs.index') }}" class="group flex items-center justify-between px-4 py-3.5 rounded-xl text-sm font-bold transition-all duration-200 {{ request()->routeIs('company.jobs*') ? 'text-[#143E72] bg-white shadow-sm border-r-4 border-[#143E72]' : 'text-slate-500 hover:text-slate-800 hover:bg-white/50' }}">
    <div class="flex items-center gap-3">
        <svg class="w-5 h-5 {{ request()->routeIs('company.jobs*') ? 'text-[#143E72]' : 'text-slate-400 group-hover:text-slate-600' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <polyline points="14 2 14 8 20 8" />
            <line x1="16" y1="13" x2="8" y2="13" />
            <line x1="16" y1="17" x2="8" y2="17" />
            <polyline points="10 9 9 9 8 9" />
        </svg>
        <span>Kelola Lowongan</span>
    </div>
</a>
```

---

## 7. Desain View Blade (`resources/views/company/jobs.blade.php`)

Buat file baru di `resources/views/company/jobs.blade.php` dan isi dengan struktur UI premium Tailwind CSS yang mengikuti mockup gambar referensi kedua.

```html
@extends('layouts.app')

@section('title', 'Kelola Lowongan Pekerjaan - ' . $company->name)

@section('content')
<div class="space-y-8">

    <!-- 1. HEADER & ACTION BUTTONS -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-[#113255] tracking-tight">Job Management</h2>
            <p class="text-sm font-medium text-slate-500 mt-1">Oversee your active recruitment gallery and discover top-tier talent for your open roles.</p>
        </div>
        <div class="flex items-center gap-3 w-full md:w-auto">
            <button class="flex-1 md:flex-none flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-slate-700 font-bold text-sm py-2.5 px-4 rounded-xl border border-slate-200 transition shadow-sm">
                <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                </svg>
                Filter View
            </button>
            <button class="flex-1 md:flex-none flex items-center justify-center gap-2 bg-[#143E72] hover:bg-[#0c2c54] text-white font-bold text-sm py-2.5 px-5 rounded-xl transition shadow-md shadow-blue-900/10">
                <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Post New Job
            </button>
        </div>
    </div>

    <!-- 2. STATS CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- CARD 1: ACTIVE LISTINGS -->
        <div class="bg-white border border-[#EBE8DF] rounded-2xl p-6 shadow-sm hover:shadow-md transition flex items-start gap-4">
            <div class="w-12 h-12 bg-blue-50 text-[#143E72] rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Active Listings</p>
                <h3 class="text-3xl font-extrabold text-[#113255] mt-1">{{ $activeListings }}</h3>
                <span class="text-xs font-semibold text-blue-600 block mt-2">+2 compared to last month</span>
            </div>
        </div>

        <!-- CARD 2: TOTAL APPLICANTS -->
        <div class="bg-white border border-[#EBE8DF] rounded-2xl p-6 shadow-sm hover:shadow-md transition flex items-start gap-4">
            <div class="w-12 h-12 bg-blue-50 text-[#143E72] rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.109A11.386 11.386 0 0110.089 18H9.769a11.375 11.375 0 01-5.016-1.224v-.071a4.125 4.125 0 017.533-2.493M15 9.054a9 9 0 00-1.915-3.078 9.043 9.043 0 00-2.824-2.146M15 9.054a9.043 9.043 0 00-2.824-2.146M15 9.054v.109c0 .76-.14 1.485-.396 2.152M12.75 5.83a9.043 9.043 0 00-2.824-2.146m0 0A7.5 7.5 0 105.159 13.07m4.766-9.386A9.014 9.014 0 0010.5 4.5a9.014 9.014 0 00-2.824-2.146" />
                </svg>
            </div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Applicants</p>
                <h3 class="text-3xl font-extrabold text-[#113255] mt-1">{{ $totalApplicants }}</h3>
                <span class="text-xs font-semibold text-slate-500 block mt-2">Awaiting review: 54</span>
            </div>
        </div>

        <!-- CARD 3: HIRING SUCCESS -->
        <div class="bg-white border border-[#EBE8DF] rounded-2xl p-6 shadow-sm hover:shadow-md transition flex items-start gap-4">
            <div class="w-12 h-12 bg-blue-50 text-[#143E72] rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Hiring Success</p>
                <h3 class="text-3xl font-extrabold text-[#113255] mt-1">{{ $hiringSuccessRate }}%</h3>
                
                <!-- Progress Bar -->
                <div class="w-full h-2 bg-slate-100 rounded-full mt-3 overflow-hidden">
                    <div class="h-full bg-[#143E72] rounded-full" style="width: {{ $hiringSuccessRate }}%"></div>
                </div>
            </div>
        </div>

    </div>

    <!-- 3. JOBS LISTING SECTION -->
    <div class="space-y-4">
        
        <!-- HEADER KOLOM (OPSIONAL / UNTUK PEMBATAS VISUAL) -->
        <div class="hidden lg:grid lg:grid-cols-12 gap-4 px-6 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
            <div class="col-span-5">Job Details & Creative Role</div>
            <div class="col-span-2 text-center">Status</div>
            <div class="col-span-2 text-center">Applicants</div>
            <div class="col-span-1.5 text-center">Date Posted</div>
            <div class="col-span-1.5 text-right">Actions</div>
        </div>

        <!-- CONTAINER BARIS LOWONGAN -->
        <div class="space-y-4">
            @forelse($jobs as $job)
            <div class="bg-white border border-[#EBE8DF] rounded-2xl p-6 shadow-sm hover:shadow-md transition flex flex-col lg:grid lg:grid-cols-12 items-center gap-6">
                
                <!-- KOLOM 1: JOB DETAILS & CREATIVE ROLE -->
                <div class="col-span-5 flex items-center gap-4 w-full">
                    <!-- Rounded Icon Box -->
                    <div class="w-12 h-12 bg-[#113255]/5 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <!-- Custom Icon depending on category -->
                        @if($job->team == 'Design')
                            <svg class="w-6 h-6 text-[#143E72]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122l9.37-9.37a2.121 2.121 0 113 3l-9.37 9.37a2.121 2.121 0 01-1.06.586l-3.511.877a.375.375 0 01-.453-.453l.877-3.511a2.121 2.121 0 01.586-1.06z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5.25h.008v.008H9V5.25z" />
                            </svg>
                        @elseif($job->team == 'Engineering')
                            <svg class="w-6 h-6 text-[#143E72]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" />
                            </svg>
                        @elseif($job->team == 'Data Science')
                            <svg class="w-6 h-6 text-[#143E72]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                            </svg>
                        @else
                            <svg class="w-6 h-6 text-[#143E72]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 .596-.263 1.155-.724 1.536l-3.5 2.899a1.25 1.25 0 01-1.552 0l-3.5-2.899a2.008 2.008 0 01-.724-1.536v-4.25M21 12H3m18 0a9 9 0 11-18 0M21 12c0 2.21-4.03 4-9 4s-9-1.79-9-4" />
                            </svg>
                        @endif
                    </div>
                    <div>
                        <h4 class="text-base font-extrabold text-[#113255] hover:text-[#143E72] transition cursor-pointer">{{ $job->title }}</h4>
                        <p class="text-xs font-semibold text-slate-400 mt-1">{{ $job->team }} • {{ $job->location }} • {{ $job->type }}</p>
                    </div>
                </div>

                <!-- KOLOM 2: STATUS BADGE -->
                <div class="col-span-2 flex items-center justify-center w-full">
                    @if($job->status == 'ACTIVE')
                        <span class="inline-flex items-center bg-teal-50 text-teal-700 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider border border-teal-100">
                            Active
                        </span>
                    @elseif($job->status == 'DRAFT')
                        <span class="inline-flex items-center bg-amber-50 text-amber-700 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider border border-amber-100">
                            Draft
                        </span>
                    @else
                        <span class="inline-flex items-center bg-rose-50 text-rose-700 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider border border-rose-100">
                            Closed
                        </span>
                    @endif
                </div>

                <!-- KOLOM 3: APPLICANTS AVATARS & COUNT -->
                <div class="col-span-2 flex flex-col items-center justify-center gap-1 w-full text-center">
                    @if($job->applicants_count > 0)
                        <div class="flex items-center gap-3">
                            <!-- Avatar Overlaps -->
                            <div class="flex items-center -space-x-2">
                                <div class="w-6 h-6 rounded-full bg-sky-200 border-2 border-white flex items-center justify-center text-[9px] font-bold text-sky-800">CE</div>
                                <div class="w-6 h-6 rounded-full bg-amber-200 border-2 border-white flex items-center justify-center text-[9px] font-bold text-amber-800">CA</div>
                                @if($job->applicants_count > 2)
                                    <div class="w-6 h-6 rounded-full bg-slate-900 border-2 border-white flex items-center justify-center text-[8px] font-bold text-white">+{{ $job->applicants_count - 2 }}</div>
                                @endif
                            </div>
                            <span class="text-xs font-bold text-slate-700">{{ $job->applicants_count }} Total</span>
                        </div>
                    @else
                        <span class="text-xs font-semibold text-slate-400">No applicants yet</span>
                    @endif
                </div>

                <!-- KOLOM 4: DATE POSTED -->
                <div class="col-span-1.5 flex items-center justify-center w-full text-center">
                    <span class="text-xs font-bold text-slate-500">{{ $job->posted_at->format('M d, Y') }}</span>
                </div>

                <!-- KOLOM 5: ACTIONS (DIFERENSIASI AKSI BERDASARKAN STATUS) -->
                <div class="col-span-1.5 flex items-center justify-end gap-2 w-full">
                    
                    @if($job->status == 'ACTIVE')
                        <!-- Edit -->
                        <button class="p-2 text-slate-400 hover:text-[#143E72] hover:bg-slate-50 border border-slate-200 rounded-xl transition" title="Edit Job">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                            </svg>
                        </button>
                        <!-- View -->
                        <button class="p-2 text-slate-400 hover:text-[#143E72] hover:bg-slate-50 border border-slate-200 rounded-xl transition" title="View Applicants">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                        <!-- Close Listing -->
                        <form action="{{ route('company.jobs.close', $job->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-slate-200 rounded-xl transition" title="Close Listing">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                </svg>
                            </button>
                        </form>
                    
                    @elseif($job->status == 'DRAFT')
                        <!-- Edit -->
                        <button class="p-2 text-slate-400 hover:text-[#143E72] hover:bg-slate-50 border border-slate-200 rounded-xl transition" title="Edit Job">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                            </svg>
                        </button>
                        <!-- Publish -->
                        <form action="{{ route('company.jobs.publish', $job->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-[#143E72] hover:bg-[#0c2c54] text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-sm">
                                Publish
                            </button>
                        </form>
                    
                    @else
                        <!-- Reopen -->
                        <form action="{{ route('company.jobs.reopen', $job->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-white hover:bg-slate-50 text-[#143E72] hover:border-[#143E72] border border-[#143E72]/20 text-xs font-bold px-3 py-2 rounded-xl transition shadow-sm">
                                Reopen Listing
                            </button>
                        </form>
                        <!-- Delete -->
                        <form action="{{ route('company.jobs.destroy', $job->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-slate-200 rounded-xl transition" title="Delete Job" onclick="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.24 9m4.788 0L9.24 9m4.788 0l1.5 9m4.788-9L15.24 9m-8.48 0L3.76 9m0 0a2 2 0 01-2-2v-1a2 2 0 012-2h12.5a2 2 0 012 2v1a2 2 0 01-2 2m-8.48 0L9.24 9M9.24 9a2.008 2.008 0 011.014 1.868L9.24 9zm3.5-3.5v.75m0-.75v.75m-3.5 0a2.008 2.008 0 001.014-1.868L9.24 9" />
                                </svg>
                            </button>
                        </form>
                    @endif

                </div>

            </div>
            @empty
            <div class="bg-white border border-[#EBE8DF] rounded-2xl p-12 text-center shadow-sm">
                <p class="text-slate-400 font-medium">Belum ada lowongan pekerjaan yang terdaftar.</p>
            </div>
            @endforelse
        </div>

        <!-- 4. PAGINATION FOOTER -->
        @if($jobs->hasPages())
        <div class="flex items-center justify-between pt-4">
            <span class="text-xs font-semibold text-slate-400">
                Showing {{ $jobs->firstItem() }} to {{ $jobs->lastItem() }} of {{ $jobs->total() }} listings
            </span>
            
            <!-- Pagination Controls -->
            <div class="flex items-center gap-1.5">
                {{-- Previous Page --}}
                @if($jobs->onFirstPage())
                    <span class="p-2 text-slate-300 cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </span>
                @else
                    <a href="{{ $jobs->previousPageUrl() }}" class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                    </a>
                @endif

                {{-- Page Numbers --}}
                @foreach ($jobs->getUrlRange(1, $jobs->lastPage()) as $page => $url)
                    @if ($page == $jobs->currentPage())
                        <span class="w-8 h-8 flex items-center justify-center text-xs font-bold bg-[#143E72] text-white rounded-lg shadow-sm">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}" class="w-8 h-8 flex items-center justify-center text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-lg transition">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                {{-- Next Page --}}
                @if($jobs->hasMorePages())
                    <a href="{{ $jobs->nextPageUrl() }}" class="p-2 text-slate-600 hover:bg-slate-100 rounded-lg transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </a>
                @else
                    <span class="p-2 text-slate-300 cursor-not-allowed">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                    </span>
                @endif
            </div>
        </div>
        @endif

    </div>

</div>
@endsection
```

---

## 8. Verifikasi Fitur

1. Jalankan aplikasi Laravel server dan server Vite Anda:
   ```bash
   php artisan serve
   npm run dev
   ```
2. Buka peramban (browser) di url: [http://127.0.0.1:8000/company/jobs](http://127.0.0.1:8000/company/jobs) atau klik menu **Kelola Lowongan** pada sidebar.
3. Anda akan melihat halaman manajemen lowongan pekerjaan premium yang persis dengan layout **Job Management** pada gambar referensi kedua.
4. Uji coba tombol aksi seperti **Publish** (pada lowongan Draft), **Close Listing** (pada lowongan Active), dan **Reopen Listing** (pada lowongan Closed) untuk memastikan status lowongan berpindah dan memicu perubahan gaya visual pill badge dan aksi secara responsif.
