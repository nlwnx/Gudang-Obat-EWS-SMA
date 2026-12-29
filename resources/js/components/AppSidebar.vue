<script setup lang="ts">
import { computed } from 'vue'; // 🚀 1. Import computed untuk filter dinamis
import { Link, usePage } from '@inertiajs/vue3'; // 🚀 2. Import usePage untuk cek session login
// Tambahkan ikon Pill dari lucide-vue untuk menu obat
import { BookOpen, FolderGit2, LayoutGrid, Pill, FileText, Users, Clock } from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    // Selipkan menu Manajemen Obat di bawah Dashboard dengan URL '/obat'
    {
        title: 'Manajemen Obat',
        href: '/obat',
        icon: Pill,
    },
    
    {
        title: 'Manajemen Staff',
        href: '/staff',
        icon: Users,
    },

    {
        title: 'Resep Dokter',
        href: '/resep/buat',
        icon: FileText,
    },

    {
        title: 'Riwayat Resep',
        href:'/resep/riwayat',
        icon: Clock,
    },

];

const footerNavItems: NavItem[] = [
];

// 🚀 3. Logic Filter Menu Berdasarkan Role User
const page = usePage();
const userRole = computed(() => (page.props.auth as any)?.user?.role);

const filteredNavItems = computed(() => {
    return mainNavItems.filter(item => {
        // Jika menu adalah 'Manajemen Staff', hanya tampilkan jika role-nya 'admin'
        if (item.title === 'Manajemen Staff') {
            return userRole.value === 'admin';
        }
        return true; // Menu lain bebas diakses
    });
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
    <SidebarHeader>
        <SidebarMenu>
            <SidebarMenuItem>
                <SidebarMenuButton size="lg" as-child>
                    <Link :href="dashboard()">
                        <div class="flex items-center gap-2 pl-1 w-full overflow-hidden">
                            <div class="w-6 h-6 min-w-6 bg-slate-900 text-white rounded-md flex items-center justify-center font-black text-xs shrink-0">
                                +
                            </div>
                            
                            <span class="font-black tracking-tight text-slate-800 text-sm truncate group-data-[state=collapsed]:hidden">
                                Sistem Farmasi
                            </span>
                        </div>
                    </Link>
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarHeader>

        <SidebarContent>
            <NavMain :items="filteredNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>