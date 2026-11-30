<?php
$db = new Database();
$id = (int)($_GET["id"] ?? 0);
$artikel = $db->getArtikelById($id);

if (!$artikel) {
    echo "<h2>Data artikel tidak ditemukan.</h2>";
    return;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi   = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi artikel wajib diisi.";
    } else {
        if ($db->updateArtikel($id, $judul, $isi)) {
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        } else {
            $pesan = "Gagal memperbarui artikel.";
        }
    }
}

$form = new Form("", "Simpan Perubahan");
$form->addField("judul", "Judul Artikel", "text", [], $artikel["judul"]);
$form->addField("isi", "Isi Artikel", "textarea", [], $artikel["isi"]);
?>

<h2>Ubah Artikel</h2>
<?php if ($pesan): ?>
    <p style="color: red;"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>

<?php $form->displayForm(); ?>