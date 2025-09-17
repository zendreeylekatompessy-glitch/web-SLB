<?php
$pdo = db();
if (is_post()) {
    $name = trim($_POST['name'] ?? '');
    $category = $_POST['category'] ?? 'tuna_rungu';
    $teacher_user_id = $_POST['teacher_user_id'] ?: null;
    if ($name) {
        $stmt = $pdo->prepare("INSERT INTO classes(name,category,teacher_user_id) VALUES(?,?,?)");
        $stmt->execute([$name,$category,$teacher_user_id]);
        $_SESSION['flash'] = "Kelas $name dibuat.";
        redirect('?r=admin/classes');
    }
}
$teachers = $pdo->query("SELECT id,name FROM users WHERE role='guru' ORDER BY name")->fetchAll();
$classes = $pdo->query("SELECT c.*, u.name as teacher_name FROM classes c LEFT JOIN users u ON u.id=c.teacher_user_id ORDER BY c.id DESC")->fetchAll();
?>
<div class="grid md:grid-cols-2 gap-8">
  <div class="bg-white border rounded-xl p-5">
    <h3 class="font-semibold mb-3">Tambah Kelas</h3>
    <form method="post">
      <label class="block text-sm mb-1">Nama Kelas</label>
      <input name="name" class="w-full border rounded p-2" required />
      <label class="block text-sm mt-3 mb-1">Kategori</label>
      <select name="category" class="w-full border rounded p-2">
        <?php foreach(categories() as $k=>$v): ?>
          <option value="<?= e($k) ?>"><?= e($v) ?></option>
        <?php endforeach; ?>
      </select>
      <label class="block text-sm mt-3 mb-1">Wali Kelas (Guru)</label>
      <select name="teacher_user_id" class="w-full border rounded p-2">
        <option value="">-- pilih --</option>
        <?php foreach($teachers as $t): ?>
          <option value="<?= e($t['id']) ?>"><?= e($t['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="mt-4 px-4 py-2 bg-orange-600 text-white rounded">Simpan</button>
    </form>
  </div>

  <div class="bg-white border rounded-xl p-5">
    <h3 class="font-semibold mb-3">Daftar Kelas</h3>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead><tr class="text-left border-b">
          <th class="py-2">ID</th><th>Nama</th><th>Kategori</th><th>Wali Kelas</th><th>Dibuat</th>
        </tr></thead>
        <tbody>
          <?php foreach($classes as $c): ?>
            <tr class="border-b">
              <td class="py-2"><?= e($c['id']) ?></td>
              <td><?= e($c['name']) ?></td>
              <td><?= e(categories()[$c['category']]) ?></td>
              <td><?= e($c['teacher_name'] ?? '-') ?></td>
              <td><?= e($c['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
