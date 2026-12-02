<?php
// Latihan 2 (Menengah): keranjang belanja di $_SESSION['cart']
// Struktur: $_SESSION['cart'][id_produk] = jumlah
session_start();

// Katalog contoh. Harga selalu diambil dari server, bukan dari input pengguna.
$produk = [
    1 => ['nama' => 'Buku PHP',     'harga' => 85000],
    2 => ['nama' => 'Mouse',        'harga' => 120000],
    3 => ['nama' => 'Flashdisk 64GB', 'harga' => 95000],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int)($_POST['id'] ?? 0);

    if ($aksi === 'tambah' && isset($produk[$id])) {
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    } elseif ($aksi === 'hapus') {
        unset($_SESSION['cart'][$id]);
    } elseif ($aksi === 'kosong') {
        $_SESSION['cart'] = [];
    }
    header('Location: cart.php');
    exit();
}

$cart  = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Keranjang</title></head>
<body>
<h2>Produk</h2>
<?php foreach ($produk as $id => $p): ?>
    <form method="post" style="margin:4px 0">
        <?= htmlspecialchars($p['nama']) ?> - Rp <?= number_format($p['harga'], 0, ',', '.') ?>
        <input type="hidden" name="id" value="<?= $id ?>">
        <button name="aksi" value="tambah">Tambah</button>
    </form>
<?php endforeach; ?>

<h2>Isi Keranjang</h2>
<?php if (!$cart): ?>
    <p>Keranjang kosong.</p>
<?php else: ?>
    <table border="1" cellpadding="6">
        <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
        <?php foreach ($cart as $id => $qty):
            if (!isset($produk[$id])) continue;
            $sub = $produk[$id]['harga'] * $qty;
            $total += $sub; ?>
            <tr>
                <td><?= htmlspecialchars($produk[$id]['nama']) ?></td>
                <td>Rp <?= number_format($produk[$id]['harga'], 0, ',', '.') ?></td>
                <td><?= (int)$qty ?></td>
                <td>Rp <?= number_format($sub, 0, ',', '.') ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <button name="aksi" value="hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <tr><td colspan="3"><b>Total</b></td><td colspan="2"><b>Rp <?= number_format($total, 0, ',', '.') ?></b></td></tr>
    </table>
    <form method="post"><button name="aksi" value="kosong">Kosongkan</button></form>
<?php endif; ?>
</body>
</html>
