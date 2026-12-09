<template>

    <AuthenticatedLayout>
    <Head title="Dashboard" />
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Dashboard
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
                <div class="rounded-2xl bg-gradient-to-r from-slate-900 to-blue-900 px-6 py-6 text-white shadow-sm">
                    <p class="text-sm text-blue-100">Selamat datang di</p>
                    <h1 class="mt-1 text-2xl font-bold tracking-tight">Manajemen Aset Kantor</h1>
                    <p class="mt-2 text-sm text-slate-200">Pantau aset, penugasan, maintenance, dan pengadaan dalam satu dashboard.</p>
                </div>
                <!-- Stat Cards -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-medium text-slate-500">Total Aset</div>
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-bold text-slate-900">{{ stats?.total_assets ?? 0 }}</div>
                        <p class="mt-1 text-xs text-slate-500">Semua aset terdaftar</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-medium text-slate-500">Aset Available</div>
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-bold text-slate-900">{{ stats?.available_assets ?? 0 }}</div>
                        <p class="mt-1 text-xs text-slate-500">Siap dipinjam/ditugaskan</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-medium text-slate-500">Aset Assigned</div>
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-bold text-slate-900">{{ stats?.assigned_assets ?? 0 }}</div>
                        <p class="mt-1 text-xs text-slate-500">Sedang digunakan</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-medium text-slate-500">Under Maintenance</div>
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.67 18h16.66a1 1 0 00.88-1.5l-7.5-13a1 1 0 00-1.74 0z" /></svg>
                            </span>
                        </div>
                        <div class="mt-3 text-3xl font-bold text-slate-900">{{ stats?.maintenance_assets ?? 0 }}</div>
                        <p class="mt-1 text-xs text-slate-500">Perlu perhatian</p>
                    </div>
                </div>

                <!-- Secondary Stats -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <div class="text-sm font-medium text-slate-500">Nilai Aset Total</div>
                        <div class="mt-2 text-2xl font-bold text-slate-900">Rp {{ Number(stats.total_value || 0).toLocaleString('id-ID') }}</div>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <div class="text-sm font-medium text-slate-500">Pengadaan Pending</div>
                        <div class="mt-2 text-2xl font-bold text-slate-900">{{ stats.pending_requests }}</div>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <div class="text-sm font-medium text-slate-500">Maintenance Aktif</div>
                        <div class="mt-2 text-2xl font-bold text-slate-900">{{ stats.active_maintenance }}</div>
                    </div>
                </div>

                <!-- Recent Activities -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <h3 class="text-base font-semibold text-slate-800 mb-4">Aset Terbaru</h3>
                        <ul v-if="recentAssets.length > 0" class="divide-y divide-gray-200">
                            <li v-for="asset in recentAssets" :key="asset.id" class="py-3 flex justify-between">
                                <div>
                                    <span class="font-medium text-slate-900">{{ asset.asset_code }}</span> - {{ asset.name }}
                                </div>
                                <span class="text-sm text-slate-500">{{ asset.category?.name }}</span>
                            </li>
                        </ul>
                        <div v-else class="text-sm text-slate-500">Belum ada aset.</div>
                    </div>

                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <h3 class="text-base font-semibold text-slate-800 mb-4">Penugasan Terbaru</h3>
                        <ul v-if="recentAssignments.length > 0" class="divide-y divide-gray-200">
                            <li v-for="assignment in recentAssignments" :key="assignment.id" class="py-3 flex justify-between">
                                <div>
                                    <span class="font-medium text-slate-900">{{ assignment.asset?.asset_code }}</span> ke {{ assignment.user?.name }}
                                </div>
                                <span class="text-sm text-slate-500">{{ assignment.assigned_at }}</span>
                            </li>
                        </ul>
                        <div v-else class="text-sm text-slate-500">Belum ada penugasan.</div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    recentAssets: Array,
    recentAssignments: Array,
    upcomingMaintenance: Array,
});
</script>