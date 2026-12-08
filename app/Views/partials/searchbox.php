<dialog class="dialog dialog-lg dialog-search dialog-scrollable" id="bdSearchDialog"
    aria-labelledby="bdSearchDialog-label">
    <form class="dialog-header bd-search-form" role="search" autocomplete="off">
        <label class="visually-hidden"  id="bdSearchDialog-label" for="bdSearchDialog-input"><?= __('Rechercher dans la documentation') ?></label>
        <label class="form-control form-adorn">
            <span class="form-adorn-icon" aria-hidden="true">
                <svg class="bi bd-search-form-icon" width="16" height="16">
                    <use href="#search"></use>
                </svg>
            </span>
            <bd-search-input>
                <input 
                    id="bdSearchDialog-input" 
                    type="search" 
                    class="form-ghost bd-search-input" 
                    placeholder="<?= __('Rechercher dans la documentation') ?>" 
                    autocomplete="off"
                    spellcheck="false"
                    enterkeyhint="search" 
                />
            </bd-search-input>
        </label>
        <button type="button" class="btn-close bd-search-close" data-bs-dismiss="dialog"
            aria-label="<?= __('Fermer') ?>"></button>
    </form>
    <div class="dialog-body bd-search-body">
        <bd-search-results></bd-search-results>
    </div>
</dialog>
