<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text");
$form->addField("email", "Email", "text");
$form->addField("tgl_lahir", "Tanggal Lahir", "date");
$form->addField("pass", "Password", "password");
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki",
    "P" => "Perempuan"
], "L");
$form->addField("agama", "Agama", "select", [
    "Islam"   => "Islam",
    "Kristen" => "Kristen",
    "Katolik" => "Katolik",
    "Hindu"   => "Hindu",
    "Budha"   => "Budha"
], "Islam");
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca"   => "Membaca",
    "Coding"    => "Coding",
    "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], "Jl. Merdeka No. 1");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Input Mahasiswa</title>
</head>
<body>
    <h2>Form Input Mahasiswa (Latihan 2)</h2>
    <?php $form->displayForm(); ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <hr>
        <h3>Hasil Input POST:</h3>
        <ul>
            <li>Nama: <?= htmlspecialchars($_POST["nama"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Email: <?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Tanggal Lahir: <?= htmlspecialchars($_POST["tgl_lahir"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Jenis Kelamin: <?= htmlspecialchars($_POST["jenis_kelamin"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Agama: <?= htmlspecialchars($_POST["agama"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
            <li>Hobi: <?= htmlspecialchars(implode(", ", $_POST["hobi"] ?? []), ENT_QUOTES, "UTF-8") ?></li>
            <li>Alamat: <?= htmlspecialchars($_POST["alamat"] ?? "", ENT_QUOTES, "UTF-8") ?></li>
        </ul>
    <?php endif; ?>
</body>
</html>