<script setup lang="ts">
import { ref } from 'vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';

// 1. Tangkap data daftar obat aktif dari ResepController
const props = defineProps<{
    obats: Array<{
        id: number;
        nama_obat: string;
        kode_obat: string;
    }>;
}>();

// Ambil instance page untuk membaca flash message dengan aman di section script jika dibutuhkan
const page = usePage();

// 2. Inisialisasi Form Utama Inertia dengan tipe data eksplisit agar lolos validasi backend
const form = useForm({
    nama_pasien: '',
    items: [ 
        { obat_id: '' as unknown as number, jumlah: 1 }
    ]
});

// Fungsi untuk menambah baris input obat baru di resep
const tambahItemObat = () => {
    form.items.push({ obat_id: '' as unknown as number, jumlah: 1 });
};

// Fungsi untuk menghapus baris input obat jika salah input
const hapusItemObat = (index: number) => {
    if (form.items.length > 1) {
        form.items.splice(index, 1);
    } else {
        alert('Resep minimal harus berisi 1 item obat!');
    }
};

// Fungsi Submit Kirim Resep ke Backend lewat URL mentah
const submitResep = () => {
    form.post('/resep', {
        onSuccess: () => {
            form.reset();
        },
        onError: (errors) => {
            console.log("Validasi Gagal:", errors);
        }
    });
};
</script>

<template>
    <Head title="Input Resep Medis" />

    <div class="p-6 flex flex-col gap-6 max-w-3xl mx-auto h-full justify-center">
        <div>
            <h1 class="text-xl font-black text-slate-800 tracking-tight">Input Resep Pasien Baru</h1>
            <p class="text-xs text-slate-500 mt-1">
                Sistem akan memotong stok otomatis dari batch terdekat <span class="font-bold text-emerald-600">(FEFO)</span> setelah resep disimpan.
            </p>
        </div>

        <div v-if="(page.props as any).flash?.success" class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold rounded-xl">
            {{ (page.props as any).flash.success }}
        </div>

        <div v-if="(page.props as any).flash?.error" class="p-4 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold rounded-xl">
            Gagal Memproses Resep: {{ (page.props as any).flash.error }}
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
            <form @submit.prevent="submitResep" class="flex flex-col gap-5 text-xs">
                
                <div class="flex flex-col gap-1.5">
                    <label class="font-bold text-slate-700 uppercase tracking-wide">Nama Lengkap Pasien</label>
                    <input 
                        v-model="form.nama_pasien" 
                        type="text" 
                        placeholder="Contoh: Budi Setiawan" 
                        class="p-2.5 border border-slate-200 rounded-lg focus:outline-sky-500 text-sm font-medium" 
                        required 
                    />
                    <span v-if="form.errors.nama_pasien" class="text-rose-500 text-[11px] mt-0.5">{{ form.errors.nama_pasien }}</span>
                </div>

                <hr class="border-slate-100 my-1" />

                <div class="flex flex-col gap-3">
                    <div class="flex justify-between items-center">
                        <label class="font-black text-slate-700 uppercase tracking-wide">Daftar Obat Resep</label>
                        <button 
                            type="button" 
                            @click="tambahItemObat" 
                            class="px-3 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold rounded border border-emerald-200/60 transition">
                            Tambah Obat
                        </button>
                    </div>

                    <div v-for="(item, index) in form.items" :key="index" class="flex flex-col gap-1">
                        <div class="flex items-center gap-3 bg-slate-50 p-3 rounded-lg border border-slate-200/60">
                            
                            <div class="flex-1 flex flex-col gap-1">
                                <select 
                                    v-model.number="item.obat_id" 
                                    class="p-2 bg-white border border-slate-200 rounded-md focus:outline-sky-500 font-medium text-slate-700"
                                    required
                                >
                                    <option value="" disabled selected>-- Pilih Obat --</option>
                                    <option v-for="obat in obats" :key="obat.id" :value="obat.id">
                                        {{ obat.nama_obat }} ({{ obat.kode_obat }})
                                    </option>
                                </select>
                            </div>

                            <div class="w-24 flex flex-col gap-1">
                                <input 
                                    v-model.number="item.jumlah" 
                                    type="number" 
                                    min="1" 
                                    class="p-2 border border-slate-200 rounded-md focus:outline-sky-500 text-center font-mono font-bold text-slate-800" 
                                    required 
                                />
                            </div>

                            <button 
                                type="button" 
                                @click="hapusItemObat(index)" 
                                class="px-3 py-2 text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-100 rounded transition font-bold"
                            >
                                Hapus
                            </button>
                        </div>
                        
                        <span v-if="form.errors[`items.${index}.obat_id` as keyof typeof form.errors]" class="text-rose-500 text-[11px] ml-1">
                            Opsi obat ini tidak valid.
                        </span>
                        <span v-if="form.errors[`items.${index}.jumlah` as keyof typeof form.errors]" class="text-rose-500 text-[11px] ml-1">
                            Jumlah harus berupa angka minimal 1.
                        </span>
                    </div>
                    
                    <span v-if="form.errors.items" class="text-rose-500 text-[11px] mt-0.5">{{ form.errors.items }}</span>
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-5 mt-2">
                    <button 
                        type="submit" 
                        :disabled="form.processing" 
                        class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-lg shadow-xs transition disabled:opacity-50 text-sm"
                    >
                        {{ form.processing ? 'Memproses Potong Stok...' : 'Simpan dan Eksekusi Resep' }}
                    </button>
                </div>

            </form>
        </div>
    </div>
</template>