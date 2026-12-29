<h2>Daftar Barang</h2>
<div class="scroll"><table>
<tr><th>Nama</th><th>Kategori</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Aksi</th></tr>
<?php foreach ($db->getAll("data_barang") as $b): ?>
<tr>
<td><?= e($b["nama"]) ?></td><td><?= e($b["kategori"]) ?></td>
<td><?= number_format($b["harga_beli"], 0, ',', '.') ?></td>
<td><?= number_format($b["harga_jual"], 0, ',', '.') ?></td>
<td><?= e($b["stok"]) ?></td>
<td><a href="<?= e($base) ?>/barang/ubah?id=<?= (int)$b["id_barang"] ?>">Ubah</a>
<form method="post" action="<?= e($base) ?>/barang/hapus" onsubmit="return confirm('Hapus barang ini?')">
<input type="hidden" name="token" value="<?= e($_SESSION["token"]) ?>">
<input type="hidden" name="id" value="<?= (int)$b["id_barang"] ?>">
<button>Hapus</button></form></td>
</tr>
<?php endforeach; ?>
</table></div>
