<div class="question-card mb-4 border rounded p-3 position-relative">
    <div class="question-drag-handle position-absolute top-0 start-0 mt-2 ms-2 text-muted cursor-move p-1"
        title="Réorganiser">
        <i class="mdi mdi-drag-vertical fs-5"></i>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-3 ps-4">
        <input type="text" name="questions[__INDEX__][intitule]"
            class="form-control form-control-lg border-0 h5 mb-0 question-title-input flex-grow-1"
            placeholder="Titre de la question">
        <div class="form-check form-switch ms-3">
            <input class="form-check-input" type="checkbox" name="questions[__INDEX__][obligatoire]"
                id="obligatoire-new-__INDEX__">
            <label class="form-check-label" for="obligatoire-new-__INDEX__">
                <span class="badge bg-danger">Obligatoire</span>
            </label>
        </div>
    </div>
    <input type="hidden" name="questions[__INDEX__][position]" class="question-position" value="__INDEX__">
    <div class="question-content ps-4">
        <div class="d-flex align-items-center gap-3 mb-3">
            <p class="text-muted small mb-0">Type de question:</p>
            <select name="questions[__INDEX__][type_id]" class="form-select form-select-sm w-auto question-type-select"
                data-question-index="__INDEX__">
                <option value="" disabled selected>Sélectionner un type</option>
                @foreach ($types as $type)
                    <option value="{{ $type->id }}">{{ $type->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="choices-container mt-3" id="choices-for-question-__INDEX__" style="display: none;">
            <p class="text-muted small mb-2">Options de réponse:</p>
            <div class="row g-2"></div>
            <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-choice-option">
                <i class="mdi mdi-plus"></i> Ajouter une option
            </button>
        </div>
        <div class="question-actions mt-4 pt-3 border-top d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-secondary move-up-btn">
                <i class="mdi mdi-arrow-up-bold"></i> Monter
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary move-down-btn">
                <i class="mdi mdi-arrow-down-bold"></i> Descendre
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger remove-question ms-auto">
                <i class="mdi mdi-trash-can-outline"></i> Supprimer
            </button>
        </div>
    </div>
</div>
