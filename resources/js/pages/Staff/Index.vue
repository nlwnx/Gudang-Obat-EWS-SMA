<script setup lang="ts">
import { ref } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';

// Tangkap data users dari UserController
defineProps<{
    users: Array<{
        id: number;
        name: string;
        email: string;
        role: string;
    }>;
}>();

// Form modal tambah staff baru
const isModalOpen = ref(false);

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'dokter'
});

const submitStaff = () => {
    form.post('/staff', {
        onSuccess: () => {
            form.reset();
            isModalOpen.value = false;
        }
    });
};

const deleteStaff = (id: number) => {
    if (confirm('Apakah Anda yakin ingin menghapus staff ini?')) {
        const deleteForm = useForm({});
        deleteForm.delete(`/staff/${id}`);
    }
};
</script>

<template>
    <Head title="Manajemen Staff" />

    <div class="p-6 flex flex-col gap-6 max-w-5xl mx-auto">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-xl font-black text-slate-800 tracking-tight">Manajemen Staff</h1>
                <p class="text-xs text-slate-500 mt-1">Kelola data hak akses akun pengguna sistem (Admin, Dokter, dan Gudang).</p>
            </div>
            <button 
                @click="isModalOpen = true" 
                class="px-4 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold rounded-lg border border-emerald-200 text-xs transition"
            >
                Tambah Staff Baru
            </button>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 font-bold text-slate-700 uppercase tracking-wide">
                        <th class="p-4">Nama Lengkap</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Role Akses</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-600">
                    <tr v-for="user in users" :key="user.id" class="hover:bg-slate-50/50 transition">
                        <td class="p-4 font-bold text-slate-800">{{ user.name }}</td>
                        <td class="p-4 font-mono">{{ user.email }}</td>
                        <td class="p-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border bg-slate-100 border-slate-200 text-slate-700">
                                {{ user.role }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <button 
                                @click="deleteStaff(user.id)" 
                                class="px-3 py-1 text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-100 rounded font-bold transition"
                            >
                                Hapus
                            </button>
                        </td>
                    </tr>
                    <tr v-if="users.length === 0">
                        <td colspan="4" class="p-8 text-center text-slate-400 font-bold">Belum ada data staff lain yang terdaftar.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="isModalOpen" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-xl border border-slate-200 shadow-xl max-w-md w-full p-6 flex flex-col gap-4 text-xs">
                <div>
                    <h2 class="text-sm font-black text-slate-800 uppercase tracking-wide">Registrasi Akun Staff</h2>
                    <p class="text-slate-400 mt-0.5">Buat kredensial baru untuk karyawan klinik.</p>
                </div>

                <form @submit.prevent="submitStaff" class="flex flex-col gap-4">
                    <div class="flex flex-col gap-1">
                        <label class="font-bold text-slate-700">Nama Lengkap</label>
                        <input v-model="form.name" type="text" class="p-2 border border-slate-200 rounded-md text-sm" required />
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-bold text-slate-700">Alamat Email</label>
                        <input v-model="form.email" type="email" class="p-2 border border-slate-200 rounded-md text-sm" required />
                        <span v-if="form.errors.email" class="text-rose-500 text-[11px]">{{ form.errors.email }}</span>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-bold text-slate-700">Password Sementara</label>
                        <input v-model="form.password" type="password" class="p-2 border border-slate-200 rounded-md text-sm" required />
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-bold text-slate-700">Role Sistem</label>
                        <select v-model="form.role" class="p-2 border border-slate-200 rounded-md text-sm" required>
                            <option value="admin">Admin Gudang</option>
                            <option value="dokter">Dokter</option>
                            <option value="gudang">Petugas Gudang</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4 mt-2">
                        <button type="button" @click="isModalOpen = false" class="px-4 py-2 bg-slate-100 text-slate-600 font-bold rounded-lg hover:bg-slate-200">
                            Batal
                        </button>
                        <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-sky-600 text-white font-bold rounded-lg hover:bg-sky-700 disabled:opacity-50">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Karyawan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>