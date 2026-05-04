<?php
$is_edit       = isset($laporan);
$kategori_list = $kategori_list ?? ['Polusi Udara', 'Sampah Liar', 'Banjir', 'Kerusakan Pohon', 'Lainnya'];
$status_list   = $status_list   ?? ['Pending', 'Diproses', 'Selesai'];
$action_url    = $is_edit ? site_url('laporan/update/' . $laporan->id) : site_url('laporan/store');
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<div class="max-w-2xl mx-auto">
  <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
      <h2 class="font-semibold text-gray-900">
        <?php echo $is_edit ? 'Edit Laporan' : 'Tambah Laporan Baru'; ?>
      </h2>
    </div>

    <!-- Satu form, satu tombol "Simpan" = CRUD + Upload sekaligus -->
    <?php echo form_open_multipart($action_url, ['class' => 'p-6 space-y-5']); ?>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Laporan</label>
        <input type="text" name="judul"
          value="<?php echo $is_edit ? htmlspecialchars($laporan->judul) : set_value('judul'); ?>"
          placeholder="Judul laporan" required
          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"/>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori</label>
        <select name="kategori"
          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
          <?php foreach ($kategori_list as $k): ?>
          <option value="<?php echo $k; ?>"
            <?php echo ($is_edit && $laporan->kategori === $k) ? 'selected' : ''; ?>>
            <?php echo $k; ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Lokasi</label>
        <input type="text" name="lokasi"
          value="<?php echo $is_edit ? htmlspecialchars($laporan->lokasi) : set_value('lokasi'); ?>"
          placeholder="Alamat / lokasi kejadian" required
          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"/>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
        <textarea name="deskripsi" rows="4" required
          placeholder="Jelaskan masalah lingkungan yang dilaporkan..."
          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 resize-none"
        ><?php echo $is_edit ? htmlspecialchars($laporan->deskripsi) : set_value('deskripsi'); ?></textarea>
      </div>

      <?php if ($is_edit): ?>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
        <select name="status"
          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-500">
          <?php foreach ($status_list as $s): ?>
          <option value="<?php echo $s; ?>" <?php echo ($laporan->status === $s) ? 'selected' : ''; ?>>
            <?php echo $s; ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>

      <!-- Upload Foto — bagian dari satu submit "Simpan" -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">
          <?php echo $is_edit ? 'Ganti Foto' : 'Foto Laporan'; ?>
          <span class="text-gray-400 font-normal">(opsional, JPG/PNG/WEBP maks 2MB)</span>
        </label>

        <?php if ($is_edit && $laporan->foto): ?>
        <div class="mb-3">
          <img src="<?php echo base_url('assets/uploads/' . $laporan->foto); ?>"
            class="max-h-36 rounded-lg border border-gray-200 object-cover" alt="foto saat ini"/>
          <p class="text-xs text-gray-400 mt-1">Foto saat ini — upload baru untuk mengganti</p>
        </div>
        <?php endif; ?>

        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-teal-400 transition cursor-pointer"
          onclick="document.getElementById('foto').click()">
          <input id="foto" name="foto" type="file" accept="image/*" class="hidden"
            onchange="previewFoto(this)"/>
          <img id="preview" src="#" alt="preview" class="hidden mx-auto mb-3 max-h-36 rounded-lg object-cover"/>
          <div id="upload_label">
            <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="text-sm text-gray-400">Klik untuk pilih foto</p>
          </div>
        </div>
      </div>

      <!-- Satu tombol "Simpan" = CRUD + Upload sekaligus -->
      <div class="flex gap-3 pt-2">
        <a href="<?php echo site_url('laporan'); ?>"
          class="flex-1 py-2.5 border border-gray-300 text-gray-700 rounded-lg text-sm font-medium text-center hover:bg-gray-50 transition">
          Batal
        </a>
        <button type="submit"
          class="flex-1 py-2.5 bg-teal-600 text-white rounded-lg text-sm font-semibold hover:bg-teal-700 transition shadow">
          <i class="fa-solid fa-floppy-disk"></i> Simpan
        </button>
      </div>

    <?php echo form_close(); ?>
  </div>
</div>

<script>
function previewFoto(input) {
  const preview = document.getElementById('preview');
  const label   = document.getElementById('upload_label');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      preview.src = e.target.result;
      preview.classList.remove('hidden');
      label.classList.add('hidden');
    };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>
