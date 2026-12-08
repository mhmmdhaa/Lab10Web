<?php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$artikel = $db->getArtikelById($id);

if (!$artikel) {
    echo "<p>Data artikel tidak ditemukan.</p>";
    return;
}

$pesan = "";
$valJudul    = $artikel["judul"];
$valKategori = $artikel["kategori"];
$valStatus   = $artikel["status"];
$valTag      = array_filter(array_map('trim', explode(",", $artikel["tag"])));
$valIsi      = $artikel["isi"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $valJudul    = trim($_POST["judul"] ?? "");
    $valKategori = trim($_POST["kategori"] ?? "");
    $valStatus   = trim($_POST["status"] ?? "Publish");
    $valTag      = $_POST["tag"] ?? [];
    $valIsi      = trim($_POST["isi"] ?? "");

    if ($valJudul === "" || $valIsi === "") {
        $pesan = "Judul dan isi artikel wajib diisi.";
    } else {
        $tagString = implode(", ", $valTag);
        if ($db->updateArtikel($id, $valJudul, $valKategori, $valStatus, $tagString, $valIsi)) {
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        } else {
            $pesan = "Gagal memperbarui artikel.";
        }
    }
}

$opsiKategori = [];
foreach ($db->getAllKategori() as $kat) {
    $opsiKategori[$kat["nama_kategori"]] = $kat["nama_kategori"];
}

$form = new Form("", "Update Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true, $valJudul);
$form->addField("kategori", "Kategori", "select", $opsiKategori, true, $valKategori);
$form->addField("status", "Status", "radio", ["Publish" => "Publish", "Draft" => "Draft"], true, $valStatus);
$form->addField("tag", "Tag", "checkbox", ["PHP" => "PHP", "OOP" => "OOP", "MySQL" => "MySQL", "Tutorial" => "Tutorial"], false, $valTag);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $valIsi);
?>

<h2>Ubah Artikel</h2>
<?php if ($pesan !== ""): ?>
    <p style="color:red; font-weight:bold;"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>
