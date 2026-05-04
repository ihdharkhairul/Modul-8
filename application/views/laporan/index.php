<?php
$status_color = ['Pending' => 'amber', 'Diproses' => 'blue', 'Selesai' => 'green'];
?>

<!-- Toolbar -->
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
  <a href="<?php echo site_url('laporan/create'); ?>"
    class="flex items-center gap-2 px-4 py-2 bg-teal-600 text-white rounded-lg text-sm font-medium hover:bg-teal-700 transition shadow">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
    </svg>
    Tambah Laporan
  </a>

  <!-- Search & Filter -->
  <?php echo form_open('laporan', ['method' => 'GET', 'class' => 'flex flex-wrap gap-2']); ?>
    <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
      placeholder="Cari judul / lokasi..."
      class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"/>
    <select name="kategori"
      class="px-4 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
      <option value="">Semua Kategori</option>
      <?php foreach ($kategori_list as $k): ?>
      <option value="<?php echo $k; ?>" <?php echo ($filter_kat === $k) ? 'selected' : ''; ?>><?php echo $k; ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="px-4 py-2 bg-gray-700 text-white rounded-lg text-sm hover:bg-gray-800 transition">Cari</button>
    <?php if ($search || $filter_kat): ?>
    <a href="<?php echo site_url('laporan'); ?>" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 transition">Reset</a>
    <?php endif; ?>
  <?php echo form_close(); ?>
</div>

<!-- Tabel -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
  <div class="px-6 py-4 border-b border-gray-100">
    <h2 class="font-semibold text-gray-900">
      Daftar Laporan
      <span class="text-xs text-gray-400 font-normal ml-1">(<?php echo count($laporan); ?> data)</span>
    </h2>
  </div>

  <?php if (empty($laporan)): ?>
  <div class="py-16 text-center text-gray-400">
    <p class="font-medium">Belum ada laporan</p>
    <p class="text-sm mt-1">Klik "Tambah Laporan" untuk membuat laporan baru</p>
  </div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
        <tr>
          <th class="px-4 py-3 text-left">#</th>
          <th class="px-4 py-3 text-left">Foto</th>
          <th class="px-4 py-3 text-left">Judul</th>
          <th class="px-4 py-3 text-left">Kategori</th>
          <th class="px-4 py-3 text-left">Lokasi</th>
          <?php if ($user['role'] !== 'citizen'): ?>
          <th class="px-4 py-3 text-left">Pelapor</th>
          <?php endif; ?>
          <th class="px-4 py-3 text-left">Status</th>
          <th class="px-4 py-3 text-left">Tanggal</th>
          <th class="px-4 py-3 text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php foreach ($laporan as $i => $row): ?>
        <?php $sc = $status_color[$row->status] ?? 'gray'; ?>
        <tr class="hover:bg-gray-50 transition">
          <td class="px-4 py-3 text-gray-400"><?php echo $i + 1; ?></td>
          <td class="px-4 py-3">
            <?php if ($row->foto): ?>
            <img src="<?php echo base_url('assets/uploads/' . $row->foto); ?>"
              class="w-12 h-12 object-cover rounded-lg border border-gray-200 cursor-pointer"
              onclick="this.requestFullscreen()" alt="foto"/>
            <?php else: ?>
            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
              <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
              </svg>
            </div>
            <?php endif; ?>
          </td>
          <td class="px-4 py-3 font-medium text-gray-900 max-w-[150px] truncate"><?php echo htmlspecialchars($row->judul); ?></td>
          <td class="px-4 py-3">
            <span class="px-2 py-1 bg-teal-50 text-teal-700 rounded-full text-xs"><?php echo $row->kategori; ?></span>
          </td>
          <td class="px-4 py-3 text-gray-600"><?php echo htmlspecialchars($row->lokasi); ?></td>
          <?php if ($user['role'] !== 'citizen'): ?>
          <td class="px-4 py-3 text-gray-600"><?php echo htmlspecialchars($row->pelapor); ?></td>
          <?php endif; ?>
          <td class="px-4 py-3">
            <span class="px-2 py-1 bg-<?php echo $sc; ?>-50 text-<?php echo $sc; ?>-700 rounded-full text-xs font-semibold">
              <?php echo $row->status; ?>
            </span>
          </td>
          <td class="px-4 py-3 text-gray-500 whitespace-nowrap"><?php echo date('d M Y', strtotime($row->created_at)); ?></td>
          <td class="px-4 py-3">
            <div class="flex items-center justify-center gap-1">
              <a href="<?php echo site_url('laporan/edit/' . $row->id); ?>"
                class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100" title="Edit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
              </a>
              <a href="<?php echo site_url('laporan/delete/' . $row->id); ?>"
                onclick="return confirm('Hapus laporan ini?')"
                class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100" title="Hapus">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
