<?php
$pdo = db();
if (is_post()) {
    $role = $_POST['role'] ?? 'guru';
    $username = trim($_POST['username'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username && $name && $password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO users(role,username,password_hash,name,email) VALUES(?,?,?,?,?)");
        $stmt->execute([$role,$username,$hash,$name,$email ?: null]);
        $_SESSION['flash'] = "Pengguna $name dibuat.";
        redirect('?r=admin/users');
    }
}
$users = $pdo->query("SELECT id,role,username,name,email,created_at FROM users ORDER BY id DESC")->fetchAll();
?>
<div class="grid md:grid-cols-2 gap-8">
  <div class="bg-white border rounded-xl p-5">
    <h3 class="font-semibold mb-3">Tambah Pengguna</h3>
    <form method="post">
      <label class="block text-sm mb-1">Role</label>
      <select name="role" class="w-full border rounded p-2">
        <option value="admin">Admin</option>
        <option value="guru" selected>Guru</option>
        <option value="ortu">Orang Tua</option>
      </select>

      <label class="block text-sm mt-3 mb-1">Nama</label>
      <input name="name" class="w-full border rounded p-2" required />

      <label class="block text-sm mt-3 mb-1">Email</label>
      <input name="email" type="email" class="w-full border rounded p-2" />

      <label class="block text-sm mt-3 mb-1">Username</label>
      <input name="username" class="w-full border rounded p-2" required />

      <label class="block text-sm mt-3 mb-1">Password</label>
      <input name="password" type="password" class="w-full border rounded p-2" required />

      <button class="mt-4 px-4 py-2 bg-orange-600 text-white rounded">Simpan</button>
    </form>
  </div>

  <div class="bg-white border rounded-xl p-5">
    <h3 class="font-semibold mb-3">Daftar Pengguna</h3>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead><tr class="text-left border-b">
          <th class="py-2">ID</th><th>Role</th><th>Username</th><th>Nama</th><th>Email</th><th>Dibuat</th>
        </tr></thead>
        <tbody>
          <?php foreach($users as $u): ?>
            <tr class="border-b">
              <td class="py-2"><?= e($u['id']) ?></td>
              <td><?= e($u['role']) ?></td>
              <td><?= e($u['username']) ?></td>
              <td><?= e($u['name']) ?></td>
              <td><?= e($u['email']) ?></td>
              <td><?= e($u['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
