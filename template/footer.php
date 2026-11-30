<?php
$db = new Database();
$artikelList = $db->getAllArtikel();
?>

<h2>Daftar Artikel</h2>
<a href="/lab10_php_oop/artikel/tambah" class="btn btn-primary">+ Tambah Artikel</a>

<table>
    <thead>
        <tr>
            <th style="width: 50px;">No</th>
            <th style="width: 28%;">Judul</th>
            <th>Isi</th>
            <th style="width: 140px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($artikelList)): ?>
            <tr>
                <td colspan="4" style="text-align: center; color: #64748b; padding: 24px;">
                    Belum ada data artikel. Silakan klik <strong>+ Tambah Artikel</strong>.
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($artikelList as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><strong><?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td><?= nl2br(htmlspecialchars($row['isi'], ENT_QUOTES, 'UTF-8')) ?></td>
                    <td>
                        <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-warning">Ubah</a>
                        <a href="/lab10_php_oop/artikel/hapus?id=<?= (int)$row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus artikel ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>