<?php /* Form bersama untuk tambah & edit. Variabel: $data, $errors, $aksi, $labelTombol */ ?>
<form method="post" action="<?= e($aksi) ?>" class="card form">
    <?= csrf_field() ?>

    <?php foreach ([
        "judul"    => ["Judul Buku", "text"],
        "penulis"  => ["Penulis", "text"],
        "penerbit" => ["Penerbit", "text"],
        "tahun"    => ["Tahun Terbit", "number"],
        "stok"     => ["Stok", "number"],
    ] as $nama => [$label, $tipe]): ?>
        <div class="field">
            <label for="<?= $nama ?>"><?= e($label) ?></label>
            <input id="<?= $nama ?>" type="<?= $tipe ?>" name="<?= $nama ?>" value="<?= e($data[$nama]) ?>">
            <?php if (isset($errors[$nama])): ?>
                <small class="error"><?= e($errors[$nama]) ?></small>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <button type="submit" class="btn"><?= e($labelTombol) ?></button>
    <a href="index.php" class="btn btn-ghost">Batal</a>
</form>
