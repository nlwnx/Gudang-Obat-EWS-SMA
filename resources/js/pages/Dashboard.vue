<script setup lang="ts">
import { computed, ref, onMounted, onUnmounted } from 'vue';
import { Head } from '@inertiajs/vue3';
import { dashboard } from '@/routes';
import {
    Chart,
    type ChartData,
    type ChartOptions,
    Title,
    Tooltip,
    Legend,
    CategoryScale,
    LinearScale,
    BarController,
    BarElement,
} from 'chart.js';

Chart.register(BarController, CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend);

const props = defineProps<{
    stats: {
        total_obat: number;
        stok_kritis: number;
    };
    chartData: {
        masuk: number;
        keluar: number;
    };
    aktivitas: Array<{
        created_at: string;
        jenis_mutasi: 'Masuk' | 'Keluar';
        jumlah: number;
        nama_obat: string;
        nama_petugas: string;
    }>;
    users: Array<any>;
}>();

const chartDataset = computed<ChartData<'bar'>>(() => ({
    labels: ['Masuk', 'Keluar'],
    datasets: [
        {
            label: 'Jumlah Mutasi',
            data: [props.chartData.masuk, props.chartData.keluar],
            backgroundColor: ['#0EA5E9', '#F43F5E'],
            borderRadius: 999,
            barThickness: 28,
        },
    ],
}));

const chartRef = ref<HTMLCanvasElement | null>(null);
let chartInstance: Chart | null = null;

const chartOptions: ChartOptions<'bar'> = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false,
        },
        title: {
            display: true,
            text: 'Mutasi Obat Masuk vs Keluar',
            font: {
                weight: 'bold',
            },
        },
    },
    scales: {
        x: {
            grid: { display: false },
            ticks: { color: '#475569' },
        },
        y: {
            beginAtZero: true,
            grid: { color: 'rgba(148, 163, 184, 0.2)' },
            ticks: { color: '#475569' },
        },
    },
};

onMounted(() => {
    if (!chartRef.value) return;

    const ctx = chartRef.value.getContext('2d');
    if (!ctx) return;

    chartInstance = new Chart(ctx, {
        type: 'bar',
        data: chartDataset.value,
        options: chartOptions,
    });
});

onUnmounted(() => {
    if (chartInstance) {
        chartInstance.destroy();
        chartInstance = null;
    }
});

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 p-4">
        <div class="grid gap-4 md:grid-cols-3">
            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-xs flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Jenis Obat</span>
                    <h3 class="text-3xl font-black text-slate-800 mt-2 font-mono">{{ stats.total_obat }}</h3>
                </div>
                <p class="text-xs text-slate-500 mt-4">Item obat aktif terdaftar di sistem.</p>
            </div>

            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-xs flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Stok Kritis / Minim</span>
                    <h3 class="text-3xl font-black mt-2 font-mono" :class="stats.stok_kritis > 0 ? 'text-rose-600' : 'text-slate-800'">
                        {{ stats.stok_kritis }}
                    </h3>
                </div>
                <div class="flex items-center gap-1.5 mt-4">
                    <span v-if="stats.stok_kritis > 0" class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    <p class="text-xs" :class="stats.stok_kritis > 0 ? 'text-rose-600 font-medium' : 'text-slate-500'">
                        {{ stats.stok_kritis > 0 ? 'Butuh restock/tambah batch segera!' : 'Semua stok obat aman.' }}
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-slate-200 shadow-xs flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Aktivitas Terbaru</span>
                    <h3 class="text-3xl font-black text-slate-800 mt-2 font-mono">{{ aktivitas.length }}</h3>
                </div>
                <p class="text-xs text-slate-500 mt-4">Transaksi terekam pada sesi ini.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <h2 class="text-sm font-bold text-slate-800">Grafik Mutasi Obat</h2>
            </div>
            <div class="p-6 min-h-[320px]">
                <div class="relative h-[320px]">
                    <canvas ref="chartRef" class="w-full h-full"></canvas>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden flex-1 min-h-[400px]">
            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <h2 class="text-sm font-bold text-slate-800">5 Aktivitas Log Terbaru</h2>
            </div>
            <div class="divide-y divide-slate-100">
                <div v-for="(log, index) in aktivitas" :key="index" class="p-4 hover:bg-slate-50/40 transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span :class="log.jenis_mutasi === 'Masuk' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-100'" class="px-2 py-0.5 text-[10px] rounded font-bold border uppercase mt-0.5 font-mono">
                            {{ log.jenis_mutasi }}
                        </span>
                        <div>
                            <p class="text-sm font-semibold text-slate-900">
                                {{ log.nama_obat }} 
                                <span :class="log.jenis_mutasi === 'Masuk' ? 'text-emerald-600' : 'text-rose-600'" class="font-mono font-bold ml-1">
                                    {{ log.jenis_mutasi === 'Masuk' ? '+' : '-' }}{{ log.jumlah }}
                                </span>
                            </p>
                            <p class="text-xs text-slate-400 mt-0.5">
                                Oleh: <strong class="text-slate-600">{{ log.nama_petugas }}</strong> • {{ new Date(log.created_at).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' }) }}
                            </p>
                        </div>
                    </div>
                </div>
                <div v-if="aktivitas.length === 0" class="p-12 text-center text-slate-400 text-sm">
                    Belum ada aktivitas transaksi obat terdeteksi hari ini.
                </div>
            </div>
        </div>
    </div>
</template>