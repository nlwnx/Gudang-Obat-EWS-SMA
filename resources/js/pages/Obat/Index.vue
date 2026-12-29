<template>
  <div class="flex-1 w-full bg-slate-50 min-h-screen">
      
      <header class="w-full bg-white border-b border-slate-200 px-6 py-4 sticky top-0 z-50">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
          <div class="min-w-0">
            <h1 class="text-base font-bold text-slate-900 tracking-tight">Manajemen Inventori Obat</h1>
            <p class="text-xs text-slate-500 hidden sm:block">Kelola master data obat dan transaksi batch stok.</p>
          </div>

          <button 
            v-if = "userRole === 'admin'"
            @click="isFormVisible = !isFormVisible"
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-xs transition-all duration-200"
          >
            {{ isFormVisible ? 'Batal Tambah' : 'Tambahkan Obat Baru' }}
          </button>
        </div>
      </header>

      <div class="p-6 space-y-6 max-w-(--size-breakpoint-xl) mx-auto w-full">
        
        <div v-if="isFormVisible" class="w-full bg-white p-6 rounded-xl shadow-xs border border-slate-200 transition-all animate-in fade-in duration-200">
          <h2 class="text-sm font-bold text-slate-800 mb-4">Input Data Obat Baru</h2>
          
          <form @submit.prevent="submit" class="w-full grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Kode Obat</label>
              <input v-model="form.kode_obat" type="text" placeholder="Contoh: PCT-001" class="w-full text-sm border border-slate-300 rounded-lg p-2.5 focus:ring-1 focus:ring-blue-500 focus:outline-hidden" required />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Obat</label>
              <input v-model="form.nama_obat" type="text" placeholder="Contoh: Paracetamol" class="w-full text-sm border border-slate-300 rounded-lg p-2.5 focus:ring-1 focus:ring-blue-500 focus:outline-hidden" required />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Obat</label>
              <select v-model="form.jenis_obat" class="w-full text-sm border border-slate-300 rounded-lg p-2.5 focus:ring-1 focus:ring-blue-500 focus:outline-hidden" required>
                <option value="">-- Pilih Jenis --</option>
                <option value="Tablet">Tablet</option>
                <option value="Sirup">Sirup</option>
                <option value="Kapsul">Kapsul</option>
                <option value="Salep">Salep</option>
                <option value="Injeksi">Injeksi</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Satuan</label>
              <select v-model="form.satuan" class="w-full text-sm border border-slate-300 rounded-lg p-2.5 focus:ring-1 focus:ring-blue-500 focus:outline-hidden" required>
                <option value="">-- Pilih Satuan --</option>
                <option value="Tablet">Tablet</option>
                <option value="Strip">Strip</option>
                <option value="Botol">Botol</option>
                <option value="Pcs">Pcs</option>
                <option value="Box">Box</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Stok Minimal</label>
              <input v-model="form.stok_minimal" type="number" min="0" placeholder="10" class="w-full text-sm border border-slate-300 rounded-lg p-2.5 focus:ring-1 focus:ring-blue-500 focus:outline-hidden" required />
            </div>
            <div class="md:col-span-5 flex justify-end mt-2">
              <button type="submit" :disabled="form.processing" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg text-xs font-bold shadow-xs transition disabled:opacity-50">
                {{ form.processing ? 'Menyimpan...' : 'Simpan Ke Database' }}
              </button>
            </div>
          </form>
        </div>

        <div class="w-full bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
          <div class="p-4 border-b border-slate-100 bg-slate-50/50">
            <h2 class="text-sm font-bold text-slate-800">Daftar Inventori Obat</h2>
          </div>
          
          <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse table-auto min-w-[800px]">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase">
                  <th class="px-6 py-3.5">Kode Obat</th>
                  <th class="px-6 py-3.5">Nama Obat</th>
                  <th class="px-6 py-3.5">Jenis</th>
                  <th class="px-6 py-3.5">Satuan</th>
                  <th class="px-6 py-3.5 text-center">Stok Minimal</th>
                  <th class="px-6 py-3.5 text-center bg-slate-100/50">Total Stok Fisifk</th>
                  <th class="px-6 py-3.5 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                <tr v-for="obat in obats" :key="obat.id" class="hover:bg-slate-50/50 transition duration-150">
                  <td class="px-6 py-4 font-mono text-xs text-slate-600 font-bold">{{ obat.kode_obat }}</td>
                  <td class="px-6 py-4 font-medium text-slate-900">{{ obat.nama_obat }}</td>
                  <td class="px-6 py-4">
                    <span class="px-2.5 py-1 text-xs rounded-md bg-blue-50 text-blue-600 font-medium border border-blue-100">{{ obat.jenis_obat }}</span>
                  </td>
                  <td class="px-6 py-4 text-slate-500">{{ obat.satuan }}</td>
                  <td class="px-6 py-4 text-center text-slate-500">{{ obat.stok_minimal }}</td>
                  <td class="px-6 py-4 text-center font-bold bg-slate-50/30">
                    <span v-if="(obat.total_stok || 0) === 0" class="px-2 py-1 rounded-md text-xs bg-rose-100 text-rose-700 border border-rose-200">
                      Habis (0)
                    </span>
                    
                    <span v-else-if="(obat.total_stok || 0) <= obat.stok_minimal" class="px-2 py-1 rounded-md text-xs bg-amber-100 text-amber-700 border border-amber-200 animate-pulse">
                      {{ obat.total_stok }} (Kritis)
                    </span>
                    
                    <span v-else class="text-emerald-600">
                      {{ obat.total_stok }}
                    </span>
                  </td>
                  <td class="px-6 py-4 text-center">
                    <div class="flex items-center justify-center gap-2">
                      <template v-if="userRole === 'admin'">
                      <button type="button" @click="openBatchModal(obat)" class="bg-amber-500 hover:bg-amber-600 text-white text-xs px-3 py-2 font-bold rounded-lg shadow-xs transition">
                        + Tambah Batch
                      </button>
                      </template>
                      <button type="button" @click="openKeluarModal(obat)" class="bg-rose-500 hover:bg-rose-600 text-white text-xs px-3 py-2 font-bold rounded-lg shadow-xs transition">
                        - Pakai Obat
                      </button>
                      <template v-if = "userRole === 'admin'">
                        <button 
                        @click="openModalKelola(obat)"
                        class="inline-flex items-center rounded bg-amber-500 px-2 py-1 text-xs font-semibold text-white shadow-sm hover:bg-amber-400">
                        Ubah / Kelola Batch
                        </button>
                     </template> 
                    </div>
                  </td>
                </tr>
                <tr v-if="obats.length === 0">
                  <td colspan="7" class="px-6 py-12 text-center text-slate-400 text-sm">
                    Belum ada data obat di database.
                  </td>
                </tr>
              </tbody>
            </table>
            <div class="w-full bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden mt-8">
              <div class="p-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
                <div>
                  <h2 class="text-sm font-bold text-slate-800">Riwayat Mutasi & Aktivitas Stok</h2>
                  <p class="text-xs text-slate-500 mt-0.5">Log pencatatan otomatis aktivitas keluar masuk obat berdasarkan batch.</p>
                </div>
                <span class="px-2.5 py-1 text-xs rounded-full bg-slate-100 text-slate-600 font-semibold border font-mono">
                  Total Log: {{ mutasis.length }}
                </span>
              </div>
              
              <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse table-auto min-w-[800px]">
                  <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase">
                      <th class="px-6 py-3.5">Tanggal & Waktu</th>
                      <th class="px-6 py-3.5">Nama Obat</th>
                      <th class="px-6 py-3.5">No. Batch</th>
                      <th class="px-6 py-3.5 text-center">Jenis</th>
                      <th class="px-6 py-3.5 text-center">Jumlah</th>
                      <th class="px-6 py-3.5">Petugas (Aktor)</th>
                      <th class="px-6 py-3.5">Keterangan</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    <tr v-for="log in mutasis" :key="log.id" class="hover:bg-slate-50/50 transition duration-150">
                      <td class="px-6 py-4 text-xs font-medium text-slate-500 whitespace-nowrap">
                        {{ new Date(log.created_at).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }) }}
                      </td>
                      <td class="px-6 py-4 font-semibold text-slate-900">{{ log.nama_obat }}</td>
                      <td class="px-6 py-4 font-mono text-xs text-slate-600 font-bold">{{ log.batch_number }}</td>
                      <td class="px-6 py-4 text-center">
                        <span 
                          :class="log.jenis_mutasi === 'Masuk' 
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-100' 
                            : 'bg-rose-50 text-rose-700 border-rose-100'"
                          class="px-2.5 py-1 text-xs rounded-md font-bold border"
                        >
                          {{ log.jenis_mutasi }}
                        </span>
                      </td>
                      <td class="px-6 py-4 text-center font-bold font-mono" :class="log.jenis_mutasi === 'Masuk' ? 'text-emerald-600' : 'text-rose-600'">
                        {{ log.jenis_mutasi === 'Masuk' ? '+' : '-' }}{{ log.jumlah }}
                      </td>
                      <td class="px-6 py-4">
                        <div class="flex items-center gap-1.5">
                          <div class="w-6 h-6 rounded-full bg-slate-200 text-[10px] font-bold text-slate-600 flex items-center justify-center uppercase">
                            {{ log.nama_petugas?.substring(0, 2) }}
                          </div>
                          <span class="font-medium text-slate-800">{{ log.nama_petugas }}</span>
                        </div>
                      </td>
                      <td class="px-6 py-4 text-xs text-slate-500 max-w-[200px] truncate" :title="log.keterangan">
                        {{ log.keterangan || '-' }}
                      </td>
                    </tr>
                    <tr v-if="mutasis.length === 0">
                      <td colspan="7" class="px-6 py-12 text-center text-slate-400 text-sm">
                        Belum ada riwayat mutasi obat yang tercatat.
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <div v-if="isBatchModalOpen" class="fixed inset-0 z-[999] flex items-center justify-center p-4">
      <div class="fixed inset-0 bg-black/60 backdrop-blur-xs" @click="closeBatchModal"></div>
      <div class="relative w-full max-w-md bg-white rounded-xl shadow-xl border border-slate-200 p-6 z-10 text-left animate-in zoom-in-95 duration-200">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h3 class="text-base font-bold text-slate-900">Tambah Batch / Stok Masuk</h3>
            <p class="text-xs text-slate-500 mt-0.5">Obat: <span class="font-bold text-blue-600">{{ selectedObat?.nama_obat }}</span></p>
          </div>
          <button type="button" @click="closeBatchModal" class="text-slate-400 hover:text-slate-700 text-sm">✕</button>
        </div>
        <form @submit.prevent="submitBatch" class="space-y-4">
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor Batch / No. Faktur</label>
            <input v-model="formBatch.batch_number" type="text" placeholder="Contoh: BATCH-ABC123" class="w-full text-sm border border-slate-300 rounded-lg p-2.5 focus:ring-1 focus:ring-amber-500 focus:outline-hidden" required />
          </div>
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah Stok Masuk</label>
              <input v-model="formBatch.jumlah_stok" type="number" min="1" placeholder="100" class="w-full text-sm border border-slate-300 rounded-lg p-2.5 focus:ring-1 focus:ring-amber-500 focus:outline-hidden" required />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Kedaluwarsa</label>
              <input v-model="formBatch.expired_date" type="date" class="w-full text-sm border border-slate-300 rounded-lg p-2.5 focus:ring-1 focus:ring-amber-500 focus:outline-hidden" required />
            </div>
          </div>
          <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100 mt-4">
            <button type="button" @click="closeBatchModal" class="px-4 py-2 text-xs font-bold text-slate-500 hover:text-slate-700 bg-slate-100 rounded-lg transition">Kembali</button>
            <button type="submit" :disabled="formBatch.processing" class="px-4 py-2 text-xs font-bold text-white bg-amber-500 hover:bg-amber-600 disabled:opacity-50 rounded-lg shadow transition">
              {{ formBatch.processing ? 'Menyimpan...' : 'Simpan Stok' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <div v-if="isKeluarModalOpen" class="fixed inset-0 z-[999] flex items-center justify-center p-4">
      <div class="fixed inset-0 bg-black/60 backdrop-blur-xs" @click="closeKeluarModal"></div>
      <div class="relative w-full max-w-md bg-white rounded-xl shadow-xl border border-slate-200 p-6 z-10 text-left animate-in zoom-in-95 duration-200">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h3 class="text-base font-bold text-slate-900">Catat Obat Keluar / Digunakan</h3>
            <p class="text-xs text-slate-500 mt-0.5">Obat: <span class="font-bold text-rose-600">{{ selectedObat?.nama_obat }}</span></p>
          </div>
          <button type="button" @click="closeKeluarModal" class="text-slate-400 hover:text-slate-700 text-sm">✕</button>
        </div>
        
        <form @submit.prevent="submitKeluar" class="space-y-4">
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Jumlah Obat Keluar</label>
            <input v-model="formKeluar.jumlah_keluar" type="number" min="1" placeholder="Contoh: 10" class="w-full text-sm border border-slate-300 rounded-lg p-2.5 focus:ring-1 focus:ring-rose-500 focus:outline-hidden" required />
            <p class="text-[10px] text-slate-400 mt-1">Maksimal obat yang bisa keluar: {{ selectedObat?.total_stok || 0 }}</p>
            <p v-if="formKeluar.errors.jumlah_keluar" class="text-xs text-rose-600 font-medium mt-1">
              {{ formKeluar.errors.jumlah_keluar }}
            </p>
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Keterangan / Keperluan</label>
            <select v-model="formKeluar.keterangan" class="w-full text-sm border border-slate-300 rounded-lg p-2.5 focus:ring-1 focus:ring-rose-500 focus:outline-hidden" required>
              <option value="">-- Pilih Keperluan --</option>
              <option value="Resep Dokter">Resep Dokter / Pasien</option>
              <option value="Obat Rusak">Obat Rusak / Cacat</option>
              <option value="Expired">Pemusnahan Obat Expired</option>
            </select>
          </div>
          
          <div class="flex justify-end space-x-2 pt-4 border-t border-slate-100 mt-4">
            <button type="button" @click="closeKeluarModal" class="px-4 py-2 text-xs font-bold text-slate-500 hover:text-slate-700 bg-slate-100 rounded-lg transition">Kembali</button>
            <button type="submit" :disabled="formKeluar.processing || (selectedObat?.total_stok || 0) === 0" class="px-4 py-2 text-xs font-bold text-white bg-rose-500 hover:bg-rose-600 disabled:opacity-50 rounded-lg shadow transition">
              {{ formKeluar.processing ? 'Memproses...' : 'Potong Stok' }}
            </button>
            <button 
            @click="openModalMasuk(obat)
            "class="inline-flex items-center rounded bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700 shadow-xs hover:bg-emerald-100">
              + Tambah Batch 
            </button>
          </div>
        </form>
      </div>
    </div>

    <div v-if="isModalMasukOpen" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-500/75 transition-opacity"></div>

    <div class="fixed inset-0 z-10 overflow-y-auto">
      <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
          
          <form @submit.prevent="submitStokMasuk">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
              <h3 class="text-base font-semibold leading-6 text-slate-900" id="modal-title">
                Input Stok Masuk / Batch Baru
              </h3>
              <p class="text-sm text-slate-500 mb-4">Obat: <span class="font-semibold text-slate-700">{{ selectedObatForBatch?.nama_obat }}</span></p>

              <div class="space-y-4">
                <div>
                  <label class="block text-sm font-medium text-slate-700">Nomor Batch</label>
                  <input v-model="formMasuk.batch_number" type="text" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm border p-2" placeholder="Contoh: BATCH-ABC123">
                  <span v-if="formMasuk.errors.batch_number" class="text-xs text-rose-600">{{ formMasuk.errors.batch_number }}</span>
                </div>

                <div>
                  <label class="block text-sm font-medium text-slate-700">Jumlah Masuk</label>
                  <input v-model="formMasuk.jumlah_stok" type="number" min="1" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm border p-2">
                  <span v-if="formMasuk.errors.jumlah_stok" class="text-xs text-rose-600">{{ formMasuk.errors.jumlah_stok }}</span>
                </div>

                <div>
                  <label class="block text-sm font-medium text-slate-700">Tanggal Kadaluarsa (Expired)</label>
                  <input v-model="formMasuk.expired_date" type="date" required class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm border p-2">
                  <span v-if="formMasuk.errors.expired_date" class="text-xs text-rose-600">{{ formMasuk.errors.expired_date }}</span>
                </div>

                <div>
                  <label class="block text-sm font-medium text-slate-700">Keterangan</label>
                  <input v-model="formMasuk.keterangan" type="text" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm border p-2">
                  <span v-if="formMasuk.errors.keterangan" class="text-xs text-rose-600">{{ formMasuk.errors.keterangan }}</span>
                </div>
              </div>
            </div>

            <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
              <button :disabled="formMasuk.processing" type="submit" class="inline-flex w-full justify-center rounded-md bg-emerald-600 px-3 py-2 text-sm font-semibold text-white shadow-xs hover:bg-emerald-500 sm:ml-3 sm:w-auto disabled:opacity-50">
                {{ formMasuk.processing ? 'Menyimpan...' : 'Simpan Stok' }}
              </button>
              <button @click="isModalMasukOpen = false" type="button" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-slate-900 shadow-xs ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto">
                Batal
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>

  <div v-if="isModalKelolaOpen" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
  <div class="fixed inset-0 bg-slate-500/75 transition-opacity"></div>

  <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
    <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
      <div class="relative transform overflow-hidden rounded-lg bg-white px-4 pt-5 pb-4 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-4xl sm:p-6">
        
        <div class="flex items-center justify-between border-b pb-3 mb-4">
          <div>
            <h3 class="text-base font-semibold leading-6 text-slate-900" id="modal-title">
              Kelola Batch Obat
            </h3>
            <p class="text-sm text-indigo-600 font-medium">Obat: {{ selectedObatForBatch?.nama_obat }}</p>
          </div>
          <button @click="isModalKelolaOpen = false" class="text-slate-400 hover:text-slate-500">
            <span class="sr-only">Close</span>
            ✕
          </button>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-3 py-3 text-left text-xs font-semibold text-slate-500 uppercase">No. Batch / Faktur</th>
                <th class="px-3 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Stok</th>
                <th class="px-3 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Expired Date</th>
                <th class="px-3 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
              <tr v-for="batch in selectedObatForBatch?.batches" :key="batch.id">
                
                <td class="whitespace-nowrap px-3 py-3 text-sm text-slate-900">
                  <input v-if="isEditingBatchId === batch.id" v-model="formUpdateBatch.batch_number" type="text" class="border rounded p-1 text-sm w-full">
                  <span v-else>{{ batch.batch_number }}</span>
                </td>

                <td class="whitespace-nowrap px-3 py-3 text-sm text-slate-900">
                  <input v-if="isEditingBatchId === batch.id" v-model="formUpdateBatch.jumlah_stok" type="number" class="border rounded p-1 text-sm w-20">
                  <span v-else>{{ batch.jumlah_stok }}</span>
                </td>

                <td class="whitespace-nowrap px-3 py-3 text-sm text-slate-900">
                  <input v-if="isEditingBatchId === batch.id" v-model="formUpdateBatch.expired_date" type="date" class="border rounded p-1 text-sm">
                  <span v-else>{{ batch.expired_date }}</span>
                </td>

                <td class="whitespace-nowrap px-3 py-3 text-right text-sm font-medium space-x-2">
                  <template v-if="isEditingBatchId === batch.id">
                    <button @click="submitUpdateBatch(batch.id)" class="text-emerald-600 hover:text-emerald-900">Simpan</button>
                    <button @click="isEditingBatchId = null" class="text-slate-500 hover:text-slate-700">Batal</button>
                  </template>
                  
                  <template v-else>
                    <button 
                        @click="startEditBatch(batch)" 
                        class="inline-flex items-center rounded bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-700 shadow-sm ring-1 ring-inset ring-amber-600/20 hover:bg-amber-100">
                        Edit
                    </button>
                    <button 
                      @click="submitDeleteBatch(batch.id)" 
                      class="inline-flex items-center rounded bg-rose-50 px-2 py-1 text-xs font-semibold text-rose-700 shadow-sm ring-1 ring-inset ring-rose-600/20 hover:bg-rose-100">
                      Hapus
                    </button>
                  </template>
                </td>

              </tr>
              <tr v-if="!selectedObatForBatch?.batches || selectedObatForBatch.batches.length === 0">
                <td colspan="4" class="text-center py-4 text-sm text-slate-500">Belum ada batch untuk obat ini.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="mt-5 border-t pt-3 flex justify-end">
          <button @click="isModalKelolaOpen = false" class="rounded bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-200">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>
</div>
</template>

<script setup>
import { ref } from 'vue';
import { router, useForm, usePage } from '@inertiajs/vue3';

defineProps({
  obats: { type: Array, default: () => [] },
  mutasis: {type: Array, default: () => []}
});

const isFormVisible = ref(false);
const form = useForm({ kode_obat: '', nama_obat: '', jenis_obat: '', satuan: '', stok_minimal: 10 });

const submit = () => {
  form.post('/obat', {
    onSuccess: () => { form.reset(); isFormVisible.value = false; }
  });
};

const isBatchModalOpen = ref(false);
const selectedObat = ref(null);
const formBatch = useForm({ obat_id: '', batch_number: '', expired_date: '', jumlah_stok: '' });

const openBatchModal = (obat) => {
  formBatch.obat_id = obat.id;
  selectedObat.value = obat;
  isBatchModalOpen.value = true;
};

const closeBatchModal = () => {
  isBatchModalOpen.value = false;
  formBatch.reset();
  selectedObat.value = null;
};

const submitBatch = () => {
  formBatch.post('/obat-batch', {
    onSuccess: () => { closeBatchModal(); }
  });
};

// HANYA TAMBAH LOGIC INI DI SINI
const isKeluarModalOpen = ref(false);
const formKeluar = useForm({ obat_id: '', jumlah_keluar: '', keterangan: '' });

const openKeluarModal = (obat) => {
  formKeluar.obat_id = obat.id;
  selectedObat.value = obat;
  isKeluarModalOpen.value = true;
};

const closeKeluarModal = () => {
  isKeluarModalOpen.value = false;
  formKeluar.reset();
  selectedObat.value = null;
};

const submitKeluar = () => {
  formKeluar.post('/obat-keluar', {
    onSuccess: () => { closeKeluarModal(); }
  });
};

const isModalMasukOpen = ref(false);
const selectedObatMasuk = ref(null);

const formMasuk = useForm({
  obat_id: '',
  jumlah_masuk: '',
  batch_number: '',
  expired_date: '',
  keterangan : 'Penambahan Stok Masuk'
});

const openModalMasuk = (obat) => {
  selectedObatForBatch.value = obat;
  formMasuk.obat_id = obat.id;
  isModalMasukOpen.value = true;
};

const submitObatMasuk =() => {
  formMasuk.post(route('obat-masuk.store'), {
    onSuccess: () => { 
      isModalMasukOpen.value = false;
      formMasuk.reset();
    },
  });
};

const isModalKelolaOpen = ref(false);
const selectedObatForBatch = ref(null);
const isEditingBatchId = ref(null);

const formUpdateBatch = useForm({
  batch_number: '',
  jumlah_stok: 0,
  expired_date: ''
});

const openModalKelola =(obat) => {
  selectedObatForBatch.value = obat;
  isModalKelolaOpen.value = true;
  isEditingBatch.value = null;
};

const startEditBatch = (batch) => {
  // Menandai ID batch yang sedang aktif diedit
  isEditingBatchId.value = batch.id; 
  
  // Mengisi form update dengan data lama dari baris yang diklik
  formUpdateBatch.batch_number = batch.batch_number;
  formUpdateBatch.jumlah_stok = batch.jumlah_stok;
  formUpdateBatch.expired_date = batch.expired_date;
};

const submitDeleteBatch = (batchId) => {
  if (confirm('Yakin mau hapus batch ini? Semua riwayat mutasi terkait akan terhapus!')) {
    // 🚀 Ganti route('...') jadi string URL langsung: `/obat/batch/${batchId}`
    router.delete(`/obat/batch/${batchId}`, {
      onSuccess: () => {
        alert('Data berhasil dihapus!');
        router.reload({
          only: ['obats', 'mutasis'],
          onSuccess: (page) => {
            const updatedObat = page.props.obats.find(o => o.id === selectedObatForBatch.value.id);
            if (updatedObat) {
              selectedObatForBatch.value = updatedObat;
            }
          }
        });
      }
    });
  }
};

const submitUpdateBatch = (batchId) => {
  // Kita kirim datanya lewat router.put dengan data object terstruktur
  router.put(`/obat/batch/${batchId}`, {
    batch_number: formUpdateBatch.batch_number,
    jumlah_stok: Number(formUpdateBatch.jumlah_stok), // Paksa jadi angka/integer
    expired_date: formUpdateBatch.expired_date,
  }, {
    onSuccess: () => {
      isEditingBatchId.value = null; // Tutup mode edit
      alert('Data batch berhasil diperbarui!');
      
      // Ambil data segar dari server agar modal langsung terupdate otomatis
      router.reload({
        only: ['obats', 'mutasis'],
        onSuccess: (page) => {
          const updatedObat = page.props.obats.find(o => o.id === selectedObatForBatch.value.id);
          if (updatedObat) {
            selectedObatForBatch.value = updatedObat;
          }
        }
      });
    },
    onError: (errors) => {
      console.error('Error saat update batch:', errors);
      alert('Gagal memperbarui batch. Cek log server!');
    }
  });
};

const page = usePage();
const userRole = page.props.auth.user?.role;
</script>