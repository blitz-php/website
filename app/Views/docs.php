<?php $this->start('description', $metadata['description'] ?? '') ?>
<?php $this->start('title', $metadata['title'] ?? '') ?>

<?php $this->extend('default') ?>

<?php $this->start('content'); ?>

<div class="2xl:container bd-gutter mt-3 md:my-4 bd-layout">
    <?= $this->insert('sidebar') ?>

    <main class="bd-main">
        <div class="bd-intro pt-5 md:pt-2 lg:ps-2">
            <h1 class="bd-title mb-0" id="content"><?= ucfirst($metadata['title'] ?? '') ?></h1>
            <div class="bd-subtitle">
                <p><?= ucfirst($metadata['description'] ?? '') ?></p>
            </div>
            <div class="mb-3 md:mb-0 d-flex gap-2 text-nowrap">
                <div class="w-100 d-grid md:grid-cols-2 lg:d-flex gap-5 row-gap-2 px-4 py-3 bg-1 fg-2 fs-sm rounded-5">
                    <div class="d-flex align-items-center gap-2">
                        <svg class="bi fg-2" aria-hidden="true"><use href="#github"></use></svg>
                        <a class="fg-2 text-decoration-none"
                            href="https://github.com/blitz-php/docs/edit/<?= $currentVersion ?? DEFAULT_VERSION ?>/<?= $currentLanguage ?? 'fr' ?>/<?= $currentSection ?? 'installation' ?>.md"
                            title="<?= __('Voir et modifier ce fichier sur GitHub') ?>" target="_blank" rel="noopener">
                            <?= __('Voir sur GitHub') ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <?= $this->insert('toc') ?>
        
        <div class="bd-content prose lg:ps-2 lg:pt-4">
            <?= $this->insert('deprecation-warning') ?>
        
            <div id="guide-content" class="docs_main">
                <?= $content ?>
            </div>

            <?= $this->insert('chapter-navigation') ?>
        </div>
    </main>
</div>

<?php $this->end(); ?>

<?php $this->start('script'); ?>

<script src="<?= js_url('userguide') ?>"></script>
<script src="<?= js_url('toc') ?>"></script>
<script>
    const toc = new TOC(document.getElementById('guide-content'));
    toc.appendTo(document.getElementById('TableOfContents'));
</script>

<?php $this->end(); ?>