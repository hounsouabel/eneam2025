<div class="category-section mb-4 p-3 rounded-3" data-category="__CATEGORY_NAME__">
    <div class="category-header d-flex justify-content-between align-items-center mb-3 p-3">
        <div class="d-flex align-items-center gap-3">
            <div class="category-order-controls d-flex">
                <button type="button" class="btn btn-sm btn-outline-secondary move-category-up"
                    title="Déplacer vers le haut">
                    <i class="mdi mdi-arrow-up-bold"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary move-category-down"
                    title="Déplacer vers le bas">
                    <i class="mdi mdi-arrow-down-bold"></i>
                </button>
            </div>
            <textarea class="form-control form-control-lg border-0 bg-transparent category-name-input fw-bold fs-4"
                autocorrect="off" spellcheck="false" placeholder="Nom de la catégorie"
                oninput="autoResizeTextarea(this)"
                rows="1">__CATEGORY_NAME__</textarea>
            <span class="badge bg-primary rounded-pill category-count">0 question(s)</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-danger remove-category"
                data-category="__CATEGORY_NAME__">
                <i class="mdi mdi-trash-can-outline me-1"></i>Supprimer
            </button>
        </div>
    </div>

    <div class="questions-container sortable-questions" data-category="__CATEGORY_NAME__">
        <!-- Questions will be added here -->
    </div>

    <div class="d-flex justify-content-center mt-3">
        <button type="button" class="btn btn-sm btn-soft-primary add-question-to-category d-flex align-items-center"
            data-category="__CATEGORY_NAME__">
            <i class="mdi mdi-plus me-1"></i>Ajouter une question
        </button>
    </div>
</div>
