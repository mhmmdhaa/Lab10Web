<?php
$db = new Database();
$articles = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<a href="/lab10_php_oop/artikel/tambah" class="btn">+ Tambah Artikel</a>

<table class="data">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tag</th>
            <th>Isi Artikel</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($articles)): ?>
            <tr><td colspan="7">Belum ada data artikel.</td></tr>
        <?php else: ?>
            <?php $no = 1; foreach ($articles as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['tag'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= nl2br(htmlspecialchars($row['isi'], ENT_QUOTES, 'UTF-8')) ?></td>
                <td style="white-space:nowrap;">
                    <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$row['id'] ?>" class="btn btn-warn">Ubah</a>
                    <a href="/lab10_php_oop/artikel/hapus?id=<?= (int)$row['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
