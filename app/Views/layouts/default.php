<!DOCTYPE html>
<html lang="<?= config('app.language') ?>" data-bs-theme="auto">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#fff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#080a0c" media="(prefers-color-scheme: dark)" />
    <meta name="description" content="<?= $this->show('description', false) ?>" />
    <meta name="author" content="Dimitri Sitchet Tomkeu" />
    
    <title><?= $this->show('title', false) ?> · BlitzPHP</title>
    <link rel="icon" href="<?= img_url('logo/logo-mini-transparent.png') ?>" />

    <script src="<?= js_url('color-modes') ?>"></script>

    <link rel="stylesheet" href="<?= css_url('docsearch') ?>" />
    <link rel="stylesheet" href="<?= lib_css_url('bootstrap/bootstrap.min') ?>" />
    <link rel="stylesheet" href="<?= css_url('docs') ?>" />
    <link rel="stylesheet" href="<?= css_url('custom') ?>" />
    <link rel="stylesheet" href="<?= lib_css_url('prismjs/prism') ?>" />
</head>

<body data-bs-spy="scroll" data-bs-target="#TableOfContents" data-bs-smooth-scroll="true" data-bs-top-margin="96px" class="line-numbers">
    <div class="navbar-translucent sticky-top bd-sticky-navbar">
        <?= file_get_contents(lib_path('bootstrap/bootstrap-icons.svg')) ?>
        <div class="skippy visually-hidden-focusable overflow-hidden">
            <div class="xl:container">
                <a class="d-inline-flex p-2 m-1" href="#content">Skip to main content</a>
            </div>
        </div>
        <?= $this->insert('header') ?>
    </div>

    <?= $this->renderView() ?>

    <?= $this->insert('footer') ?>

    <script src="<?= lib_js_url('bootstrap/bootstrap.bundle.min.js') ?>" type="module"></script>
    <script src="<?= lib_js_url('prismjs/prism') ?>"></script>
    <script src="<?= lib_js_url('search/fuze.min') ?>"></script>
    <script src="<?= lib_js_url('search/minisearch.min') ?>"></script>
    
    <?= $this->show('script') ?>
    <script src="<?= js_url('docs.min') ?>"></script>
    <script src="<?= js_url('search') ?>"></script>

    <div class="position-fixed" aria-hidden="true"><input type="text" tabindex="-1" /></div>
</body>

</html>