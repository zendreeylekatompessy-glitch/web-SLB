<?php
$pdo = db(); $u = auth_user();
$classes = $pdo->prepare("SELECT id, name FROM classes WHERE teacher_user_id=? ORDER BY name");
$classes->execute([$u['id']]);
$classes = $classes->fetchAll();
?>
<div class="grid md:grid-cols-2 gap-6">
  <div class="bg-white border rounded-xl p-5">
    <div class="text-lg font-semibold mb-2">Kelas Saya</div>
    <ul class="list-disc pl-5">
      <?php foreach($classes as $c): ?>
        <li><a class="text-orange-700 underline" href="?r=guru/kelas&id=<?= e($c['id']) ?>"><?= e($c['name']) ?></a></li>
      <?php endforeach; if(!$classes) echo "<li>- Belum ada kelas -</li>"; ?>
    </ul>
  </div>
  <div class="bg-white border rounded-xl p-5">
    <div class="text-lg font-semibold mb-2">Aksi Cepat</div>
    <div class="flex gap-3">
      <a class="px-4 py-2 bg-orange-600 text-white rounded" href="?r=guru/subjects">Mapel</a>
      <a class="px-4 py-2 bg-orange-600 text-white rounded" href="?r=guru/absensi">Absensi</a>
      <a class="px-4 py-2 bg-orange-600 text-white rounded" href="?r=guru/nilai">Nilai</a>
    </div>
  </div>
</div>
