<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>GaiaCity – <?php echo isset($title) ? $title : 'App'; ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    * { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-gray-100 min-h-screen flex">

<!-- SIDEBAR -->
<aside class="w-64 bg-gray-900 text-white flex flex-col fixed h-full z-30 hidden md:flex">
  <div class="p-6 border-b border-gray-700">
    <div class="flex items-center gap-3">
      <div class="w-9 h-9 bg-teal-600 rounded-lg flex items-center justify-center">
        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
      </div>
      <span class="font-bold text-lg">GaiaCity</span>
    </div>
  </div>

  <nav class="flex-1 p-4 space-y-1">
    <a href="<?php echo base_url('index.php/dashboard'); ?>"
      class="flex items-center gap-3 px-4 py-2.5 rounded-lg <?php echo (isset($title) && $title=='Dashboard') ? 'bg-teal-600/20 text-teal-400' : 'text-gray-400 hover:bg-gray-800'; ?> text-sm font-medium transition">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
      </svg>
      Dashboard
    </a>
    <a href="<?php echo base_url('index.php/laporan'); ?>"
      class="flex items-center gap-3 px-4 py-2.5 rounded-lg <?php echo (isset($title) && strpos($title,'Laporan')!==FALSE) ? 'bg-teal-600/20 text-teal-400' : 'text-gray-400 hover:bg-gray-800'; ?> text-sm font-medium transition">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
      </svg>
      Laporan
    </a>
  </nav>

  <div class="p-4 border-t border-gray-700">
    <div class="flex items-center gap-3 mb-3">
      <div class="w-9 h-9 bg-teal-600 rounded-full flex items-center justify-center text-sm font-bold">
        <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
      </div>
      <div>
        <div class="text-sm font-medium text-white"><?php echo htmlspecialchars($user['name']); ?></div>
        <div class="text-xs text-gray-400 capitalize"><?php echo $user['role']; ?></div>
      </div>
    </div>
    <!-- Tombol Keluar -->
    <a href="<?php echo base_url('index.php/Auth/logout'); ?>"
      class="flex items-center gap-2 px-3 py-2 rounded-lg text-red-400 hover:bg-red-500/10 text-sm transition">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
      </svg>
      Keluar
    </a>
  </div>
</aside>

<!-- MAIN WRAPPER -->
<main class="flex-1 md:ml-64 min-h-screen flex flex-col">

  <!-- Topbar -->
  <header class="bg-white border-b border-gray-200 px-6 py-4 sticky top-0 z-20">
    <h1 class="text-lg font-bold text-gray-900"><?php echo isset($title) ? $title : ''; ?></h1>
    <p class="text-xs text-gray-400"><?php echo date('l, d F Y'); ?></p>
  </header>

  <div class="p-6 flex-1">

    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
    <div class="mb-4 px-5 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
      <?php echo $this->session->flashdata('success'); ?>
    </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
    <div class="mb-4 px-5 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
      <?php echo $this->session->flashdata('error'); ?>
    </div>
    <?php endif; ?>