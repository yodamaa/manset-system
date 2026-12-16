<script setup>
import { ref, computed } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
const sidebarOpen = ref(false);
const page = usePage();

const navigation = [
    {
        name: 'Dashboard',
        href: () => route('dashboard'),
        active: () => route().current('dashboard'),
        icon: 'home',
    },
    {
        name: 'Aset',
        href: () => route('assets.index'),
        active: () => route().current('assets.*'),
        icon: 'box',
    },
    { heading: 'Master Data' },
    {
        name: 'Kategori',
        href: () => route('categories.index'),
        active: () => route().current('categories.*'),
        icon: 'tag',
    },
    {
        name: 'Lokasi',
        href: () => route('locations.index'),
        active: () => route().current('locations.*'),
        icon: 'location',
    },
    {
        name: 'Departemen',
        href: () => route('departments.index'),
        active: () => route().current('departments.*'),
        icon: 'building',
    },
    { heading: 'Operasional' },
    {
        name: 'Penugasan',
        href: () => route('asset-assignments.index'),
        active: () => route().current('asset-assignments.*'),
        icon: 'clipboard',
    },
    {
        name: 'Transfer',
        href: () => route('asset-transfers.index'),
        active: () => route().current('asset-transfers.*'),
        icon: 'transfer',
    },
    {
        name: 'Jadwal Maintenance',
        href: () => route('maintenance-schedules.index'),
        active: () => route().current('maintenance-schedules.*'),
        icon: 'calendar',
    },
    {
        name: 'Log Maintenance',
        href: () => route('maintenance-logs.index'),
        active: () => route().current('maintenance-logs.*'),
        icon: 'wrench',
    },
    { heading: 'Pengadaan' },
    {
        name: 'Vendor',
        href: () => route('vendors.index'),
        active: () => route().current('vendors.*'),
        icon: 'store',
    },
    {
        name: 'Request Pengadaan',
        href: () => route('procurement-requests.index'),
        active: () => route().current('procurement-requests.*'),
        icon: 'doc',
    },
    {
        name: 'Purchase Order',
        href: () => route('purchase-orders.index'),
        active: () => route().current('purchase-orders.*'),
        icon: 'cart',
    },
    { heading: 'Laporan' },
    {
        name: 'Laporan',
        href: () => route('reports.index'),
        active: () => route().current('reports.*'),
        icon: 'chart',
    },
    {
        name: 'Depresiasi',
        href: () => route('depreciation.index'),
        active: () => route().current('depreciation.*'),
        icon: 'trend',
    },
];

const userName = computed(() => page.props.auth?.user?.name ?? 'User');
const userEmail = computed(() => page.props.auth?.user?.email ?? '');

const icons = {
    home: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
    box: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
    tag: 'M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
    location: 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z',
    building: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
    clipboard: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
    transfer: 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4',
    calendar: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
    wrench: 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
    store: 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z',
    doc: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
    cart: 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z',
    chart: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
    trend: 'M13 17h8m0 0V9m0 8l-8-8-4 4-6-6',
};

const iconPath = (name) => icons[name] || icons.doc;

const isActive = (item) => {
    try {
        return item.active();
    } catch (e) {
        return false;
    }
};

const closeMobile = () => {
    sidebarOpen.value = false;
    showingNavigationDropdown.value = false;
};
</script>

