<footer class="bd-footer py-4 md:py-5 mt-5 fg-2">
    <div class="container bd-gutter">
        <div class="row">
            <div class="lg:col-3 mb-3">
                <a class="d-inline-flex align-items-center mb-2 fg-body text-decoration-none" href="<?= site_url() ?>">
                    <img src="<?= img_url('logo/logo-mini-transparent.png') ?>" alt="BlitzPHP" style="height: 2em;" />
                    <span class="fw-medium">BlitzPHP</span>
                </a>
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        Développé avec amour et passion à travers le monde par
                        <a href="<?= link_to('equipe') ?>"><?= __('l\'équipe BlitzPHP') ?></a> <?= __('avec l\'aide de') ?>  
                        <a href="https://github.com/blitz-php/framework/graphs/contributors"><?= __('nos contributeurs') ?></a>.
                    </li>
                    <li class="mb-2">
                        Le code est sur la licence
                        <a href="https://github.com/blitz-php/framework/blob/main/LICENSE" target="_blank"
                            rel="license noopener">MIT</a>, 
                        la documentation sur
                        <a href="https://creativecommons.org/licenses/by/3.0/" target="_blank" rel="license noopener">CC BY 3.0</a>.
                    </li>
                    <li class="mb-2"><?= __('Version actuelle') ?>: <?= DEFAULT_VERSION ?>.</li>
                </ul>
            </div>
            <div class="col-6 lg:col-2 mb-3 lg:offset-1">
                <h5><?= __('Liens') ?></h5>
                <ul class="list-unstyled vstack gap-2 fs-sm">
                    <li><a href="<?= site_url() ?>"><?= __('Accueil') ?></a></li>
                    <li><a href="<?= link_to('docs') ?>"><?= __('Documentation') ?></a></li>
                    <li><a href="<?= link_to('goto', 'learn') ?>"><?= __('Tutoriels') ?></a></li>
                    <li><a href="<?= link_to('ecosysteme') ?>"><?= __('Ecosystème') ?></a></li>
                    <li><a href="<?= link_to('goto', 'blog') ?>"><?= __('Blog') ?></a></li>
                </ul>
            </div>
            <div class="col-6 lg:col-2 mb-3">
                <h5><?= __('Guides') ?></h5>
                <ul class="list-unstyled vstack gap-2 fs-sm">
                    <li><a href="<?= link_to('docs.version', $currentVersion ?? DEFAULT_VERSION, 'installation') ?>"><?= __('Démarrer') ?></a></li>
                    <li><a href="<?= link_to('docs.version', $currentVersion ?? DEFAULT_VERSION, 'routage') ?>"><?= __('Routage') ?></a></li>
                    <li><a href="<?= link_to('docs.version', $currentVersion ?? DEFAULT_VERSION, 'schild-authentification') ?>"><?= __('Authentification') ?></a></li>
                    <li><a href="<?= link_to('docs.version', $currentVersion ?? DEFAULT_VERSION, 'schild-autorisation') ?>"><?= __('Autorisation') ?></a></li>
                    <li><a href="<?= link_to('docs.version', $currentVersion ?? DEFAULT_VERSION, 'klinge') ?>"><?= __('La console Klinge') ?></a></li>
                    <li><a href="<?= link_to('docs.version', $currentVersion ?? DEFAULT_VERSION, 'base-de-donnees') ?>"><?= __('Base de données') ?></a></li>
                    <li><a href="<?= link_to('docs.version', $currentVersion ?? DEFAULT_VERSION, 'wolke') ?>"><?= __('L\'ORM Wolke') ?></a></li>
                    <li>
                </ul>
            </div>
            <div class="col-6 lg:col-2 mb-3">
                <h5><?= __('Projets') ?></h5>
                <ul class="list-unstyled vstack gap-2 fs-sm">
                    <li><a target="_blank" rel="noopener" href="<?= link_to('goto', 'folio') ?>">Folio</a></li>
                    <li><a target="_blank" rel="noopener" href="<?= link_to('goto', 'build-with-blitz') ?>">Projets faits avec BlitzPHP</a></li>
                </ul>
            </div>
            <div class="col-6 lg:col-2 mb-3">
                <h5><?= __('Communauté') ?></h5>
                <ul class="list-unstyled vstack gap-2 fs-sm">
                    <li class="mb-2"><a target="_blank" rel="noopener" href="<?= link_to('goto', 'forum') ?>">Forum</a></li>
                    <li class="mb-2"><a target="_blank" rel="noopener" href="<?= link_to('goto', 'issues') ?>">Signalez un probème</a></li>
                    <li class="mb-2"><a target="_blank" rel="noopener" href="<?= link_to('goto', 'fork') ?>">Contribuer qui projet</a></li>
                    <li class="mb-2"><a target="_blank" rel="noopener" href="https://github.com/sponsors/blitz-php">Sponsors</a></li>
                    <li class="mb-2"><a target="_blank" rel="noopener" href="https://opencollective.com/blitz-php">Open Collective</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>