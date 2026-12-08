<?php $user = Auth::user(); ?>
<h2>Halaman Kelola Admin</h2>
<p>Halo <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>, Anda berhasil masuk ke area khusus Administrator.</p>
<p>Halaman ini hanya dapat diakses oleh pengguna dengan role <code>admin</code>.</p>
<a href="/lab10_php_oop/dashboard/index">Kembali ke Dashboard</a>