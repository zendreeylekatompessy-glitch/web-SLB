<?php
$pdo = db(); $u = auth_user();
// List teacher's subjects
$subjects = $pdo->prepare("SELECT s.id, s.name, c.name as class_name, c.id as class_id
    FROM subjects s JOIN classes c ON c.id=s.class_id WHERE c.teacher_user_id=? ORDER BY s.id DESC");
$subjects->execute([$u['id']]); $subjects = $subjects->fetchAll();

$subject_id = (int)($_GET['subject_id'] ?? 0);
if ($subject_id) {
    // verify ownership
    $own = $pdo->prepare("SELECT s.id, c.id as class_id FROM subjects s JOIN classes c ON c.id=s.class_id WHERE s.id=? AND c.teacher_user_id=?");
    $own->execute([$subject_id,$u['id']]); $own = $own->fetch();
    if (!$own) { echo "<div class='text-red-600'>Mapel tidak valid.</div>"; return; }

    if (is_post()) {
        $assessment = trim($_POST['assessment_name'] ?? '');
        $date = $_POST['date'] ?: date('Y-m-d');
        $max_score = (float)($_POST['max_score'] ?? 100);
        foreach (($_POST['score'] ?? []) as $student_id => $score) {
            $stmt = $pdo->prepare("INSERT INTO grades(subject_id,student_id,assessment_name,score,max_score,date) VALUES(?,?,?,?,?,?)");
            $stmt->execute([$subject_id,(int)$student_id,$assessment,(float)$score,$max_score,$date]);
        }
        $_SESSION['flash'] = "Nilai tersimpan.";
        redirect("?r=guru/nilai&subject_id=".$subject_id);
    }

    $students = $pdo->prepare("SELECT s.id, s.name FROM enrollments e JOIN students s ON s.id=e.student_id WHERE e.class_id=? ORDER BY s.name");
    $students->execute([$own['class_id']]); $students = $students->fetchAll();
    ?>
    <div class="bg-white border rounded-xl p-5">
      <div class="font-semibold mb-3">Input Nilai — Mapel #<?= e($subject_id) ?></div>
      <form method="post">
        <label class="block text-sm mb-1">Nama Penilaian</label>
        <input name="assessment_name" class="border rounded p-2 w-full" required />
        <div class="grid md:grid-cols-3 gap-4 mt-3">
          <div>
            <label class="block text-sm mb-1">Tanggal</label>
            <input type="date" name="date" class="border rounded p-2 w-full" value="<?= e(date('Y-m-d')) ?>" />
          </div>
          <div>
            <label class="block text-sm mb-1">Skor Maksimum</label>
            <input type="number" name="max_score" step="0.01" value="100" class="border rounded p-2 w-full" />
          </div>
        </div>
        <div class="mt-4 overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead><tr class="text-left border-b"><th class="py-2">Siswa</th><th>Skor</th></tr></thead>
            <tbody>
              <?php foreach($students as $s): ?>
                <tr class="border-b">
                  <td class="py-2"><?= e($s['name']) ?></td>
                  <td><input type="number" step="0.01" name="score[<?= e($s['id']) ?>]" class="border rounded p-1 w-32" /></td>
                </tr>
              <?php endforeach; if(!$students) echo "<tr><td colspan='2' class='py-3 text-center text-slate-500'>Belum ada siswa</td></tr>"; ?>
            </tbody>
          </table>
        </div>
        <button class="mt-4 px-4 py-2 bg-orange-600 text-white rounded">Simpan Nilai</button>
      </form>
    </div>
    <?php
    return;
}
?>
<div class="bg-white border rounded-xl p-5">
  <div class="font-semibold mb-2">Pilih Mapel</div>
  <ul class="list-disc pl-5">
    <?php foreach($subjects as $s): ?>
      <li>
        <a class="text-orange-700 underline" href="?r=guru/nilai&subject_id=<?= e($s['id']) ?>">
          <?= e($s['name']) ?> (<?= e($s['class_name']) ?>)
        </a>
      </li>
    <?php endforeach; if(!$subjects) echo "<li>- Belum ada mapel -</li>"; ?>
  </ul>
</div>
