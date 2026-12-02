<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama_kategori"] ?? "");
    if ($nama === "") {
        $pesan = "Nama kategori wajib diisi.";
    } else {
        $db = new Database();
        if ($db->insertKategori($nama)) {
            header("Location: /lab10_php_oop/kategori/index");
            exit;
        } else {
            $pesan = "Gagal menyimpan kategori (mungkin nama sudah ada).";
        }
    }
}

$form = new Form("", "Simpan Kategori");
$form->addField("nama_kategori", "Nama Kategori", "text", [], true);
?>
<h2>Tambah Kategori</h2>
<?php if ($pesan !== ""): ?>
    <p style="color:red;"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
