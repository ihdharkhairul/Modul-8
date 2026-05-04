<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>GaiaCity –Z Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    * { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-teal-50 to-gray-100 flex items-center justify-center p-4">

<div class="w-full max-w-md">

  <!-- Logo -->
  <div class="text-center mb-8">
    <div class="w-14 h-14 bg-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
      <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
      </svg>
    </div>
    <h1 class="text-2xl font-bold text-gray-900">GaiaCity</h1>
    <p class="text-gray-500 text-sm mt-1">Sistem Pelaporan Lingkungan</p>
  </div>

  <!-- Card -->
  <div class="bg-white rounded-2xl shadow-xl p-8">
    <h2 class="text-xl font-bold text-gray-900 mb-6">Masuk ke Akun</h2>

    <?php if (!empty($error)): ?>
    <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm">
      <?php echo $error; ?>
    </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-600 rounded-lg text-sm">
      <?php echo $this->session->flashdata('success'); ?>
    </div>
    <?php endif; ?>

    <?php echo form_open('login', ['class' => 'space-y-5']); ?>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
        <input type="email" name="email" value="<?php echo set_value('email'); ?>"
          placeholder="email@contoh.com" required
          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"/>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
        <input type="password" name="password" placeholder="••••••••" required
          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-teal-500"/>
      </div>

      <button type="submit"
        class="w-full py-2.5 bg-teal-600 text-white rounded-lg font-semibold text-sm hover:bg-teal-700 transition shadow">
        Masuk
      </button>

    <?php echo form_close(); ?>

    <p class="text-center text-sm text-gray-500 mt-6">
      Belum punya akun?
      <a href="<?php echo site_url('register'); ?>" class="text-teal-600 font-medium hover:underline">Daftar</a>
    </p>
  </div>
</div>

</body>
</html>
