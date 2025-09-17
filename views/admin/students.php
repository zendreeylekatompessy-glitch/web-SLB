<?php
$pdo = db();
if (is_post()) {
    $name = trim($_POST['name'] ?? '');
    $category = $_POST['category'] ?? 'tuna_rungu';
    $parent_user_id = $_POST['parent_user_id'] ?: null;
    if ($name) {
        $stmt = $pdo->prepare("INSERT INTO students(name,category,parent_user_id) VALUES(?,?,?)");
        $stmt->execute([$name,$category,$parent_user_id]);
        $_SESSION['flash'] = "Siswa $name dibuat.";
        redirect('?r=admin/students');
    }
}
$parents = $pdo->query("SELECT id,name FROM users WHERE role='ortu' ORDER BY name")->fetchAll();
$students = $pdo->query("SELECT s.*, u.name as parent_name FROM students s LEFT JOIN users u ON u.id=s.parent_user_id ORDER BY s.id DESC")->fetchAll();
?>
<div class="grid md:grid-cols-2 gap-8">
  <div class="bg-white border rounded-xl p-5">
    <h3 class="font-semibold mb-3">Tambah Siswa</h3>
    <form method="post">
      <label class="block text-sm mb-1">Nama Siswa</label>
      <input name="name" class="w-full border rounded p-2" required />
      <label class="block text-sm mt-3 mb-1">Kategori</label>
      <select name="category" class="w-full border rounded p-2">
        <?php foreach(categories() as $k=>$v): ?>
          <option value="<?= e($k) ?>"><?= e($v) ?></option>
        <?php endforeach; ?>
      </select>
      <label class="block text-sm mt-3 mb-1">Orang Tua</label>
      <select name="parent_user_id" class="w-full border rounded p-2">
        <option value="">-- pilih --</option>
        <?php foreach($parents as $p): ?>
          <option value="<?= e($p['id']) ?>"><?= e($p['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <button class="mt-4 px-4 py-2 bg-orange-600 text-white rounded">Simpan</button>
    </form>
  </div>

  <div class="bg-white border rounded-xl p-5">
    <h3 class="font-semibold mb-3">Daftar Siswa</h3>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead><tr class="text-left border-b">
          <th class="py-2">ID</th><th>Nama</th><th>Kategori</th><th>Orang Tua</th><th>Dibuat</th>
        </tr></thead>
        <tbody>
          <?php foreach($students as $s): ?>
            <tr class="border-b">
              <td class="py-2"><?= e($s['id']) ?></td>
              <td><?= e($s['name']) ?></td>
              <td><?= e(categories()[$s['category']]) ?></td>
              <td><?= e($s['parent_name'] ?? '-') ?></td>
              <td><?= e($s['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