<template>
    <div class="min-h-screen bg-slate-100 legacy-ui">
        <!-- Mobile sidebar backdrop -->
        <div v-show="sidebarOpen" class="fixed inset-0 z-40 flex lg:hidden">
            <div class="fixed inset-0 bg-slate-900/60" @click="sidebarOpen = false"></div>
            <div class="relative flex w-72 max-w-[85vw] flex-1 flex-col bg-slate-900 pb-4 pt-5">
                <div class="absolute right-0 top-0 -mr-12 pt-2">
                    <button
                        type="button"
                        class="ml-1 flex h-10 w-10 items-center justify-center rounded-full text-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white"
                        @click="sidebarOpen = false"
                    >
                        <span class="sr-only">Close sidebar</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="flex shrink-0 items-center gap-3 px-5">
                    <Link :href="route('dashboard')" class="flex items-center gap-3" @click="closeMobile">
                        <ApplicationLogo class="block h-9 w-auto fill-current text-white" />
                        <div>
                            <div class="text-sm font-semibold text-white">MANSET</div>
                            <div class="text-xs text-slate-400">Asset Management</div>
                        </div>
                    </Link>
                </div>
                <nav class="mt-6 flex-1 space-y-1 overflow-y-auto px-3">
                    <template v-for="(item, idx) in navigation" :key="idx">
                        <div v-if="item.heading" class="px-3 pb-2 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            {{ item.heading }}
                        </div>
                        <Link
                            v-else
                            :href="item.href()"
                            @click="closeMobile"
                            :class="[
                                isActive(item)
                                    ? 'bg-slate-800 text-white'
                                    : 'text-slate-300 hover:bg-slate-800 hover:text-white',
                                'group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition'
                            ]"
                        >
                            <svg class="h-5 w-5 shrink-0" :class="isActive(item) ? 'text-blue-400' : 'text-slate-400 group-hover:text-slate-200'" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="iconPath(item.icon)" />
                            </svg>
                            <span>{{ item.name }}</span>
                        </Link>
                    </template>
                </nav>
            </div>
            <div class="w-14 shrink-0"></div>
        </div>

        <!-- Desktop sidebar -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:flex lg:w-72 lg:flex-col">
            <div class="flex min-h-0 flex-1 flex-col border-r border-slate-800 bg-slate-900">
                <div class="flex h-16 shrink-0 items-center gap-3 border-b border-slate-800 px-5">
                    <Link :href="route('dashboard')" class="flex items-center gap-3">
                        <ApplicationLogo class="block h-9 w-auto fill-current text-white" />
                        <div>
                            <div class="text-sm font-semibold tracking-wide text-white">MANSET</div>
                            <div class="text-xs text-slate-400">Office Asset Management</div>
                        </div>
                    </Link>
                </div>
                <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                    <template v-for="(item, idx) in navigation" :key="idx">
                        <div v-if="item.heading" class="px-3 pb-2 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            {{ item.heading }}
                        </div>
                        <Link
                            v-else
                            :href="item.href()"
                            :class="[
                                isActive(item)
                                    ? 'bg-slate-800 text-white shadow-sm'
                                    : 'text-slate-300 hover:bg-slate-800/70 hover:text-white',
                                'group flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition'
                            ]"
                        >
                            <svg class="h-5 w-5 shrink-0" :class="isActive(item) ? 'text-blue-400' : 'text-slate-400 group-hover:text-slate-200'" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="iconPath(item.icon)" />
                            </svg>
                            <span>{{ item.name }}</span>
                        </Link>
                    </template>
                </nav>
                <div class="border-t border-slate-800 p-4">
                    <div class="flex items-center gap-3 rounded-lg bg-slate-800/60 px-3 py-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-600 text-sm font-semibold text-white">
                            {{ (userName || 'U').charAt(0).toUpperCase() }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="truncate text-sm font-medium text-white">{{ userName }}</div>
                            <div class="truncate text-xs text-slate-400">{{ userEmail }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <div class="lg:pl-72">
            <!-- Top bar -->
            <div class="sticky top-0 z-20 flex h-16 shrink-0 items-center gap-x-4 border-b border-slate-200 bg-white/95 px-4 shadow-sm backdrop-blur sm:gap-x-6 sm:px-6 lg:px-8">
                <button type="button" class="-m-2.5 p-2.5 text-slate-700 lg:hidden" @click="sidebarOpen = true">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <div class="h-6 w-px bg-slate-200 lg:hidden" aria-hidden="true"></div>

                <div class="flex flex-1 items-center justify-between gap-x-4 self-stretch lg:gap-x-6">
                    <div class="min-w-0 flex-1">
                        <div class="truncate text-sm font-medium text-slate-600">
                            Office Asset Management System
                        </div>
                    </div>
                    <div class="flex items-center gap-x-4 lg:gap-x-6">
                        <span class="hidden rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20 sm:inline-flex">Online</span>

                        <!-- Profile dropdown -->
                        <div class="relative">
                            <Dropdown align="right" width="48">
                                <template #trigger>
                                    <button
                                        type="button"
                                        class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none"
                                    >
                                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-blue-600 text-xs font-semibold text-white">
                                            {{ (userName || 'U').charAt(0).toUpperCase() }}
                                        </span>
                                        <span class="hidden sm:block max-w-[140px] truncate">{{ userName }}</span>
                                        <svg class="h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </template>

                                <template #content>
                                    <div class="px-4 py-3 border-b border-slate-100">
                                        <p class="text-sm font-medium text-slate-900 truncate">{{ userName }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ userEmail }}</p>
                                    </div>
                                    <DropdownLink :href="route('profile.edit')">
                                        Profile
                                    </DropdownLink>
                                    <DropdownLink :href="route('logout')" method="post" as="button">
                                        Log Out
                                    </DropdownLink>
                                </template>
                            </Dropdown>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page content -->
            <main class="py-6">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div v-if="$slots.header" class="mb-2">
                        <div class="[&_h2]:text-2xl [&_h2]:font-bold [&_h2]:tracking-tight [&_h2]:text-slate-900 [&_h2]:leading-tight">
                            <slot name="header" />
                        </div>
                        <p class="mt-1 text-sm text-slate-500">Manajemen Aset Kantor</p>
                    </div>
                </div>
                <slot />
            </main>
        </div>
    </div>
</template>
