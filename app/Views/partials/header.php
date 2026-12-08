<header class="navbar lg:navbar-expand bd-navbar border-bottom">
    <nav class="2xl:container bd-gutter flex-wrap lg:flex-nowrap justify-content-start" aria-label="Main navigation">
        <div class="d-flex align-items-center gap-2 lg:gap-1">
            <a class="navbar-brand p-0 me-0 lg:me-2" href="<?= site_url() ?>" aria-label="BlitzPHP">
                <img src="<?= img_url('logo/logo-mini-transparent.png') ?>" alt="BlitzPHP" style="height: 2em;" />
            </a>
            <span class="lg:d-none fg-4" aria-hidden="true">/</span>
            <div class="nav-item lg:d-none">
                <button class="nav-link fw-medium d-inline-flex align-items-center gap-1 px-0" type="button" data-bs-toggle="menu" aria-expanded="false">
                    <?= __('Accueil') ?>
                    <svg class="bi bi-sm" aria-hidden="true">
                        <use href="#chevron-expand"></use>
                    </svg>
                </button>
                <div class="menu border-keyline">
                    <a class="menu-item" href="<?= site_url() ?>">
                        <?= __('Accueil') ?>
                        <svg class="bi ms-auto" aria-hidden="true">
                            <use href="#check2"></use>
                        </svg>
                    </a>
                    <a class="menu-item" href="<?= link_to('docs') ?>">
                        <?= __('Documentation') ?>
                    </a>
                    <a class="menu-item" href="<?= link_to('tutoriels') ?>">
                        <?= __('Tutoriels') ?>
                    </a>
                    <a class="menu-item" href="<?= link_to('ecosysteme') ?>">
                        <?= __('Écosystème') ?>
                    </a>
                    <a class="menu-item" href="<?= link_to('blog') ?>" target="_blank" rel="noopener">
                        <?= __('Blog') ?>
                        <span class="visually-hidden"> (opens in a new tab)</span>
                        <svg class="bi bi-sm ms-auto" aria-hidden="true">
                            <use href="#box-arrow-up-right"></use>
                        </svg>
                    </a>
                    
                    <hr class="menu-divider" />
                    
                    <a class="menu-item" href="https://github.com/blitz-php" target="_blank" rel="noopener">
                        GitHub
                        <span class="visually-hidden">(opens in a new tab)</span>
                        <svg class="bi bi-sm ms-auto" aria-hidden="true">
                            <use href="#box-arrow-up-right"></use>
                        </svg>
                    </a>
                    <a class="menu-item" href="https://x.com/blitz-php" target="_blank" rel="noopener">
                        Twitter/X
                        <span class="visually-hidden">(opens in a new tab)</span>
                        <svg class="bi bi-sm ms-auto" aria-hidden="true">
                            <use href="#box-arrow-up-right"></use>
                        </svg>
                    </a>
                </div>
            </div>
            <ul class="nav navbar-nav flex-row d-none lg:d-flex bd-navbar-nav">
                <li class="nav-item">
                    <a class="nav-link px-2" href="<?= link_to('docs') ?>"><?= __('Documentation') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2" href="<?= link_to('tutoriels') ?>"><?= __('Tutoriels') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2" href="<?= link_to('ecosysteme') ?>"><?= __('Écosystème') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-2" href="<?= link_to('goto', 'blog') ?>" target="_blank" rel="noopener">
                        <?= __('Blog') ?>
                        <span class="visually-hidden">(opens in a new tab)</span>
                    </a>
                </li>
            </ul>
        </div>
    
        <ul class="nav navbar-nav flex-row ms-auto">
            <li class="bd-search" data-bd-docs-version="<?= $currentVersion ?? DEFAULT_VERSION ?>">
                <button type="button" class="bd-search-trigger" data-bs-toggle="dialog" data-bs-target="#bdSearchDialog" aria-haspopup="dialog" aria-label="Search docs…">
                    <svg class="bi bd-search-trigger-icon" width="16" height="16" aria-hidden="true">
                        <use href="#search"></use>
                    </svg>
                    <span class="bd-search-trigger-label"><?= __('Rechercher dans la documentation') ?></span>
                    <span class="bd-search-trigger-shortcut"><kbd class="bd-search-trigger-key">Ctrl K</kbd></span>
                </button>
            </li>
            <li class="nav-item">
                <a class="nav-link px-1 d-none lg:d-flex" href="https://github.com/blitz-php" target="_blank" rel="noopener">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 499.36" role="img" class="navbar-nav-svg" height="16" width="16">
                        <title>GitHub</title>
                        <path fill="currentColor" fill-rule="evenodd" d="M256 0C114.64 0 0 114.61 0 256c0 113.09 73.34 209 175.08 242.9 12.8 2.35 17.47-5.56 17.47-12.34 0-6.08-.22-22.18-.35-43.54-71.2 15.49-86.2-34.34-86.2-34.34-11.64-29.57-28.42-37.45-28.42-37.45-23.27-15.84 1.73-15.55 1.73-15.55 25.69 1.81 39.21 26.38 39.21 26.38 22.84 39.12 59.92 27.82 74.5 21.27 2.33-16.54 8.94-27.82 16.25-34.22-56.84-6.43-116.6-28.43-116.6-126.49 0-27.95 10-50.8 26.35-68.69-2.63-6.48-11.42-32.5 2.51-67.75 0 0 21.49-6.88 70.4 26.24a242.65 242.65 0 0 1 128.18 0c48.87-33.13 70.33-26.24 70.33-26.24 14 35.25 5.18 61.27 2.55 67.75 16.41 17.9 26.31 40.75 26.31 68.69 0 98.35-59.85 120-116.88 126.32 9.19 7.9 17.38 23.53 17.38 47.41 0 34.22-.31 61.83-.31 70.23 0 6.85 4.61 14.81 17.6 12.31C438.72 464.97 512 369.08 512 256.02 512 114.62 397.37 0 256 0z"></path>
                    </svg>
                    <span class="visually-hidden"> (opens in a new tab)</span>
                </a>
            </li>

            <?php if (isset($versions, $currentVersion)): ?>
            <li class="nav-item">
                <button type="button" class="btn btn-link nav-link px-1 gap-1" data-bs-toggle="menu" data-bs-placement="bottom-end" aria-expanded="false">
                    <?= ucfirst($currentVersion) ?>
                    <svg class="bi bi-sm"><use href="#chevron-expand"></use></svg>
                </button>
                <div class="menu border-keyline" id="bd-versions-menu">
                    <h6 class="menu-header"><?= __('Versions actives') ?></h6>
                    <a class="menu-item active" aria-current="true" href="index.html">
                        6.0.x <span class="bd-version-note">(Alpha)</span>
                        <svg class="bi ms-auto" aria-hidden="true">
                            <use href="#check2"></use>
                        </svg>
                    </a>
                    <hr class="menu-divider" />
                    <h6 class="menu-header"><?= __('Anciennes versions') ?></h6>
                    <?php foreach ($versions as $k => $v): ?>
                        <a class="menu-item" href="<?= link_to('docs.version', $k, trim($currentSection ?: 'installation', '/')) ?>">
                            <?= $v ?> <span class="fg-3">(Latest)</span>
                            <?= $k === $currentVersion ? '<svg class="bi ms-auto"><use href="#check2"></use></svg>' : '' ?>
                        </a>
                    <?php endforeach; ?>
                    <hr class="menu-divider" />
                    <a class="menu-item" href="<?= link_to('goto', 'versions') ?>"><?= __('Toutes les versions') ?>…</a>
                </div>
            </li>
            <?php endif; ?>

            <?php if (isset($languages, $currentLanguage)): ?>
            <li class="nav-item">
                <button type="button" class="btn btn-link nav-link px-1 gap-1" data-bs-toggle="menu" data-bs-placement="bottom-end" aria-expanded="false">
                    <?= strtoupper($currentLanguage) ?>
                    <svg class="bi bi-sm"><use href="#chevron-expand"></use></svg>
                </button>
                <div class="menu border-keyline" id="bd-versions-menu">
                    <?php foreach ($languages as $k => $v): ?>
                        <a class="menu-item" href="<?= link_to('lang', $k) ?>">
                            <?= $v ?>
                            <?= $k === $currentLanguage ? '<svg class="bi ms-auto"><use href="#check2"></use></svg>' : '' ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </li>
            <?php endif; ?>

            <li class="nav-item">
                <button class="btn btn-link nav-link px-1 gap-1" id="bd-theme" type="button" aria-expanded="false" data-bs-toggle="menu" data-bs-placement="bottom-end" aria-label="Toggle theme (auto)">
                    <svg class="bi theme-icon-active"><use href="#circle-half"></use></svg>
                    <span class="visually-hidden">Toggle theme</span>
                    <svg class="bi bi-sm"><use href="#chevron-expand"></use></svg>
                </button>
                <div class="menu border-keyline" id="bd-theme-menu" aria-labelledby="bd-theme" style="--bs-menu-min-width: 8rem">
                    <button type="button" class="menu-item" data-bs-theme-value="light" aria-pressed="false">
                        <svg class="bi opacity-50"><use href="#sun-fill"></use></svg>
                        Light
                        <svg class="bi ms-auto d-none"><use href="#check2"></use></svg>
                    </button>
                    <button type="button" class="menu-item" data-bs-theme-value="dark" aria-pressed="false">
                        <svg class="bi opacity-50"><use href="#moon-stars-fill"></use></svg>
                        Dark
                        <svg class="bi ms-auto d-none"><use href="#check2"></use></svg>
                    </button>
                    <button type="button" class="menu-item active" data-bs-theme-value="auto" aria-pressed="true">
                        <svg class="bi opacity-50"><use href="#circle-half"></use></svg>
                        Auto
                        <svg class="bi ms-auto d-none"><use href="#check2"></use></svg>
                    </button>
                </div>
            </li>
        </ul>
    </nav>
</header>

<?= $this->insert('searchbox') ?>
