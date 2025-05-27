<div class="question-card mb-4 card border shadow-sm position-relative">
    <div
        class="question-drag-handle position-absolute top-0 start-0 mt-2 ms-2 text-muted cursor-move p-2 rounded-circle">
        <i class="mdi mdi-drag-vertical fs-5"></i>
    </div>
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 ps-3">

            <!-- <input type="text" name="questions[__INDEX__][intitule]" -->
            <!--     class="form-control form-control-lg border-0 px-0 bg-transparent fs-4 fw-semibold question-title-input" -->
            <!--     placeholder="Titre de la question"> -->

            <textarea name="questions[__INDEX__][intitule]"
                style="resize: none; white-space: pre-wrap; word-break: break-word; min-height: 3.5rem; transition: min-height 0.2s ease;"
                class="form-control form-control-lg border-0 px-0 bg-transparent fs-4 fw-semibold question-title-input flex-grow-1"
                placeholder="Titre de la question" rows="1" style="resize: none; overflow-y: hidden"></textarea>

            <div class="form-check form-switch ms-3">
                <input class="form-check-input" type="checkbox" name="questions[__INDEX__][obligatoire]"
                    id="obligatoire-new-__INDEX__">
                <label class="form-check-label" for="obligatoire-new-__INDEX__">
                    <span class="badge bg-secondary">Obligatoire</span>
                </label>
            </div>
        </div>

        <input type="hidden" name="questions[__INDEX__][position]" class="question-position" value="__INDEX__">

        <div class="question-content ps-3">
            <div class="d-flex align-items-center gap-3 mb-4">
                <span class="text-muted small">Type:</span>
                <select name="questions[__INDEX__][type_id]"
                    class="form-select form-select-sm w-auto question-type-select" style="max-width: 200px;">
                    <option value="" disabled selected>Sélectionner un type</option>
                    @foreach ($types as $type)
                        <option value="{{ $type->id }}">{{ $type->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div class="choices-container mt-3" id="choices-for-question-__INDEX__" style="display: none;">
                <div class="d-flex flex-column gap-2"></div>
                <button type="button" class="btn btn-sm btn-outline-primary mt-3 add-choice-option">
                    <i class="mdi mdi-plus me-1"></i>Ajouter une option
                </button>
            </div>

            <div class="question-actions mt-4 pt-3 border-top d-flex gap-2">
                <button type="button" class="btn btn-icon btn-sm btn-outline-secondary move-up-btn">
                    <i class="mdi mdi-arrow-up-bold"></i>
                </button>
                <button type="button" class="btn btn-icon btn-sm btn-outline-secondary move-down-btn">
                    <i class="mdi mdi-arrow-down-bold"></i>
                </button>
                <button type="button" class="btn btn-sm btn-outline-danger ms-auto remove-question">
                    <i class="mdi mdi-trash-can-outline me-1"></i>Supprimer
                </button>
            </div>
        </div>
    </div>
</div>
