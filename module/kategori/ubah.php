<?php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$kategori = $db->getKategoriById($id);

if (!$kategori) {
    echo "<p>Data kategori tidak ditemukan.</p>";
    return;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");
    if ($nama === "") {
        $pesan = "Nama kategori wajib diisi.";
    } else {
        if ($db->updateKategori($id, $nama)) {
            header("Location: /lab10_php_oop/kategori/index");
            exit;
        } else {
            $pesan = "Gagal memperbarui kategori.";
        }
    }
}

$form = new Form("", "Update Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], true, $kategori["nama_kategori"]);
?>
<h2>Ubah Kategori</h2>
<?php if ($pesan !== ""): ?>
    <p style="color:red;"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
