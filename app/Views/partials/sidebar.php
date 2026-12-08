<aside class="bd-sidebar">
    <button class="btn-solid theme-inverse rounded-pill px-4 fs-sm lg:d-none mb-3" type="button"
        data-bs-toggle="drawer" data-bs-target="#bdSidebar" aria-controls="bdSidebar">
        <svg class="bi me-2" aria-hidden="true">
            <use href="#list"></use>
        </svg>
        <?= __('Parcourir la documentation') ?>
    </button>

    <dialog class="lg:drawer drawer-bottom" id="bdSidebar" aria-labelledby="bdSidebarDrawerLabel">
        <div class="drawer-header border-bottom">
            <h5 class="drawer-title" id="bdSidebarDrawerLabel"><?= __('Documentation') ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="drawer" data-bs-target="#bdSidebar"
                aria-label="<?= __('Fermer') ?>"></button>
        </div>

        <div class="drawer-body">
            <nav class="nav vstack bd-links w-100 pb-3 md:pb-2 lg:pe-2" id="bd-docs-nav"
                aria-label="<?= __('Navigation de la documentation') ?>">
                <?php foreach ($indexes as $group => $chapters): ?>
                <div class="vstack bd-links-group py-2">
                    <strong class="bd-links-heading d-flex w-100 align-items-center fw-semibold">
                        <svg class="bi me-1" aria-hidden="true">
                            <use href="#book-half"></use>
                        </svg>
                        <?= $group ?>
                    </strong>

                    <ul class="nav flex-column bd-links-nav">
                        <?php foreach ($chapters as $title => $url): ?>
                        <?php $activeClass = link_active(trim($url, '/'), 'active', true); ?>
                        <li>
                            <a href="<?= $url ?>" class="nav-link bd-links-link border-0 <?= $activeClass ?>"
                                <?= $activeClass ? 'aria-current="page"' : '' ?>>
                                <?= $title ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </nav>
        </div>
    </dialog>
</aside>