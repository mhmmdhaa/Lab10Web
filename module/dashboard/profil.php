<?php $user = auth::user(); ?>
<h2>Profil Pengguna</h2>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID Pengguna</th>
        <td><?= htmlspecialchars((string)$user["id"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Nama Lengkap</th>
        <td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Role Hak Akses</th>
        <td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
</table>
<br>
<a href="/lab10_php_oop/dashboard/index">Kembali ke Dashboard</a>