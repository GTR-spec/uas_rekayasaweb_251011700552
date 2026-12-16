<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl tracking-tight text-slate-900 leading-tight">
                    {{ __('Profile') }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Kelola informasi akun, kata sandi, dan keamanan profil Anda.
                </p>
            </div>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                {{ strtoupper(auth()->user()->role ?? 'USER') }}
            </span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Informasi Profil --}}
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60">
                    <h3 class="text-sm font-semibold text-slate-800">Informasi Profil</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Perbarui nama dan alamat email akun Anda.</p>
                </div>
                <div class="p-6 sm:p-8">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60">
                    <h3 class="text-sm font-semibold text-slate-800">Perbarui Kata Sandi</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Gunakan kata sandi yang kuat dan acak untuk menjaga keamanan akun.</p>
                </div>
                <div class="p-6 sm:p-8">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <div class="bg-white border border-rose-200/80 rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-rose-100 bg-rose-50/50">
                    <h3 class="text-sm font-semibold text-rose-800">Zona Berbahaya — Hapus Akun</h3>
                    <p class="text-xs text-rose-600/90 mt-0.5">Tindakan ini bersifat permanen dan akan menghapus data akun Anda.</p>
                </div>
                <div class="p-6 sm:p-8">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>