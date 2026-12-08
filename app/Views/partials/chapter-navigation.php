<?php
$previousPage = $chapterNavigation['previous'] ?? null;
$nextPage = $chapterNavigation['next'] ?? null;
?>

<?php if ($previousPage || $nextPage): ?>
<nav class="bd-links-nav py-5 mt-5 border-top" aria-label="<?= __('Navigation entre les chapitres') ?>">
    <div class="d-flex flex-column md:flex-row justify-content-stretch gap-3 md:gap-5 lh-1">
        <?php if ($previousPage): ?>
        <a href="<?= link_to('docs.version', $currentVersion, $previousPage['slug']) ?>"
            class="d-flex flex-column gap-2 p-5 text-decoration-none text-start border border-keyline rounded-5 flex-grow-1"
            rel="prev">
            <span class="fg-3">&larr; <?= __('Chapitre précédent') ?></span>
            <span class="fw-semibold"><?= $previousPage['title'] ?></span>
            <span class="fg-3"><?= $previousPage['section'] ?></span>
        </a>
        <?php endif; ?>

        <?php if ($nextPage): ?>
        <a href="<?= link_to('docs.version', $currentVersion, $nextPage['slug']) ?>"
            class="d-flex flex-column gap-2 p-5 text-decoration-none text-end border border-keyline rounded-5 flex-grow-1"
            rel="next">
            <span class="fg-3"><?= __('Chapitre suivant') ?> &rarr;</span>
            <span class="fw-semibold"><?= $nextPage['title'] ?></span>
            <span class="fg-3"><?= $nextPage['section'] ?></span>
        </a>
        <?php endif; ?>
    </div>
</nav>
<?php endif; ?>
