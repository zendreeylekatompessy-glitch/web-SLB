<?php
$pdo = db(); session_start_safe(); $u = auth_user();
$category = $_GET['category'] ?? null;
$cats = categories();

if (!$category || !isset($cats[$category])): ?>
  <h2 class="text-2xl font-bold mb-4">Program Kelas</h2>
  <div class="grid md:grid-cols-3 gap-6">
    <?php foreach ($cats as $key=>$label): ?>
      <a href="?r=kelas&category=<?= e($key) ?>" class="block bg-white rounded-xl border p-5 focus-ring hover:bg-slate-50" aria-label="Lihat kelas kategori <?= e($label) ?>">
        <div class="text-xl font-semibold text-orange-700"><?= e($label) ?></div>
        <p class="text-sm text-slate-600 mt-2">
          Program untuk kategori <?= e($label) ?> dengan pendekatan individual dan dukungan profesional.
        </p>
        <div class="mt-4 inline-flex items-center text-orange-700 font-medium">
          Lihat kelas <span class="ml-2">→</span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
<?php else:
  // List classes by chosen category
  $stmt = $pdo->prepare("
    SELECT c.*, u.name AS teacher_name
    FROM classes c
    LEFT JOIN users u ON u.id = c.teacher_user_id
    WHERE c.category = ?
    ORDER BY c.name
  ");
  $stmt->execute([$category]);
  $classes = $stmt->fetchAll();

  // For parent: get child's id
  $child = null;
  if ($u && $u['role']==='ortu') {
      $q = $pdo->prepare("SELECT id FROM students WHERE parent_user_id=? ORDER BY id DESC LIMIT 1");
      $q->execute([$u['id']]);
      $child = $q->fetch();
  }
  ?>
  <div class="flex items-center justify-between mb-4">
    <h2 class="text-2xl font-bold">Kelas — <?= e($cats[$category]) ?></h2>
    <a href="?r=kelas" class="text-sm text-slate-600 hover:text-slate-800">← Semua Kategori</a>
  </div>
  <div class="space-y-4">
    <?php if(!$classes): ?>
      <div class="bg-white border rounded-xl p-5 text-slate-600">Belum ada kelas untuk kategori ini.</div>
    <?php endif; ?>
    <?php foreach($classes as $c): ?>
      <div class="bg-white border rounded-xl p-5 flex items-start justify-between gap-4">
        <div>
          <div class="text-lg font-semibold"><?= e($c['name']) ?></div>
          <div class="text-sm text-slate-600">
            Wali Kelas: <?= e($c['teacher_name'] ?? '-') ?> · Dibuat: <?= e($c['created_at']) ?>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <?php if($u && $u['role']==='guru' && (int)$u['id'] === (int)$c['teacher_user_id']): ?>
            <a class="px-3 py-2 rounded bg-orange-600 text-white hover:bg-orange-500" href="?r=guru/kelas&id=<?= e($c['id']) ?>">Masuk Kelas</a>
            <a class="px-3 py-2 rounded border hover:bg-slate-50" href="?r=guru/absensi&class_id=<?= e($c['id']) ?>">Absensi</a>
          <?php elseif($u && $u['role']==='ortu' && $child): 
              // check enrollment
              $en = $pdo->prepare("SELECT 1 FROM enrollments WHERE class_id=? AND student_id=? LIMIT 1");
              $en->execute([$c['id'], $child['id']]);
              if ($en->fetch()): ?>
                <a class="px-3 py-2 rounded bg-orange-600 text-white hover:bg-orange-500" href="?r=ortu/kelas&id=<?= e($c['id']) ?>">Lihat Kelas Anak</a>
              <?php else: ?>
                <span class="text-sm text-slate-500">Bukan kelas anak Anda</span>
              <?php endif; ?>
          <?php else: ?>
            <span class="text-sm text-slate-500">Masuk untuk aksi</span>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
