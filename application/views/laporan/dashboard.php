<?php
// Warna status
$status_color = ['Pending' => 'amber', 'Diproses' => 'blue', 'Selesai' => 'green'];
?>

<!-- Stats Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
  <?php foreach ([
    ['label' => 'Total',    'val' => $stats['total']    ?? 0, 'color' => 'teal'],
    ['label' => 'Pending',  'val' => $stats['pending']  ?? 0, 'color' => 'amber'],
    ['label' => 'Diproses', 'val' => $stats['diproses'] ?? 0, 'color' => 'blue'],
    ['label' => 'Selesai',  'val' => $stats['selesai']  ?? 0, 'color' => 'green'],
  ] as $card): ?>
  <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100 text-center">
    <div class="text-2xl font-bold text-<?php echo $card['color']; ?>-600"><?php echo $card['val']; ?></div>
    <div class="text-xs text-gray-500 mt-1"><?php echo $card['label']; ?></div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Laporan Terbaru -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
  <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
    <h2 class="font-semibold text-gray-900">Laporan Terbaru</h2>
    <a href="<?php echo site_url('laporan'); ?>"
      class="text-sm text-teal-600 hover:underline">Lihat semua →</a>
  </div>

  <?php if (empty($recent)): ?>
  <div class="py-12 text-center text-gray-400">
    <p>Belum ada laporan</p>
    <a href="<?php echo site_url('laporan/create'); ?>"
      class="mt-3 inline-block px-4 py-2 bg-teal-600 text-white rounded-lg text-sm">
      Buat Laporan
    </a>
  </div>
  <?php else: ?>
  <div class="overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
        <tr>
          <th class="px-4 py-3 text-left">Judul</th>
          <th class="px-4 py-3 text-left">Kategori</th>
          <th class="px-4 py-3 text-left">Lokasi</th>
          <th class="px-4 py-3 text-left">Status</th>
          <th class="px-4 py-3 text-left">Tanggal</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        <?php foreach ($recent as $row): ?>
        <?php $sc = $status_color[$row->status] ?? 'gray'; ?>
        <tr class="hover:bg-gray-50">
          <td class="px-4 py-3 font-medium text-gray-900"><?php echo htmlspecialchars($row->judul); ?></td>
          <td class="px-4 py-3">
            <span class="px-2 py-1 bg-teal-50 text-teal-700 rounded-full text-xs"><?php echo $row->kategori; ?></span>
          </td>
          <td class="px-4 py-3 text-gray-600"><?php echo htmlspecialchars($row->lokasi); ?></td>
          <td class="px-4 py-3">
            <span class="px-2 py-1 bg-<?php echo $sc; ?>-50 text-<?php echo $sc; ?>-700 rounded-full text-xs font-semibold">
              <?php echo $row->status; ?>
            </span>
          </td>
          <td class="px-4 py-3 text-gray-500"><?php echo date('d M Y', strtotime($row->created_at)); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
