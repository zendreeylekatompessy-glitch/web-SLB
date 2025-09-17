<?php require_once __DIR__.'/../helpers.php'; session_start_safe(); $user = auth_user(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(APP_NAME) ?></title>
  <?php tailwind_cdn(); ?>
  <style>
    .focus-ring:focus { outline: 3px solid #fb923c; outline-offset: 2px; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800">
  <header class="bg-white border-b">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="./" class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-orange-500 flex items-center justify-center text-white font-bold">SLB</div>
        <div>
          <div class="text-lg font-bold"><?= e(APP_NAME) ?></div>
          <div class="text-xs text-slate-500">Sekolah Ramah Disabilitas</div>
        </div>
      </a>
      <nav class="flex items-center gap-6">
        <a class="<?= nav_active('home') ?>" href="?r=home">Home</a>
        <a class="<?= nav_active('kelas') ?>" href="?r=kelas">Kelas</a>
        <?php if(!$user): ?>
          <a class="<?= nav_active('auth/login') ?>" href="?r=auth/login">Login</a>
        <?php else: ?>
          <?php if($user['role']==='admin'): ?>
            <a class="<?= nav_active('admin/dashboard') ?>" href="?r=admin/dashboard">Admin</a>
          <?php elseif($user['role']==='guru'): ?>
            <a class="<?= nav_active('guru/dashboard') ?>" href="?r=guru/dashboard">Guru</a>
          <?php else: ?>
            <a class="<?= nav_active('ortu/dashboard') ?>" href="?r=ortu/dashboard">Orang Tua</a>
          <?php endif; ?>
          <a class="text-slate-700" href="?r=auth/logout">Logout</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main class="min-h-[70vh]">
    <div class="max-w-6xl mx-auto px-4 py-6">
      <?php if (!empty($flash = $_SESSION['flash'] ?? null)): ?>
        <div class="mb-4 p-3 rounded bg-green-50 border border-green-200 text-green-700">
          <?= e($flash) ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
      <?php endif; ?>
      <?php require $view; ?>
    </div>
  </main>

  <footer class="bg-slate-900 text-slate-200">
    <div class="max-w-6xl mx-auto px-4 py-10 grid md:grid-cols-3 gap-8">
      <div>
        <div class="text-xl font-bold mb-2"><?= e(APP_NAME) ?></div>
        <p class="text-sm opacity-80">Menciptakan lingkungan belajar inklusif dan ramah disabilitas.</p>
      </div>
      <div>
        <div class="font-semibold mb-2">Kontak</div>
        <ul class="text-sm opacity-90">
          <li>Email: slb.abcd_leleani02@yahoo.co.id</li>
          <li>Alamat: Latuhalat</li>
        </ul>
      </div>
      <div>
        <div class="font-semibold mb-2">Aksesibilitas</div>
        <p class="text-sm opacity-80">Gunakan tombol <kbd>Tab</kbd> untuk navigasi. Kontras tinggi, font besar, dan ARIA label disediakan.</p>
      </div>
    </div>
    <div class="border-t border-slate-700/50 text-center text-xs py-3 opacity-70">
      © <?= date('Y') ?> <?= e(APP_NAME) ?>. All rights reserved.
    </div>
  </footer>
</body>
</html>
