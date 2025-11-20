<h1>Daftar User</h1>
<ul>
    <?php foreach ($users as $u): ?>
        <li><?= $u['nama']; ?> - <?= $u['email']; ?></li>
    <?php endforeach; ?>
</ul>