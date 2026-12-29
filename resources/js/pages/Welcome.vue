<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    canLogin?: boolean;
    canRegister?: boolean;
}>();
</script>

<template>
    <Head title="Selamat Datang" />
    
    <div class="min-h-screen bg-slate-50 flex flex-col justify-center items-center p-6 antialiased">
        <div class="max-w-md w-full bg-white border border-slate-200 rounded-2xl shadow-sm p-8 flex flex-col gap-6 text-center">
            
            <div class="w-12 h-12 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-xl flex items-center justify-center font-black text-xl mx-auto">
                +
            </div>

            <div>
                <h1 class="text-xl font-black text-slate-800 tracking-tight">Sistem Informasi Farmasi</h1>
                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                    Aplikasi manajemen stok obat metode FIFO, kelola data staff, dan pencatatan riwayat resep pasien klinik.
                </p>
            </div>

            <hr class="border-slate-100" />

            <div class="flex flex-col gap-2">
                <Link 
                    href="/login" 
                    class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs transition"
                >
                    Masuk ke Sistem (Log In)
                </Link>
                <span class="text-[10px] text-slate-400 font-medium">
                    Hanya staff terdaftar yang dapat mengakses dashboard manajemen.
                </span>
            </div>
        </div>

        <p class="text-[10px] text-slate-400 mt-8 font-medium">
            &copy; 2026 Sistem Farmasi Klinik. All rights reserved.
        </p>
    </div>
</template>