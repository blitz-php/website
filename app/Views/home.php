<?php $this->start('description', $metadata['description'] ?? '') ?>
<?php $this->start('title', 'Un framework simple pour un développement efficace') ?>

<?php $this->extend('default') ?>

<?php $this->start('content'); ?>

<main id="content">
    <section class="bd-masthead mb-10">
        <div class="2xl:container bd-gutter">
            <div class="lg:col-10 mx-auto d-flex flex-column gap-4 align-items-center text-center">
                <img src="<?= img_url('logo/logo-mini-transparent.png') ?>" width="112" height="92" alt="BlitzPHP"
                    class="d-block mx-auto">
                <span class="badge badge-subtle badge-lg theme-warning border border-bg border-opacity-50 rounded-pill">
                    Framework PHP moderne et léger
                </span>
                <div class="d-flex flex-column gap-5">
                    <h1 class="fw-semibold lh-1 text-balance">Un framework simple pour un développement efficace</h1>
                    <p class="md:fs-lg fg-2 mb-0 text-balance">
                        BlitzPHP vous offre une expérience de développement agréable pour créer des applications
                        simplement et rapidement. Imaginez, BlitzPHP fera le reste.
                    </p>
                </div>
                <div class="d-flex flex-column md:flex-row md:align-items-stretch gap-5">
                    <a href="<?= link_to('docs') ?>"
                        class="btn-solid btn-styled theme-accent btn-lg fw-medium d-flex align-items-center justify-content-center">
                        <svg class="bi me-2" aria-hidden="true">
                            <use href="#book-half"></use>
                        </svg>
                        Découvrir la documentation
                    </a>
                    <a href="https://github.com/blitz-php" target="_blank" rel="noopener"
                        class="btn-solid btn-styled btn-lg fw-medium d-flex align-items-center justify-content-center">
                        <svg class="bi me-2" aria-hidden="true">
                            <use href="#github"></use>
                        </svg>
                        Voir sur GitHub
                        <span class="visually-hidden">(<?= __('ouvre un nouvel onglet') ?>)</span>
                    </a>
                </div>
                <div class="d-flex flex-column md:flex-row gap-2 fg-2">
                    <span><?= __('Version actuelle') ?> <strong><?= DEFAULT_VERSION ?></strong></span>
                    <span class="d-none md:d-inline" aria-hidden="true">&middot;</span>
                    <a href="<?= link_to('goto', 'versions') ?>"
                        class="theme-secondary underline-opacity-50 underline-secondary text-nowrap">
                        <?= __('Toutes les versions') ?>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="container bd-gutter masthead-followup mb-10">
        <div class="lg:col-7 mx-auto pb-5 mb-4 text-center">
            <h2 class="display-5 mb-5 fw-semibold lh-sm">Pourquoi choisir BlitzPHP&nbsp;?</h2>
            <p class="lead fg-2 mb-0">Les outils essentiels pour construire des applications web sans complexité inutile.</p>
        </div>
        <div class="row g-7">
            <div class="md:col-6 lg:col-4">
                <article class="card h-100 border-keyline rounded-5">
                    <div class="card-body p-7">
                        <span class="btn-solid bg-primary text-white rounded-5 mb-5" aria-hidden="true">
                            <svg class="bi fs-lg"><use href="#union"></use></svg>
                        </span>
                        <h3 class="h4 fw-semibold">Inspiré des meilleurs</h3>
                        <p class="fg-2 mb-0">BlitzPHP tire une bonne partie de son code, de ses conventions et de sa
                            syntaxe des meilleurs frameworks PHP. Son cœur s'inspire de
                            <a target="_blank" href="https://laravel.com">Laravel</a>,
                            <a target="_blank" href="https://codeigniter.com">CodeIgniter</a>, et
                            <a target="_blank" href="https://cakephp.org">CakePHP</a>.
                        </p>
                    </div>
                </article>
            </div>
            <div class="md:col-6 lg:col-4">
                <article class="card h-100 border-keyline rounded-5">
                    <div class="card-body p-4">
                        <span class="btn-solid bg-primary text-white rounded-5 mb-5" aria-hidden="true">
                            <svg class="bi fs-lg"><use href="#rocket-takeoff"></use></svg>
                        </span>
                        <h3 class="h4 fw-semibold">Simple, rapide et propre</h3>
                        <p class="fg-2 mb-0">Tout comme vous, nous aimons le code propre. BlitzPHP propose une syntaxe
                            simple et élégante pour créer des fonctionnalités utiles en un temps record.</p>
                    </div>
                </article>
            </div>
            <div class="md:col-6 lg:col-4">
                <article class="card h-100 border-keyline rounded-5">
                    <div class="card-body p-4">
                        <span class="btn-solid bg-primary text-white rounded-5 mb-5" aria-hidden="true">
                            <svg class="bi fs-lg"><use href="#shield-lock"></use></svg>
                        </span>
                        <h3 class="h4 fw-semibold">Sécurité au rendez-vous</h3>
                        <p class="fg-2 mb-0">BlitzPHP est livré avec des outils intégrés pour la validation des
                            données, la protection CSRF, la prévention des injections SQL, la vérification des token
                            d'authentification, etc. </p>
                    </div>
                </article>
            </div>
            <div class="md:col-6 lg:col-4">
                <article class="card h-100 border-keyline rounded-5">
                    <div class="card-body p-4">
                        <span class="btn-solid bg-primary text-white rounded-5 mb-5" aria-hidden="true">
                            <svg class="bi fs-lg"><use href="#clock"></use></svg>
                        </span>
                        <h3 class="h4 fw-semibold">Gain de temps considérable</h3>
                        <p class="fg-2 mb-0">BlitzPHP met à votre disposition des outils de génération de code et de
                            gestion de base de données pour construire rapidement vos prototypes.</p>
                    </div>
                </article>
            </div>
            <div class="md:col-6 lg:col-4">
                <article class="card h-100 border-keyline rounded-5">
                    <div class="card-body p-4">
                        <span class="btn-solid bg-primary text-white rounded-5 mb-5" aria-hidden="true">
                            <svg class="bi fs-lg"><use href="#speedometer2"></use></svg>
                        </span>
                        <h3 class="h4 fw-semibold">Léger et performant</h3>
                        <p class="fg-2 mb-0">BlitzPHP ne fournit que l'essentiel. À l'installation, il ne pèse que
                            4&nbsp;Mo et ses traitements sont optimisés pour réduire le temps d'exécution.</p>
                    </div>
                </article>
            </div>
            <div class="md:col-6 lg:col-4">
                <article class="card h-100 border-keyline rounded-5">
                    <div class="card-body p-4">
                        <span class="btn-solid bg-primary text-white rounded-5 mb-5" aria-hidden="true">
                            <svg class="bi fs-lg"><use href="#book"></use></svg>
                        </span>
                        <h3 class="h4 fw-semibold">Une documentation claire</h3>
                        <p class="fg-2 mb-0">La documentation BlitzPHP est claire, complète et conviviale pour
                            faciliter votre apprentissage.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="container bd-gutter masthead-followup mb-10">
        <div class="lg:col-7 mx-auto pb-5 mb-4 text-center">
            <span class="btn-solid theme-warning rounded-4 mb-5" aria-hidden="true">
                <svg class="bi fs-1"><use href="#code"></use></svg>
            </span>
            <h2 class="display-5 mb-5 fw-semibold lh-sm">Tout le nécessaire pour vos applications web.</h2>
            <p class="lead fg-2 mb-0">
                BlitzPHP s'inspire de ses prédécesseurs et propose des solutions élégantes aux besoins courants des
                applications modernes.
            </p>
        </div>

        <div class="card border-keyline rounded-5 p-7">
            <div class="row g-4">
                <div class="col-12 lg:col-3">
                    <div class="nav nav-underline flex-row lg:flex-column overflow-auto flex-nowrap"
                        role="tablist" aria-label="<?= __('Fonctionnalités BlitzPHP') ?>">
                        <button type="button" role="tab" id="tab-authentification" aria-selected="true"
                            aria-controls="v-pills-authentification" data-bs-toggle="tab"
                            class="nav-link text-center lg:text-start text-light justify-content-start active" aria-label="Authentification"
                            data-bs-target="#v-pills-authentification">
                                <svg class="bi"><use href="#lock"></use></svg>
                                <span class="lg:d-inline"><?= __('Authentification') ?></span>
                        </button>
                        <button type="button" role="tab" id="tab-autorisation" aria-selected="false"
                            aria-controls="v-pills-autorisation" data-bs-toggle="tab"
                            class="nav-link text-center lg:text-start text-light justify-content-start" aria-label="Autorisation"
                            data-bs-target="#v-pills-autorisation">
                                <svg class="bi"><use href="#shield-check"></use></svg>
                                <span class="lg:d-inline"><?= __('Autorisation') ?></span>
                        </button>
                        <button type="button" role="tab" id="tab-validation" aria-selected="false"
                            aria-controls="v-pills-validation" data-bs-toggle="tab"
                            class="nav-link text-center lg:text-start text-light justify-content-start" aria-label="Validation"
                            data-bs-target="#v-pills-validation">
                                <svg class="bi"><use href="#check2-circle"></use></svg>
                                <span class="lg:d-inline"><?= __('Validation') ?></span>
                        </button>
                        <button type="button" role="tab" id="tab-fichiers" aria-selected="false"
                            aria-controls="v-pills-fichiers" data-bs-toggle="tab"
                            class="nav-link text-center lg:text-start text-light justify-content-start" aria-label="Stockage de fichier"
                            data-bs-target="#v-pills-fichiers">
                                <svg class="bi"><use href="#archive"></use></svg>
                                <span class="lg:d-inline"><?= __('Stockage de fichier') ?></span>
                        </button>
                        <button type="button" role="tab" id="tab-migrations" aria-selected="false"
                            aria-controls="v-pills-migrations" data-bs-toggle="tab"
                            class="nav-link text-center lg:text-start text-light justify-content-start" aria-label="Migrations de base de données"
                            data-bs-target="#v-pills-migrations">
                                <svg class="bi"><use href="#database"></use></svg>
                                <span class="lg:d-inline"><?= __('Migrations') ?></span>
                        </button>
                        <button type="button" role="tab" id="tab-tasks" aria-selected="false"
                            aria-controls="v-pills-tasks" data-bs-toggle="tab"
                            class="nav-link text-center lg:text-start text-light justify-content-start" aria-label="Planification des tâches"
                            data-bs-target="#v-pills-tasks">
                                <svg class="bi"><use href="#clock"></use></svg>
                                <span class="lg:d-inline"><?= __('Planification des tâches') ?></span>
                        </button>
                    </div>
                </div>
                <div class="col-12 lg:col-9">
                    <div class="tab-content overflow-y-auto" style="max-height: 80vh;">
                        <?= $this->insert('_home/tools') ?>
                    </div>
                </div>
            </div>
        </div>
    </section>    
</main>

<?php $this->stop(); ?>