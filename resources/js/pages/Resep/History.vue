<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

defineProps<{
    riwayat: Array<{
        id: number;
        nama_pasien: string;
        tanggal: string;
        dokter: string;
        obat_dipakai: string;
        batch_digunakan: string;
    }>;
}>();
</script>

<template>
    <Head title="Riwayat Resep Pasien" />

    <div class="p-6 flex flex-col gap-6 max-w-6xl mx-auto">
        <div>
            <h1 class="text-xl font-black text-slate-800 tracking-tight">Riwayat Resep Pasien</h1>
            <p class="text-xs text-slate-500 mt-1">Daftar kronologis penggunaan obat pasien berdasarkan eksekusi resep dokter.</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 font-bold text-slate-700 uppercase tracking-wide">
                        <th class="p-4 w-40">Tanggal / Waktu</th>
                        <th class="p-4 w-52">Nama Pasien</th>
                        <th class="p-4">Obat Yang Digunakan</th>
                        <th class="p-4">Batch Digunakan</th>
                        <th class="p-4 w-44">Dokter Pemeriksa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-600">
                    <tr v-for="item in riwayat" :key="item.id" class="hover:bg-slate-50/50 transition">
                        <td class="p-4 font-mono text-slate-500">{{ item.tanggal }}</td>
                        <td class="p-4 font-bold text-slate-800">{{ item.nama_pasien }}</td>
                        <td class="p-4 text-slate-700 leading-relaxed">
                            {{ item.obat_dipakai }}
                        </td>
                        <td class="p-4 text-slate-700 leading-relaxed">
                            {{ item.batch_digunakan }}
                        </td>
                        <td class="p-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border bg-slate-100 border-slate-200 text-slate-700">
                                {{ item.dokter }}
                            </span>
                        </td>
                    </tr>
                    <tr v-if="riwayat.length === 0">
                        <td colspan="4" class="p-8 text-center text-slate-400 font-bold">Belum ada riwayat penulisan resep.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>