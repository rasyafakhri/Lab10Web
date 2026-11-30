<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.<br><br>";

    // Uji Insert User
    $emailUnik = "user_" . time() . "@example.com";
    if ($db->insertUser("Mahasiswa Uji", $emailUnik)) {
        echo "Insert data berhasil ($emailUnik).<br>";
    }

    // Uji Tampil Semua User
    $users = $db->getAllUsers();
    echo "<h4>Daftar Users di Database:</h4><ul>";
    foreach ($users as $u) {
        echo "<li>ID {$u['id']} - " . htmlspecialchars($u['nama']) . " (" . htmlspecialchars($u['email']) . ")</li>";
    }
    echo "</ul>";
} catch (Throwable $e) {
    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());
}