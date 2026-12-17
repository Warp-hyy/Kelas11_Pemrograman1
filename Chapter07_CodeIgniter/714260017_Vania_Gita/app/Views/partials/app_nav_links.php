<div class="app-nav-actions">
    <a class="app-nav-link" href="<?= esc(site_url('dashboard')) ?>">Ringkasan</a>
    <a class="app-nav-link" href="<?= esc(site_url('barang')) ?>">Barang</a>
    <form action="<?= esc(site_url('logout')) ?>" method="post">
        <?= csrf_field() ?>
        <button class="button button-outline" type="submit">Keluar</button>
    </form>
</div>
