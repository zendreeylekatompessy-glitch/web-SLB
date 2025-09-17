<?php
$pdo = db();
if (is_post()) {
    $class_id = (int)($_POST['class_id'] ?? 0);
    $student_id = (int)($_POST['student_id'] ?? 0);
    if ($class_id && $student_id) {
        $stmt = $pdo->prepare("INSERT IGNORE INTO enrollments(class_id,student_id) VALUES(?,?)");
        $stmt->execute([$class_id,$student_id]);
        $_SESSION['flash'] = "Siswa dimasukkan ke kelas.";
        redirect('?r=admin/enrollments');
    }
}
$classes = $pdo->query("SELECT id,name FROM classes ORDER BY name")->fetchAll();
$students = $pdo->query("SELECT id,name FROM students ORDER BY name")->fetchAll();
$list = $pdo->query("SELECT e.id, c.name as class_name, s.name as student_name FROM enrollments e JOIN classes c ON c.id=e.class_id JOIN students s ON s.id=e.student_id ORDER BY e.id DESC")->fetchAll();
?>
<div class="grid md:grid-cols-2 gap-8">
  <div class="bg-white border rounded-xl p-5">
    <h3 class="font-semibold mb-3">Tambah Enrollment</h3>
    <form method="post">
      <label class="block text-sm mb-1">Kelas</label>
      <select name="class_id" class="w-full border rounded p-2">
        <?php foreach($classes as $c): ?>
          <option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <label class="block text-sm mt-3 mb-1">Siswa</label>
      <select name="student_id" class="w-full border rounded p-2">
        <?php foreach($students as $s): ?>
          <option value="<?= e($s['id']) ?>"><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="mt-4 px-4 py-2 bg-orange-600 text-white rounded">Simpan</button>
    </form>
  </div>

  <div class="bg-white border rounded-xl p-5">
    <h3 class="font-semibold mb-3">Daftar Enrollment</h3>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead><tr class="text-left border-b">
          <th class="py-2">ID</th><th>Kelas</th><th>Siswa</th>
        </tr></thead>
        <tbody>
          <?php foreach($list as $row): ?>
            <tr class="border-b">
              <td class="py-2"><?= e($row['id']) ?></td>
              <td><?= e($row['class_name']) ?></td>
              <td><?= e($row['student_name']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
