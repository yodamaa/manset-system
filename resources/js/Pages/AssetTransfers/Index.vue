<template>
  <AuthenticatedLayout>
    <Head title="Transfer Aset" />
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Transfer Aset</h2>
    </template>

    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div v-if="$page.props.flash?.success" class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
          {{ $page.props.flash.success }}
        </div>

        <div class="mb-6 flex justify-between items-center">
          <h3 class="text-base font-semibold text-slate-800">Daftar Transfer</h3>
          <Link :href="route('asset-transfers.create')" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 transition">+ Buat Transfer</Link>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-slate-200">
          <div v-if="transfers.data.length > 0" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
              <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                <tr>
                  <th class="px-5 py-3.5 text-left">Aset</th>
                  <th class="px-5 py-3.5 text-left">Dari Lokasi</th>
                  <th class="px-5 py-3.5 text-left">Ke Lokasi</th>
                  <th class="px-5 py-3.5 text-left">Tgl Transfer</th>
                  <th class="px-5 py-3.5 text-left">Status</th>
                  <th class="px-5 py-3.5 text-left">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="transfer in transfers.data" :key="transfer.id" class="border-b border-slate-100 hover:bg-slate-50/70 transition-colors">
                  <td class="px-5 py-3.5 font-medium text-slate-900 whitespace-nowrap">{{ transfer.asset?.asset_code }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ transfer.from_location?.name || '-' }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ transfer.to_location?.name || '-' }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ transfer.transfer_date }}</td>
                  <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">
                    <span :class="statusBadge(transfer.status)">{{ transfer.status }}</span>
                  </td>
                  <td class="px-5 py-3.5 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                    <Link :href="route('asset-transfers.show', transfer.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-emerald-700 hover:bg-emerald-50">Detail</Link>
                    <Link :href="route('asset-transfers.edit', transfer.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-blue-700 hover:bg-blue-50">Edit</Link>
                    <button @click="deleteTransfer(transfer.id)" class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50">Hapus</button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="px-6 py-12 text-center text-sm text-slate-500">Belum ada transfer.</div>
        </div>

        <div v-if="transfers.links && transfers.links.length > 3" class="mt-4 flex justify-center gap-2">
          <template v-for="link in transfers.links" :key="link.label">
            <Link v-if="link.url" :href="link.url" preserve-state :class="['px-3 py-2 text-sm border rounded-lg', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50']" v-html="link.label" />
            <span v-else :class="['px-3 py-2 text-sm border rounded-lg text-slate-400', link.active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white border-slate-200']" v-html="link.label" />
          </template>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { reactive } from 'vue';

const props = defineProps({
  transfers: Object,
  flash: Object,
});

const deleteTransfer = (id) => {
  if (confirm('Hapus transfer ini?')) {
    router.delete(route('asset-transfers.destroy', id));
  }
};
</script>