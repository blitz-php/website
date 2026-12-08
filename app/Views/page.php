<?php $this->extend('docs') ?>

<?php $this->start('content'); ?>

<div class="2xl:container bd-gutter mt-3 md:my-4 bd-layout">
        <?= $this->insert('sidebar') ?>

        <main class="bd-main">
            <div class="bd-intro pt-5 md:pt-2 lg:ps-2">
                <h1 class="bd-title mb-0" id="content"><?= $title ?></h1>
                <div class="bd-subtitle">
                    <p><?= $description ?? '' ?></p>
                </div>
                <?php if (($errorPage ?? null) !== true): ?>
                <div class="mb-3 md:mb-0 d-flex gap-2 text-nowrap">
                    <div class="d-flex align-items-center gap-2 px-4 py-3 bg-1 fg-2 fs-sm rounded-5">
                        <svg class="bi fg-2" aria-hidden="true">
                            <use href="#github"></use>
                        </svg>
                        <a class="fg-2 text-decoration-none"
                            href="https://github.com/blitz-php/docs/blob/<?= $currentVersion ?>/<?= $currentSection ?? 'installation' ?>.md"
                            title="<?= __('Voir et modifier ce fichier sur GitHub') ?>" target="_blank" rel="noopener">
                            <?= __('Voir sur GitHub') ?>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <div class="bd-content prose lg:ps-2 lg:pt-4">
                <?= $this->insertWhen(($errorPage ?? null) !== true, 'docs/summary') ?>
                <?= $this->insertWhen(($errorPage ?? null) !== true, 'docs/deprecation-warning') ?>
            
                <div id="guide-content">
                    <?= $content ?>
                </div>
            </div>
        </main>
    </div>

<?php $this->end(); ?>