<?php
$pdo = db(); $u = auth_user();
$classes = $pdo->prepare("SELECT id,name FROM classes WHERE teacher_user_id=? ORDER BY name");
$classes->execute([$u['id']]); $classes = $classes->fetchAll();

if (is_post()) {
    $class_id = (int)($_POST['class_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($class_id && $name) {
        $stmt = $pdo->prepare("INSERT INTO subjects(class_id,name,description) VALUES(?,?,?)");
        $stmt->execute([$class_id,$name,$desc ?: null]);
        $_SESSION['flash'] = "Mapel dibuat.";
        redirect('?r=guru/subjects');
    }
}
$list = $pdo->prepare("SELECT s.id, s.name, c.name as class_name FROM subjects s JOIN classes c ON c.id=s.class_id WHERE c.teacher_user_id=? ORDER BY s.id DESC");
$list->execute([$u['id']]); $list = $list->fetchAll();
?>
<div class="grid md:grid-cols-2 gap-8">
  <div class="bg-white border rounded-xl p-5">
    <h3 class="font-semibold mb-3">Tambah Mapel</h3>
    <form method="post">
      <label class="block text-sm mb-1">Kelas</label>
      <select name="class_id" class="w-full border rounded p-2" required>
        <?php foreach($classes as $c): ?>
          <option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <label class="block text-sm mt-3 mb-1">Nama Mapel</label>
      <input name="name" class="w-full border rounded p-2" required />
      <label class="block text-sm mt-3 mb-1">Deskripsi</label>
      <textarea name="description" class="w-full border rounded p-2" rows="3"></textarea>
      <button class="mt-4 px-4 py-2 bg-orange-600 text-white rounded">Simpan</button>
    </form>
  </div>
  <div class="bg-white border rounded-xl p-5">
    <h3 class="font-semibold mb-3">Daftar Mapel</h3>
    <ul class="list-disc pl-5">
      <?php foreach($list as $row): ?>
        <li><?= e($row['name']) ?> — <span class="text-slate-600"><?= e($row['class_name']) ?></span></li>
      <?php endforeach; if(!$list) echo "<li>- Belum ada -</li>"; ?>
    </ul>
  </div>
</div>
