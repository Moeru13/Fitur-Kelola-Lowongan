@extends('layouts.app')

@section('title', 'Edit Profil Perusahaan - Tokopedia')

@section('content')
<div class="space-y-8">

    <!-- HEADER TITLE -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-[#113255] tracking-tight">Profil Perusahaan</h2>
            <p class="text-sm font-medium text-slate-500">Kelola informasi publik dan detail profil rekrutmen perusahaan Anda.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('company.dashboard') }}" class="flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-500 font-extrabold text-sm py-3 px-5 rounded-2xl border border-slate-200 transition-all duration-200">
                Batal
            </a>
            <button type="submit" form="editProfileForm" class="flex items-center justify-center bg-[#143E72] hover:bg-[#0c2c54] text-white font-extrabold text-sm py-3.5 px-6 rounded-2xl transition-all duration-200 shadow-md shadow-blue-900/10">
                Simpan Perubahan
            </button>
        </div>
    </div>

    <!-- MAIN GRID FORM -->
    <form id="editProfileForm" action="{{ route('company.profile.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        @method('PUT')
        
        <!-- LEFT/CENTER COLUMN: GENERAL INFO FORM (col-span-2) -->
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white border border-[#EBE8DF] rounded-3xl p-8 shadow-sm space-y-6">

            <h3 class="text-xl font-extrabold text-[#113255] border-b border-[#F3EFE0] pb-4">Informasi Umum</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Perusahaan -->
                <div class="space-y-2">
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider">Nama Perusahaan</label>
                    <input type="text" name="name" value="{{ old('name', $company->name) }}" class="w-full py-3 px-4 bg-slate-50/50 focus:bg-white text-sm text-slate-800 rounded-xl border border-slate-200 focus:border-[#143E72] outline-none transition-all duration-200">
                </div>

                <!-- Website -->
                <div class="space-y-2">
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider">Website Resmi</label>
                    <input type="url" name="website" value="{{ old('website', $company->website) }}" class="w-full py-3 px-4 bg-slate-50/50 focus:bg-white text-sm text-slate-800 rounded-xl border border-slate-200 focus:border-[#143E72] outline-none transition-all duration-200">
                </div>

                <!-- Industri -->
                <div class="space-y-2">
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider">Industri / Kategori</label>
                    <select name="industry" class="w-full py-3 px-4 bg-slate-50/50 focus:bg-white text-sm text-slate-800 rounded-xl border border-slate-200 focus:border-[#143E72] outline-none transition-all duration-200">
                        <option value="tech" {{ old('industry', $company->industry) == 'tech' ? 'selected' : '' }}>Teknologi & Informasi</option>
                        <option value="ecommerce" {{ old('industry', $company->industry) == 'ecommerce' ? 'selected' : '' }}>E-Commerce</option>
                        <option value="finance" {{ old('industry', $company->industry) == 'finance' ? 'selected' : '' }}>Fintech & Keuangan</option>
                        <option value="logistics" {{ old('industry', $company->industry) == 'logistics' ? 'selected' : '' }}>Logistik & Transportasi</option>
                    </select>
                </div>

                <!-- Ukuran Perusahaan -->
                <div class="space-y-2">
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider">Jumlah Karyawan</label>
                    <select name="size" class="w-full py-3 px-4 bg-slate-50/50 focus:bg-white text-sm text-slate-800 rounded-xl border border-slate-200 focus:border-[#143E72] outline-none transition-all duration-200">
                        <option value="1-50" {{ old('size', $company->size) == '1-50' ? 'selected' : '' }}>1 - 50 Karyawan</option>
                        <option value="51-250" {{ old('size', $company->size) == '51-250' ? 'selected' : '' }}>51 - 250 Karyawan</option>
                        <option value="251-1000" {{ old('size', $company->size) == '251-1000' ? 'selected' : '' }}>251 - 1000 Karyawan</option>
                        <option value="1000+" {{ old('size', $company->size) == '1000+' ? 'selected' : '' }}>Lebih dari 1000 Karyawan</option>
                    </select>
                </div>

                <!-- Lokasi Kantor Pusat -->
                <div class="space-y-2 md:col-span-2">
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider">Alamat Kantor Pusat</label>
                    <input type="text" name="address" value="{{ old('address', $company->address) }}" class="w-full py-3 px-4 bg-slate-50/50 focus:bg-white text-sm text-slate-800 rounded-xl border border-slate-200 focus:border-[#143E72] outline-none transition-all duration-200">
                </div>

                <!-- Deskripsi Perusahaan -->
                <div class="space-y-2 md:col-span-2">
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider">Deskripsi Singkat Perusahaan</label>
                    <textarea name="description" rows="4" class="w-full py-3 px-4 bg-slate-50/50 focus:bg-white text-sm text-slate-800 rounded-xl border border-slate-200 focus:border-[#143E72] outline-none transition-all duration-200 leading-relaxed">{{ old('description', $company->description) }}</textarea>
                </div>
                <!-- Tentang Perusahaan -->
                <div class="space-y-2 md:col-span-2">
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider">Tentang Perusahaan</label>
                    <textarea name="about" rows="4" class="w-full py-3 px-4 bg-slate-50/50 focus:bg-white text-sm text-slate-800 rounded-xl border border-slate-200 focus:border-[#143E72] outline-none transition-all duration-200 leading-relaxed">{{ old('about', $company->about) }}</textarea>
                </div>

                <!-- Misi Kami -->
                <div class="space-y-2 md:col-span-2">
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider">Misi Kami</label>
                    <textarea name="mission" rows="3" class="w-full py-3 px-4 bg-slate-50/50 focus:bg-white text-sm text-slate-800 rounded-xl border border-slate-200 focus:border-[#143E72] outline-none transition-all duration-200 leading-relaxed">{{ old('mission', $company->mission) }}</textarea>
                </div>

                <!-- Kultur Kami -->
                <div class="space-y-2 md:col-span-2">
                    <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider">Kultur Kami</label>
                    <textarea name="culture" rows="3" class="w-full py-3 px-4 bg-slate-50/50 focus:bg-white text-sm text-slate-800 rounded-xl border border-slate-200 focus:border-[#143E72] outline-none transition-all duration-200 leading-relaxed">{{ old('culture', $company->culture) }}</textarea>
                </div>
            </div>
        </div>

        <!-- HIRING PERKS SECTION -->
        <div class="bg-white border border-[#EBE8DF] rounded-3xl p-8 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b border-[#F3EFE0] pb-4">
                <h3 class="text-xl font-extrabold text-[#113255]">Hiring Perks</h3>
                <button type="button" onclick="addPerk()" class="bg-[#E6F2FE] text-[#143E72] hover:bg-[#143E72] hover:text-white font-extrabold text-xs py-2 px-4 rounded-xl transition-colors shadow-sm">
                    + Tambah Perk
                </button>
            </div>
            
            <div id="perksContainer" class="space-y-3">
                @foreach($company->perks as $perk)
                <div class="flex items-center gap-3">
                    <input type="text" name="perks[]" value="{{ old('perks.'.$loop->index, $perk->perk_name) }}" class="flex-1 py-3 px-4 bg-slate-50/50 focus:bg-white text-sm text-slate-800 rounded-xl border border-slate-200 focus:border-[#143E72] outline-none transition-all duration-200" placeholder="Contoh: Flexible Remote Work">
                    <button type="button" onclick="this.parentElement.remove()" class="p-3 text-red-500 hover:bg-red-50 rounded-xl transition-colors" title="Hapus">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
                @endforeach
                @if($company->perks->count() == 0)
                <div class="flex items-center gap-3">
                    <input type="text" name="perks[]" class="flex-1 py-3 px-4 bg-slate-50/50 focus:bg-white text-sm text-slate-800 rounded-xl border border-slate-200 focus:border-[#143E72] outline-none transition-all duration-200" placeholder="Contoh: Flexible Remote Work">
                    <button type="button" onclick="this.parentElement.remove()" class="p-3 text-red-500 hover:bg-red-50 rounded-xl transition-colors" title="Hapus">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </div>
                @endif
            </div>
        </div>

        </div>

        <!-- RIGHT COLUMN: MEDIA UPLOADS (col-span-1) -->
        <div class="space-y-6">
            
            <!-- LOGO UPLOAD CARD -->
            <div class="bg-white border border-[#EBE8DF] rounded-3xl p-6 shadow-sm space-y-4">
                <h4 class="text-sm font-extrabold text-[#113255] uppercase tracking-wider border-b border-[#F3EFE0] pb-3">Logo Perusahaan</h4>
                
                <div class="flex flex-col items-center gap-4 py-4">
                    <!-- Current logo preview -->
                    <div class="w-24 h-24 bg-white rounded-2xl flex items-center justify-center border border-slate-200 shadow-sm overflow-hidden">
                        @if($company->logo_path)
                            <img src="{{ asset('storage/' . $company->logo_path) }}" alt="Logo" class="w-full h-full object-contain">
                        @else
                            <svg class="w-16 h-16" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="48" height="48" rx="10" fill="#42B549"/>
                                <circle cx="17" cy="22" r="7" fill="white"/>
                                <circle cx="31" cy="22" r="7" fill="white"/>
                                <circle cx="17" cy="22" r="3.5" fill="#2E7E33"/>
                                <circle cx="31" cy="22" r="3.5" fill="#2E7E33"/>
                                <circle cx="18.5" cy="20.5" r="1.2" fill="white"/>
                                <circle cx="32.5" cy="20.5" r="1.2" fill="white"/>
                                <path d="M24 26L21.5 30H26.5L24 26Z" fill="#F7A11E"/>
                            </svg>
                        @endif
                    </div>
                    
                    <div class="text-center space-y-1">
                        <p class="text-xs font-bold text-[#113255]">Unggah Logo Baru</p>
                        <p class="text-[10px] text-slate-400">Rekomendasi ukuran: 500x500 px. Format JPG, PNG, atau SVG.</p>
                    </div>

                    <input type="file" name="logo" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-slate-50 file:text-[#143E72] hover:file:bg-slate-100 transition-all cursor-pointer">
                </div>
            </div>

            <!-- COVER BANNER UPLOAD CARD -->
            <div class="bg-white border border-[#EBE8DF] rounded-3xl p-6 shadow-sm space-y-4">
                <h4 class="text-sm font-extrabold text-[#113255] uppercase tracking-wider border-b border-[#F3EFE0] pb-3">Cover Banner Perusahaan</h4>
                
                <div class="space-y-4">
                    <!-- Current cover preview -->
                    <div class="w-full h-32 bg-slate-100 rounded-xl overflow-hidden relative border border-slate-200 flex items-center justify-center">
                        @if($company->banner_path)
                            <img src="{{ asset('storage/' . $company->banner_path) }}" alt="Banner" class="w-full h-full object-cover">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-r from-emerald-500 to-teal-600 opacity-60"></div>
                            <span class="relative z-10 text-xs font-extrabold text-white bg-slate-900/40 px-3 py-1.5 rounded-lg border border-white/20">Preview Banner</span>
                        @endif
                    </div>

                    <div class="text-center space-y-1">
                        <p class="text-xs font-bold text-[#113255]">Unggah Banner Baru</p>
                        <p class="text-[10px] text-slate-400">Rekomendasi rasio: 16:9. Maksimal ukuran file: 2 MB.</p>
                    </div>

                    <div class="flex justify-center">
                        <input type="file" name="banner" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-slate-50 file:text-[#143E72] hover:file:bg-slate-100 transition-all cursor-pointer">
                    </div>
                </div>
            </div>

        </div>

    </form>

</div>

<script>
    function addPerk() {
        const container = document.getElementById('perksContainer');
        const div = document.createElement('div');
        div.className = 'flex items-center gap-3';
        div.innerHTML = `
            <input type="text" name="perks[]" class="flex-1 py-3 px-4 bg-slate-50/50 focus:bg-white text-sm text-slate-800 rounded-xl border border-slate-200 focus:border-[#143E72] outline-none transition-all duration-200" placeholder="Contoh: Asuransi Kesehatan">
            <button type="button" onclick="this.parentElement.remove()" class="p-3 text-red-500 hover:bg-red-50 rounded-xl transition-colors" title="Hapus">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
        `;
        container.appendChild(div);
    }
</script>
@endsection
