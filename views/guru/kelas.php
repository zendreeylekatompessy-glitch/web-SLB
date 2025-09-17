<?php
$pdo = db(); $u = auth_user();
$id = (int)($_GET['id'] ?? 0);
$c = $pdo->prepare("SELECT * FROM classes WHERE id=? AND teacher_user_id=?");
$c->execute([$id, $u['id']]);
$class = $c->fetch();
if (!$class) { echo "<div class='text-red-600'>Kelas tidak ditemukan.</div>"; return; }
$students = $pdo->prepare("SELECT s.* FROM enrollments e JOIN students s ON s.id=e.student_id WHERE e.class_id=? ORDER BY s.name");
$students->execute([$id]); $students = $students->fetchAll();
?>
<h2 class="text-2xl font-bold mb-2"><?= e($class['name']) ?></h2>
<div class="text-sm text-slate-600 mb-4">Kategori: <?= e(categories()[$class['category']]) ?></div>

<div class="bg-white border rounded-xl p-5">
  <div class="font-semibold mb-2">Siswa</div>
  <ul class="list-disc pl-5">
    <?php foreach($students as $s): ?>
      <li><?= e($s['name']) ?> (<?= e(categories()[$s['category']]) ?>)</li>
    <?php endforeach; if(!$students) echo "<li>- Belum ada siswa -</li>"; ?>
  </ul>
</div>
