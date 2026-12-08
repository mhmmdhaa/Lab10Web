<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "<p style='color:green;'>Koneksi database berhasil.</p>";

    if (isset($_GET['test_insert'])) {
        $ok = $db->insertUser("Baha Uddin", "baha" . rand(10, 99) . "@example.com");
        echo $ok ? "<p>Insert berhasil.</p>" : "<p>Insert gagal.</p>";
    }

    if (isset($_GET['hapus'])) {
        $ok = $db->deleteUser((int)$_GET['hapus']);
        echo $ok ? "<p>Hapus berhasil.</p>" : "<p>Hapus gagal.</p>";
    }

    $users = $db->getAllUsers();
    echo "<a href='?test_insert=1'>+ Tambah Dummy User</a><br><br>";
    echo "<table border='1' cellpadding='6'><tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>";
    foreach ($users as $u) {
        echo "<tr>
            <td>{$u['id']}</td>
            <td>" . htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') . "</td>
            <td><a href='?hapus={$u['id']}'>Hapus</a></td>
        </tr>";
    }
    echo "</table>";
} catch (RuntimeException $e) {
    echo $e->getMessage();
}
?>
