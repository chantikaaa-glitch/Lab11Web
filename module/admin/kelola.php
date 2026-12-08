<?php
Auth::requireRole("admin");
$db = new Database();
$users = $db->query("SELECT id, nama, email, role FROM users ORDER BY id ASC");
?>
<h2>Halaman Kelola Pengguna (Khusus Admin)</h2>
<p>Halaman ini dilindungi oleh <code>Auth::requireRole('admin')</code>. Akun dengan role <strong>user</strong> akan mendapatkan respon 403 Forbidden.</p>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($users && $users->num_rows > 0): ?>
            <?php while ($row = $users->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars((string) $row["id"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["role"], ENT_QUOTES, "UTF-8") ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">Belum ada data pengguna.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
