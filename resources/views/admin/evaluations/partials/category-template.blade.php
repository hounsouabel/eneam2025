<div class="category-section mb-5" data-category="__CATEGORY_NAME__">
    <div class="category-header d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
        <div class="d-flex align-items-center gap-2">
            <textarea class="form-control form-control-sm border-0 bg-light category-name-input fw-bold"
                style="font-size: 1rem; resize: none; white-space: pre-wrap; word-break: break-word; transition: min-height 0.2s ease; min-width: 400px; "
                autocorrect="off" spellcheck="false" placeholder="Nom de la catégorie" oninput="autoResizeTextarea(this)"
                rows="1">__CATEGORY_NAME__</textarea>
            <span class="badge bg-secondary category-count">0 question(s)</span>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-danger remove-category"
                data-category="__CATEGORY_NAME__">
                <i class="mdi mdi-trash-can-outline me-1"></i>Supprimer catégorie
            </button>
        </div>
    </div>

    <div class="questions-container sortable-questions" data-category="__CATEGORY_NAME__">
        <!-- Questions will be added here -->
    </div>

    <div class="d-flex justify-content-center mt-3">
        <button type="button" class="btn btn-sm btn-primary add-question-to-category"
            data-category="__CATEGORY_NAME__">
            <i class="mdi mdi-plus me-1"></i>Ajouter une question
        </button>
    </div>
</div>
