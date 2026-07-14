@extends('layouts.app')

@section('title', 'Edit User - SKOLA')

@section('content')
    {{-- Page Title --}}
    <div class="mb-7 flex items-center gap-4 animate-fade-in-up opacity-0 delay-1">
        <a href="{{ route('users.index') }}"
            class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-400 transition-all duration-200 hover:border-slate-300 hover:bg-slate-50 hover:text-slate-600"
            id="btn-back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Edit User</h1>
            <p class="mt-1 text-sm text-slate-500">Perbarui informasi <span class="font-medium text-slate-700">{{ $user->name }}</span></p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="mx-auto max-w-2xl animate-fade-in-up opacity-0 delay-2">
        <form action="{{ route('users.update', $user) }}" method="POST"
            class="rounded-xl border border-slate-100 bg-white shadow-sm"
            id="edit-user-form">
            @csrf
            @method('PUT')

            <div class="border-b border-slate-100 px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-skola to-skola-light text-sm font-bold text-white">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div>
                        <h2 class="text-base font-semibold text-slate-800">{{ $user->name }}</h2>
                        <p class="text-xs text-slate-400">{{ $user->email }} &middot; {{ $user->role_label }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-5 px-6 py-6">
                {{-- Name --}}
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Lengkap <span class="text-red-400">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20"
                        placeholder="Masukkan nama lengkap">
                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email <span class="text-red-400">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20"
                        placeholder="nama@skola.id">
                    @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Role --}}
                <div>
                    <label for="role" class="mb-1.5 block text-sm font-medium text-slate-700">Role <span class="text-red-400">*</span></label>
                    <select name="role" id="role" required
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20"
                        onchange="toggleRoleFields()">
                        <option value="superadmin" {{ old('role', $user->role) === 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="kepala_sekolah" {{ old('role', $user->role) === 'kepala_sekolah' ? 'selected' : '' }}>Kepala Sekolah</option>
                        <option value="guru" {{ old('role', $user->role) === 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Staff</option>
                        <option value="siswa" {{ old('role', $user->role) === 'siswa' ? 'selected' : '' }}>Siswa</option>
                    </select>
                    @error('role')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NIP (for guru/staff/admin/kepsek) --}}
                <div id="nip-field" class="hidden">
                    <label for="nip" class="mb-1.5 block text-sm font-medium text-slate-700">NIP</label>
                    <input type="text" name="nip" id="nip" value="{{ old('nip', $user->nip) }}"
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20"
                        placeholder="Nomor Induk Pegawai">
                    @error('nip')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NIS (for siswa) --}}
                <div id="nis-field" class="hidden">
                    <label for="nis" class="mb-1.5 block text-sm font-medium text-slate-700">NIS</label>
                    <input type="text" name="nis" id="nis" value="{{ old('nis', $user->nis) }}"
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20"
                        placeholder="Nomor Induk Siswa">
                    @error('nis')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kelas (for siswa) --}}
                <div id="kelas-field" class="hidden">
                    <label for="kelas_id" class="mb-1.5 block text-sm font-medium text-slate-700">Kelas</label>
                    <select name="kelas_id" id="kelas_id"
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20">
                        <option value="">Pilih kelas...</option>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas->id }}" {{ old('kelas_id', $user->kelas_id) == $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama }} ({{ $kelas->tahun_ajaran }})
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Phone --}}
                <div>
                    <label for="phone" class="mb-1.5 block text-sm font-medium text-slate-700">No. Telepon</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20"
                        placeholder="08xxxxxxxxxx">
                    @error('phone')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Address --}}
                <div>
                    <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700">Alamat</label>
                    <textarea name="address" id="address" rows="3"
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20 resize-none"
                        placeholder="Masukkan alamat lengkap">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="h-px bg-slate-100"></div>

                {{-- Password (optional on edit) --}}
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password Baru</label>
                    <input type="password" name="password" id="password"
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20"
                        placeholder="Kosongkan jika tidak ingin mengubah">
                    <p class="mt-1 text-xs text-slate-400">Biarkan kosong jika tidak ingin mengubah password</p>
                    @error('password')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="w-full rounded-lg border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-400 outline-none transition-all duration-200 focus:border-skola-accent focus:bg-white focus:ring-2 focus:ring-skola-accent/20"
                        placeholder="Ulangi password baru">
                </div>

                {{-- Active Status --}}
                <div class="flex items-center gap-3">
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                            class="peer sr-only" id="is_active">
                        <div class="peer h-5 w-9 rounded-full bg-slate-200 after:absolute after:left-[2px] after:top-[2px] after:h-4 after:w-4 after:rounded-full after:bg-white after:transition-all after:content-[''] peer-checked:bg-emerald-500 peer-checked:after:translate-x-full peer-focus:ring-2 peer-focus:ring-emerald-300/50"></div>
                    </label>
                    <span class="text-sm font-medium text-slate-700">User aktif</span>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="flex items-center justify-end gap-3 border-t border-slate-100 px-6 py-4">
                <a href="{{ route('users.index') }}"
                    class="inline-flex items-center rounded-lg border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition-all duration-200 hover:bg-slate-50"
                    id="btn-cancel">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-gradient-to-r from-skola to-skola-light px-6 py-2.5 text-sm font-semibold text-white shadow-[0_2px_8px_rgba(17,46,129,0.25)] transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_4px_12px_rgba(17,46,129,0.35)]"
                    id="btn-submit">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                    Perbarui User
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function toggleRoleFields() {
        const role = document.getElementById('role').value;
        const nipField = document.getElementById('nip-field');
        const nisField = document.getElementById('nis-field');
        const kelasField = document.getElementById('kelas-field');

        // Hide all
        nipField.classList.add('hidden');
        nisField.classList.add('hidden');
        kelasField.classList.add('hidden');

        // Show based on role
        if (['guru', 'staff', 'admin', 'kepala_sekolah'].includes(role)) {
            nipField.classList.remove('hidden');
        } else if (role === 'siswa') {
            nisField.classList.remove('hidden');
            kelasField.classList.remove('hidden');
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', toggleRoleFields);

    // Active nav link
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.nav-link').forEach(l => {
            l.classList.remove('active', 'bg-white/[0.12]', 'text-white');
            l.classList.add('text-slate-400');
        });
        const nav = document.getElementById('nav-users');
        if (nav) {
            nav.classList.add('active', 'bg-white/[0.12]', 'text-white');
            nav.classList.remove('text-slate-400');
        }
    });
</script>
@endpush
