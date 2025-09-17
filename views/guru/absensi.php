<?php
$pdo = db(); $u = auth_user();
$classes = $pdo->prepare("SELECT id,name FROM classes WHERE teacher_user_id=? ORDER BY name");
$classes->execute([$u['id']]); $classes = $classes->fetchAll();

$class_id = (int)($_GET['class_id'] ?? 0);
if ($class_id) {
    // verify ownership
    $own = $pdo->prepare("SELECT id FROM classes WHERE id=? AND teacher_user_id=?");
    $own->execute([$class_id,$u['id']]);
    if (!$own->fetch()) { echo "<div class='text-red-600'>Kelas tidak valid.</div>"; return; }

    if (is_post()) {
        $date = $_POST['date'] ?: date('Y-m-d');
        foreach (($_POST['status'] ?? []) as $student_id => $status) {
            $stmt = $pdo->prepare("INSERT INTO attendance(class_id,student_id,date,status) VALUES(?,?,?,?)
              ON DUPLICATE KEY UPDATE status=VALUES(status)");
            $stmt->execute([$class_id,(int)$student_id,$date,$status]);
        }
        $_SESSION['flash'] = "Absensi tersimpan.";
        redirect("?r=guru/absensi&class_id=".$class_id);
    }

    $students = $pdo->prepare("SELECT s.id, s.name FROM enrollments e JOIN students s ON s.id=e.student_id WHERE e.class_id=? ORDER BY s.name");
    $students->execute([$class_id]); $students = $students->fetchAll();
    ?>
    <div class="bg-white border rounded-xl p-5">
      <div class="font-semibold mb-3">Absensi — Kelas #<?= e($class_id) ?></div>
      <form method="post">
        <label class="block text-sm mb-1">Tanggal</label>
        <input type="date" name="date" class="border rounded p-2" value="<?= e($_GET['date'] ?? date('Y-m-d')) ?>" />
        <div class="mt-4 overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead><tr class="text-left border-b"><th class="py-2">Siswa</th><th>Status (H/S/I/A)</th></tr></thead>
            <tbody>
              <?php foreach($students as $s): ?>
                <tr class="border-b">
                  <td class="py-2"><?= e($s['name']) ?></td>
                  <td>
                    <select name="status[<?= e($s['id']) ?>]" class="border rounded p-1">
                      <option value="H">Hadir</option>
                      <option value="S">Sakit</option>
                      <option value="I">Izin</option>
                      <option value="A">Alpa</option>
                    </select>
                  </td>
                </tr>
              <?php endforeach; if(!$students) echo "<tr><td colspan='2' class='py-3 text-center text-slate-500'>Belum ada siswa</td></tr>"; ?>
            </tbody>
          </table>
        </div>
        <button class="mt-4 px-4 py-2 bg-orange-600 text-white rounded">Simpan Absensi</button>
      </form>
    </div>
    <?php
    return;
}
?>
<div class="bg-white border rounded-xl p-5">
  <div class="font-semibold mb-2">Pilih Kelas</div>
  <ul class="list-disc pl-5">
    <?php foreach($classes as $c): ?>
      <li><a class="text-orange-700 underline" href="?r=guru/absensi&class_id=<?= e($c['id']) ?>"><?= e($c['name']) ?></a></li>
    <?php endforeach; if(!$classes) echo "<li>- Belum ada kelas -</li>"; ?>
  </ul>
</div>
