<div class="lg:d-none d-flex justify-content-center bd-toc-toggle">
    <button class="btn-solid theme-inverse rounded-pill px-5 fs-sm" type="button" data-bs-toggle="drawer"
        data-bs-target="#bdTocSidebar" aria-controls="bdTocSidebar">
        <svg class="bi me-2" aria-hidden="true">
            <use href="#list"></use>
        </svg>
        <?= __('Sur cette page') ?>
    </button>
</div>
<div class="bd-toc mt-3 mb-5 lg:my-0 lg:mb-5 sm:px-1">
    <dialog class="lg:drawer drawer-bottom" id="bdTocSidebar" aria-labelledby="bdTocDrawerLabel">
        <div class="drawer-header border-bottom">
            <h5 class="drawer-title" id="bdTocDrawerLabel"><?= __('Sur cette page') ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="drawer" data-bs-target="#bdTocSidebar"
                aria-label="<?= __('Fermer') ?>"></button>
        </div>
        <div class="drawer-body">
            <nav id="TableOfContents" aria-label="<?= __('Sommaire de la page') ?>"></nav>
        </div>
    </dialog>
</div>