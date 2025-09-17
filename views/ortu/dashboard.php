<?php
$pdo = db(); $u = auth_user();
$child = $pdo->prepare("SELECT * FROM students WHERE parent_user_id=? ORDER BY id DESC LIMIT 1");
$child->execute([$u['id']]); $child = $child->fetch();
if (!$child) { echo "<div class='bg-white border p-5 rounded-xl'>Belum ada data siswa terhubung ke akun Anda.</div>"; return; }
$en = $pdo->prepare("SELECT c.* FROM enrollments e JOIN classes c ON c.id=e.class_id WHERE e.student_id=?");
$en->execute([$child['id']]); $classes = $en->fetchAll();

$att = $pdo->prepare("SELECT * FROM attendance WHERE student_id=? ORDER BY date DESC LIMIT 30");
$att->execute([$child['id']]); $attendance = $att->fetchAll();

$gr = $pdo->prepare("SELECT g.*, s.name AS subject_name FROM grades g JOIN subjects s ON s.id=g.subject_id WHERE g.student_id=? ORDER BY g.date DESC LIMIT 50");
$gr->execute([$child['id']]); $grades = $gr->fetchAll();
?>
<div class="space-y-6">
  <div class="bg-white border rounded-xl p-5">
    <div class="text-lg font-semibold">Anak: <?= e($child['name']) ?></div>
    <div class="text-sm text-slate-600">Kategori: <?= e(categories()[$child['category']]) ?></div>
  </div>

  <div class="bg-white border rounded-xl p-5">
    <div class="font-semibold mb-2">Kelas</div>
    <ul class="list-disc pl-5">
      <?php foreach($classes as $c): ?>
        <li><?= e($c['name']) ?> — <span class="text-slate-600"><?= e(categories()[$c['category']]) ?></span></li>
      <?php endforeach; if(!$classes) echo "<li>- Belum ada kelas -</li>"; ?>
    </ul>
  </div>

  <div class="bg-white border rounded-xl p-5">
    <div class="font-semibold mb-2">Absensi (30 hari terakhir)</div>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead><tr class="text-left border-b"><th class="py-2">Tanggal</th><th>Status</th><th>Catatan</th></tr></thead>
        <tbody>
          <?php foreach($attendance as $a): ?>
            <tr class="border-b">
              <td class="py-2"><?= e($a['date']) ?></td>
              <td><?= e($a['status']) ?></td>
              <td><?= e($a['note']) ?></td>
            </tr>
          <?php endforeach; if(!$attendance) echo "<tr><td colspan='3' class='py-3 text-center text-slate-500'>Belum ada data</td></tr>"; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="bg-white border rounded-xl p-5">
    <div class="font-semibold mb-2">Nilai</div>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead><tr class="text-left border-b"><th class="py-2">Tanggal</th><th>Mapel</th><th>Penilaian</th><th>Skor</th><th>Dari</th></tr></thead>
        <tbody>
          <?php foreach($grades as $g): ?>
            <tr class="border-b">
              <td class="py-2"><?= e($g['date']) ?></td>
              <td><?= e($g['subject_name']) ?></td>
              <td><?= e($g['assessment_name']) ?></td>
              <td><?= e($g['score']) ?></td>
              <td><?= e($g['max_score']) ?></td>
            </tr>
          <?php endforeach; if(!$grades) echo "<tr><td colspan='5' class='py-3 text-center text-slate-500'>Belum ada data</td></tr>"; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
