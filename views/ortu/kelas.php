<?php
$pdo = db(); $u = auth_user();
$class_id = (int)($_GET['id'] ?? 0);
if (!$class_id) { echo "<div class='text-red-600'>Parameter kelas tidak valid.</div>"; return; }

// Pastikan kelas ini terkait dengan anak dari akun ortu ini
$child = $pdo->prepare("
  SELECT s.* 
  FROM students s 
  JOIN enrollments e ON e.student_id = s.id 
  WHERE e.class_id = ? AND s.parent_user_id = ?
  LIMIT 1
");
$child->execute([$class_id, $u['id']]);
$child = $child->fetch();
if (!$child) { echo "<div class='text-red-600'>Kelas ini tidak terkait dengan akun Anda.</div>"; return; }

$class = $pdo->prepare("
  SELECT c.*, u.name AS teacher_name
  FROM classes c
  LEFT JOIN users u ON u.id = c.teacher_user_id
  WHERE c.id = ?
");
$class->execute([$class_id]);
$class = $class->fetch();
if (!$class) { echo "<div class='text-red-600'>Kelas tidak ditemukan.</div>"; return; }

// Daftar teman sekelas
$mates = $pdo->prepare("
  SELECT s.name, s.category
  FROM enrollments e
  JOIN students s ON s.id = e.student_id
  WHERE e.class_id = ?
  ORDER BY s.name
");
$mates->execute([$class_id]); $mates = $mates->fetchAll();

// Mapel kelas
$subjects = $pdo->prepare("SELECT id, name FROM subjects WHERE class_id=? ORDER BY name");
$subjects->execute([$class_id]); $subjects = $subjects->fetchAll();

// Absensi anak di kelas ini (30 terakhir)
$attendance = $pdo->prepare("
  SELECT date, status, note
  FROM attendance
  WHERE class_id = ? AND student_id = ?
  ORDER BY date DESC
  LIMIT 30
");
$attendance->execute([$class_id, $child['id']]); $attendance = $attendance->fetchAll();

// Nilai anak untuk mapel di kelas ini (50 terakhir)
$grades = $pdo->prepare("
  SELECT g.date, g.assessment_name, g.score, g.max_score, s.name AS subject_name
  FROM grades g
  JOIN subjects s ON s.id = g.subject_id
  WHERE s.class_id = ? AND g.student_id = ?
  ORDER BY g.date DESC, g.id DESC
  LIMIT 50
");
$grades->execute([$class_id, $child['id']]); $grades = $grades->fetchAll();
?>

<div class="space-y-6">
  <div class="bg-white border rounded-xl p-5">
    <div class="text-2xl font-bold mb-1"><?= e($class['name']) ?></div>
    <div class="text-sm text-slate-600">
      Kategori: <?= e(categories()[$class['category']]) ?> · Wali Kelas: <?= e($class['teacher_name'] ?? '-') ?>
    </div>
  </div>

  <div class="bg-white border rounded-xl p-5">
    <div class="text-lg font-semibold mb-2">Anak Anda</div>
    <div class="text-sm">Nama: <span class="font-medium"><?= e($child['name']) ?></span></div>
    <div class="text-sm text-slate-600">Kategori: <?= e(categories()[$child['category']]) ?></div>
  </div>

  <div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white border rounded-xl p-5">
      <div class="font-semibold mb-2">Teman Sekelas</div>
      <ul class="list-disc pl-5">
        <?php foreach($mates as $m): ?>
          <li><?= e($m['name']) ?> — <span class="text-slate-600"><?= e(categories()[$m['category']]) ?></span></li>
        <?php endforeach; if(!$mates) echo "<li>- Belum ada siswa -</li>"; ?>
      </ul>
    </div>

    <div class="bg-white border rounded-xl p-5">
      <div class="font-semibold mb-2">Mata Pelajaran</div>
      <ul class="list-disc pl-5">
        <?php foreach($subjects as $s): ?>
          <li><?= e($s['name']) ?></li>
        <?php endforeach; if(!$subjects) echo "<li>- Belum ada mapel -</li>"; ?>
      </ul>
    </div>
  </div>

  <div class="bg-white border rounded-xl p-5">
    <div class="font-semibold mb-2">Absensi Anak (30 terbaru)</div>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead><tr class="text-left border-b">
          <th class="py-2">Tanggal</th><th>Status</th><th>Catatan</th>
        </tr></thead>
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
    <div class="font-semibold mb-2">Nilai Anak</div>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead><tr class="text-left border-b">
          <th class="py-2">Tanggal</th><th>Mapel</th><th>Penilaian</th><th>Skor</th><th>Dari</th>
        </tr></thead>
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
