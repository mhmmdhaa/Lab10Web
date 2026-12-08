<?php
$db = new Database();
$pesan = "";

$valJudul    = "";
$valKategori = "Pemrograman";
$valStatus   = "Publish";
$valTag      = [];
$valIsi      = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $valJudul    = trim($_POST["judul"] ?? "");
    $valKategori = trim($_POST["kategori"] ?? "");
    $valStatus   = trim($_POST["status"] ?? "Publish");
    $valTag      = $_POST["tag"] ?? [];
    $valIsi      = trim($_POST["isi"] ?? "");

    if ($valJudul === "" || $valKategori === "" || $valIsi === "") {
        $pesan = "Judul, kategori, dan isi artikel wajib diisi.";
    } else {
        $tagString = implode(", ", $valTag);
        if ($db->insertArtikel($valJudul, $valKategori, $valStatus, $tagString, $valIsi)) {
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        } else {
            $pesan = "Gagal menyimpan artikel.";
        }
    }
}

$opsiKategori = [];
foreach ($db->getAllKategori() as $kat) {
    $opsiKategori[$kat["nama_kategori"]] = $kat["nama_kategori"];
}

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true, $valJudul);
$form->addField("kategori", "Kategori", "select", $opsiKategori, true, $valKategori);
$form->addField("status", "Status", "radio", ["Publish" => "Publish", "Draft" => "Draft"], true, $valStatus);
$form->addField("tag", "Tag", "checkbox", ["PHP" => "PHP", "OOP" => "OOP", "MySQL" => "MySQL", "Tutorial" => "Tutorial"], false, $valTag);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $valIsi);
?>

<h2>Tambah Artikel Baru</h2>
<?php if ($pesan !== ""): ?>
    <p style="color:red; font-weight:bold;"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
