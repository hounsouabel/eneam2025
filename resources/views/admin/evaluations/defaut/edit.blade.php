@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('Evaluation')) {
        $layout = 'layouts.master-other';
    }
@endphp

@extends($layout)

@section('title', 'Gestion des évaluations')

@section('styles')
    <style>
        .swal2-input-full {
            width: 50px;
        }

        .swal2-popup .swal2-input {
            width: calc(100% - 40px) !important;
            max-width: 100% !important;
            box-sizing: border-box !important;
        }

        .category-name-input {
            width: auto !important;
            display: inline-block;
            padding: 0;
            background: none;
        }
    </style>
@endsection

@section('content')

    @include('components.breadcrumb', [
        'title' => $titlepage ?? 'Gestion des évaluations',
        'li_1' => $title ?? 'Évaluations',
        'route' => route('evaluations.index'),
        'subtitle' => $titlepage ?? "Modifier formualaire d'évaluation",
    ])

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between border-bottom">
                    <h5 class="card-title mb-0">Modifier le formulaire d'évaluation des enseignements</h5>
                    <button type="button" id="add-category-btn" class="btn btn-outline-primary btn-sm">
                        <i class="mdi mdi-plus me-1"></i>Ajouter une catégorie
                    </button>
                </div>

                <div class="card-body">
                    <form id="salle-form" action="{{ route('defauts.update') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="card shadow-none">
                            <div class="card-body">
                                <div id="categories-container">
                                    @if (count($categories) > 0)
                                        @foreach ($categories as $categoryName => $categoryQuestions)
                                            <div class="category-section mb-5 bg-light p-2"
                                                data-category="{{ $categoryName }}">
                                                <div
                                                    class="category-header d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <!-- Changed from h6 to input field -->
                                                        <textarea class="form-control form-control-sm border-0 bg-light category-name-input fw-bold"
                                                            style="font-size: 1rem; resize: none; white-space: pre-wrap; word-break: break-word; transition: min-height 0.2s ease; min-width: 400px; "
                                                            autocorrect="off" spellcheck="false" placeholder="Nom de la catégorie" oninput="autoResizeTextarea(this)"
                                                            rows="1">{{ $categoryName }}</textarea>
                                                        <span class="badge bg-secondary">{{ count($categoryQuestions) }}
                                                            question(s)</span>
                                                    </div>
                                                    <div class="d-flex gap-2">
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-danger remove-category"
                                                            data-category="{{ $categoryName }}">
                                                            <i class="mdi mdi-trash-can-outline me-1"></i>Supprimer
                                                            catégorie
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="questions-container sortable-questions"
                                                    data-category="{{ $categoryName }}">
                                                    @foreach ($categoryQuestions as $index => $defaut)
                                                        <div class="question-card mb-4 card border shadow-sm position-relative"
                                                            data-question-id="{{ $defaut->question->id }}"
                                                            data-category="{{ $categoryName }}">
                                                            <div
                                                                class="question-drag-handle position-absolute top-0 start-0 mt-2 ms-2 text-muted cursor-move p-2 rounded-circle">
                                                                <i class="mdi mdi-drag-vertical fs-5"></i>
                                                            </div>

                                                            <div class="card-body">
                                                                <div
                                                                    class="d-flex justify-content-between align-items-center mb-3 ps-3">
                                                                    <textarea name="questions[{{ $defaut->question->id }}][intitule]" autocorrect="off" spellcheck="false"
                                                                        class="form-control form-control-lg border-0 px-0 bg-transparent fs-4 fw-semibold question-title-input flex-grow-1"
                                                                        style="resize: none; white-space: pre-wrap; word-break: break-word; min-height: 3.5rem; transition: min-height 0.2s ease;"
                                                                        placeholder="Titre de la question" rows="1">{{ $defaut->question->intitule }}</textarea>

                                                                    <div class="form-check form-switch ms-3">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            name="questions[{{ $defaut->question->id }}][obligatoire]"
                                                                            id="obligatoire-{{ $defaut->question->id }}"
                                                                            {{ $defaut->question->obligatoire ? 'checked' : '' }}>
                                                                        <label class="form-check-label"
                                                                            for="obligatoire-{{ $defaut->question->id }}">
                                                                            <span
                                                                                class="badge {{ $defaut->question->obligatoire ? 'bg-danger' : 'bg-secondary' }}">Obligatoire</span>
                                                                        </label>
                                                                    </div>
                                                                </div>

                                                                <input type="hidden"
                                                                    name="questions[{{ $defaut->question->id }}][id]"
                                                                    value="{{ $defaut->question->id }}">
                                                                <input type="hidden"
                                                                    name="questions[{{ $defaut->question->id }}][categorie]"
                                                                    value="{{ $categoryName }}">
                                                                <input type="hidden"
                                                                    name="questions[{{ $defaut->question->id }}][index_in_categorie]"
                                                                    class="question-category-position"
                                                                    value="{{ $defaut->question->index_in_categorie }}">

                                                                {{-- Question content --}}
                                                                <div class="question-content ps-3">
                                                                    <div class="d-flex align-items-center gap-3 mb-4">
                                                                        <span class="text-muted small">Type:</span>
                                                                        <select
                                                                            name="questions[{{ $defaut->question->id }}][type_id]"
                                                                            class="form-select form-select-sm w-auto question-type-select"
                                                                            style="max-width: 200px;">
                                                                            <option value="" disabled>Sélectionner un
                                                                                type</option>
                                                                            @foreach ($types as $type)
                                                                                <option @selected(old('questions.' . $defaut->question->id . '.type_id', $defaut->question->type_id) == $type->id)
                                                                                    value="{{ $type->id }}">
                                                                                    {{ $type->nom }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>

                                                                    <div class="choices-container mt-3"
                                                                        id="choices-for-question-{{ $defaut->question->id }}"
                                                                        style="{{ $defaut->question->type_id != 2 ? 'display: none;' : '' }}">
                                                                        @if ($defaut->question->type_id == 2)
                                                                            <div class="d-flex flex-column gap-2">
                                                                                @foreach ($defaut->question->choices as $choiceIndex => $choice)
                                                                                    <div
                                                                                        class="choice-entry d-flex align-items-center gap-2">
                                                                                        <span class="text-muted">
                                                                                            <i
                                                                                                class="mdi mdi-circle-small align-middle"></i>
                                                                                        </span>
                                                                                        <input type="hidden"
                                                                                            name="questions[{{ $defaut->question->id }}][choices][{{ $choiceIndex }}][id]"
                                                                                            value="{{ $choice->id ?? '' }}">
                                                                                        <input
                                                                                            name="questions[{{ $defaut->question->id }}][choices][{{ $choiceIndex }}][valeur]"
                                                                                            value="{{ $choice->valeur }}"
                                                                                            class="form-control w-auto form-control-sm"
                                                                                            style="max-width: 50ch; min-width: 35ch; width: auto !important;"
                                                                                            placeholder="Option {{ $loop->iteration }}">
                                                                                        <button type="button"
                                                                                            class="btn btn-sm btn-link text-danger remove-choice">
                                                                                            <i
                                                                                                class="mdi mdi-close-thick"></i>
                                                                                        </button>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        @endif
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-outline-primary mt-3 add-choice-option">
                                                                            <i class="mdi mdi-plus me-1"></i>Ajouter une
                                                                            option
                                                                        </button>
                                                                    </div>

                                                                    <div
                                                                        class="question-actions mt-4 pt-3 border-top d-flex gap-2">
                                                                        <button type="button"
                                                                            class="btn btn-icon btn-sm btn-outline-secondary move-up-btn">
                                                                            <i class="mdi mdi-arrow-up-bold"></i>
                                                                        </button>
                                                                        <button type="button"
                                                                            class="btn btn-icon btn-sm btn-outline-secondary move-down-btn">
                                                                            <i class="mdi mdi-arrow-down-bold"></i>
                                                                        </button>
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-outline-danger ms-auto remove-question">
                                                                            <i
                                                                                class="mdi mdi-trash-can-outline me-1"></i>Supprimer
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <div class="d-flex justify-content-center mt-3">
                                                    <button type="button"
                                                        class="btn btn-sm btn-primary add-question-to-category"
                                                        data-category="{{ $categoryName }}">
                                                        <i class="mdi mdi-plus me-1"></i>Ajouter une question
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="alert alert-info text-center">
                                            <i class="mdi mdi-information-outline me-2"></i>
                                            Aucune question par défaut. Cliquez ci-dessus pour ajouter une catégorie.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('evaluations.index') }}" type="button"
                            class="btn btn-light d-flex align-items-center justify-content-center gap-2">
                            <i class="ri-arrow-left-line label-icon"></i> Annuler
                        </a>
                        <button type="submit" form="salle-form"
                            class="btn btn-success d-flex align-items-center justify-content-center gap-2">
                            <i class="ri-save-line label-icon align-middle"></i>
                            <span class="text-btn">Enregistrer</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Question Template -->
    <div id="question-template" style="display: none;">
        @include('admin.evaluations.partials.question-template')
    </div>

    <!-- Category Template -->
    <div id="category-template" style="display: none;">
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
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        function autoResizeTextarea(textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = textarea.scrollHeight + 'px';
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.category-name-textarea').forEach(textarea => {
                autoResizeTextarea(textarea);
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            let questionIdCounter = {{ $defauts->max('question.id') ?? 0 }} + 1;
            let allCategories = @json($allCategories->toArray());

            // Initialize Sortable for each category
            function initializeSortable() {
                $('.sortable-questions').each(function() {
                    new Sortable(this, {
                        handle: '.question-drag-handle',
                        animation: 150,
                        ghostClass: 'opacity-50',
                        group: {
                            name: 'questions',
                            pull: false, // Don't allow pulling from this list
                            put: false // Don't allow putting into this list from other categories
                        },
                        onUpdate: function(evt) {
                            updateQuestionIndexesInCategory(evt.to);
                        }
                    });
                });
            }

            // Initialize sortable on page load
            initializeSortable();

            // Update question indexes within a specific category
            function updateQuestionIndexesInCategory(container) {
                const category = $(container).data('category');
                $(container).find('.question-card').each(function(index) {
                    $(this).find('.question-category-position').val(index);
                });

                // Update category count
                const count = $(container).find('.question-card').length;
                $(`.category-section[data-category="${category}"] .category-count`).text(`${count} question(s)`);
            }

            // Update all category counts
            function updateAllCategoryCounts() {
                $('.category-section').each(function() {
                    const category = $(this).data('category');
                    const count = $(this).find('.question-card').length;
                    $(this).find('.category-count').text(`${count} question(s)`);
                });
            }

            // Add new category
            $('#add-category-btn').click(function() {
                Swal.fire({
                    title: 'Nouvelle catégorie',
                    input: 'text',
                    inputLabel: 'Nom de la nouvelle catégorie',
                    inputPlaceholder: 'Entrez un nom ici',
                    showCancelButton: true,
                    confirmButtonText: 'Créer',
                    cancelButtonText: 'Annuler',
                    customClass: {
                        input: 'swal2-input-full',
                        popup: 'swal2-popup-custom'
                    },
                    inputValidator: (value) => {
                        if (!value || !value.trim()) {
                            return 'Le nom ne peut pas être vide';
                        }
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const categoryName = result.value.trim();

                        // Check if category already exists
                        if ($(`.category-section[data-category="${categoryName}"]`).length > 0) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Doublon',
                                text: 'Cette catégorie existe déjà!',
                            });
                            return;
                        }

                        // Add to categories array
                        if (!allCategories.includes(categoryName)) {
                            allCategories.push(categoryName);
                            updateCategoryDropdowns();
                        }

                        // Create new category section
                        const categoryHtml = $('#category-template').html()
                            .replace(/__CATEGORY_NAME__/g, categoryName);

                        $('#categories-container').append(categoryHtml);

                        // Initialize sortable for the new category
                        initializeSortable();
                    }
                });
            });

            // Remove category
            $(document).on('click', '.remove-category', function() {
                const category = $(this).data('category');
                const $categorySection = $(`.category-section[data-category="${category}"]`);
                const questionCount = $categorySection.find('.question-card').length;

                const confirmationMessage = questionCount > 0 ?
                    `Cette catégorie contient ${questionCount} question${questionCount > 1 ? 's' : ''}. Êtes-vous sûr de vouloir la supprimer?` :
                    `Êtes-vous sûr de vouloir supprimer cette catégorie ?`;

                Swal.fire({
                    title: 'Confirmer la suppression',
                    text: confirmationMessage,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler',
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $categorySection.remove();

                        // Remove from categories array
                        allCategories = allCategories.filter(cat => cat !== category);
                        updateCategoryDropdowns();

                        Swal.fire({
                            title: 'Supprimé!',
                            text: 'La catégorie a été supprimée.',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                });
            });

            // Update category name
            $(document).on('blur', '.category-name-input', function() {
                const $input = $(this);
                const oldCategory = $input.closest('.category-section').data('category');
                const newCategory = $input.val().trim();

                if (newCategory && newCategory !== oldCategory) {
                    // Check if new name already exists
                    if ($(`.category-section[data-category="${newCategory}"]`).length > 0) {
                        alert('Cette catégorie existe déjà!');
                        $input.val(oldCategory);
                        return;
                    }

                    // Update category name throughout the section
                    const $section = $input.closest('.category-section');
                    $section.attr('data-category', newCategory);
                    $section.find('[data-category]').attr('data-category', newCategory);
                    $section.find('.questions-container').attr('data-category', newCategory);
                    $section.find('.add-question-to-category').attr('data-category', newCategory);

                    // Update all questions in this category
                    $section.find('.question-card').each(function() {
                        $(this).attr('data-category', newCategory);
                        $(this).find('input[name*="[categorie]"]').val(newCategory);
                    });

                    // Update categories array
                    const index = allCategories.indexOf(oldCategory);
                    if (index > -1) {
                        allCategories[index] = newCategory;
                    } else {
                        allCategories.push(newCategory);
                    }
                    updateCategoryDropdowns();
                }
            });

            // Add question to specific category
            $(document).on('click', '.add-question-to-category', function() {
                const category = $(this).data('category');
                const questionId = questionIdCounter++;

                // Get template and replace placeholders
                let questionHtml = $('#question-template').html()
                    .replace(/__INDEX__/g, questionId);

                // Create question element and set category
                const $newQuestion = $(questionHtml);
                $newQuestion.attr('data-category', category);
                $newQuestion.find('input[name*="[categorie]"]').val(category);
                $newQuestion.find('select[name*="[categorie]"]').val(category);

                // Update name attributes to use question ID instead of index
                $newQuestion.find('[name]').each(function() {
                    const name = $(this).attr('name').replace(/questions\[__INDEX__\]/g,
                        `questions[${questionId}]`);
                    $(this).attr('name', name);
                });

                // Update IDs
                $newQuestion.find('[id*="__INDEX__"]').each(function() {
                    const id = $(this).attr('id').replace(/__INDEX__/g, questionId);
                    $(this).attr('id', id);
                });
                $newQuestion.find('[for*="__INDEX__"]').each(function() {
                    const forAttr = $(this).attr('for').replace(/__INDEX__/g, questionId);
                    $(this).attr('for', forAttr);
                });

                // Add to category container
                $(`.sortable-questions[data-category="${category}"]`).append($newQuestion);

                // Update category position indexes
                updateQuestionIndexesInCategory($(`.sortable-questions[data-category="${category}"]`)[0]);
            });

            // Update category dropdowns in question template
            function updateCategoryDropdowns() {
                // This would typically update any category dropdowns in the question forms
                // Since we're using fixed categories per section, this might not be needed
                // but keeping for potential future use
            }

            // Move up/down within category
            $(document).on('click', '.move-up-btn, .move-down-btn', function() {
                const $card = $(this).closest('.question-card');
                const $container = $card.closest('.sortable-questions');

                if ($(this).hasClass('move-up-btn')) {
                    const $prev = $card.prev('.question-card');
                    if ($prev.length) {
                        $card.insertBefore($prev);
                    }
                } else {
                    const $next = $card.next('.question-card');
                    if ($next.length) {
                        $card.insertAfter($next);
                    }
                }

                updateQuestionIndexesInCategory($container[0]);
            });

            // Question type change handler
            $(document).on('change', '.question-type-select', function() {
                const $select = $(this);
                const $questionCard = $select.closest('.question-card');
                const $choicesContainer = $questionCard.find('.choices-container');
                const typeId = $select.val();

                if (typeId == 2) {
                    $choicesContainer.show();
                    if ($choicesContainer.find('.d-flex.flex-column.gap-2').length === 0) {
                        $choicesContainer.prepend('<div class="d-flex flex-column gap-2"></div>');
                    }
                } else {
                    $choicesContainer.hide();
                }
            });

            // Remove question
            $(document).on('click', '.remove-question', function() {
                const $card = $(this).closest('.question-card');
                const $container = $card.closest('.sortable-questions');
                $card.remove();
                updateQuestionIndexesInCategory($container[0]);
            });

            // Add choice option
            $(document).on('click', '.add-choice-option', function() {
                const $button = $(this);
                const $questionCard = $button.closest('.question-card');
                const questionId = $questionCard.find('input[name*="[id]"]').val() ||
                    $questionCard.find('textarea[name*="[intitule]"]').attr('name').match(
                        /questions\[([^\]]+)\]/)[1];
                const $container = $button.prev('.d-flex.flex-column.gap-2');
                const choiceIndex = $container.children('.choice-entry').length;

                const choiceHtml = `
                    <div class="choice-entry d-flex align-items-center gap-2">
                        <span class="text-muted">
                            <i class="mdi mdi-circle-small align-middle"></i>
                        </span>
                        <input type="text" 
                               name="questions[${questionId}][choices][${choiceIndex}][valeur]"
                               class="form-control w-auto form-control-sm"
                               style="max-width: 50ch; min-width: 35ch; width: auto !important;"
                               placeholder="Option ${choiceIndex + 1}">
                        <button type="button" class="btn btn-sm btn-link text-danger remove-choice">
                            <i class="mdi mdi-close-thick"></i>
                        </button>
                    </div>`;

                $container.append(choiceHtml);
            });

            // Remove choice and reindex
            $(document).on('click', '.remove-choice', function() {
                const $choice = $(this).closest('.choice-entry');
                const $container = $choice.closest('.d-flex.flex-column.gap-2');
                const $questionCard = $choice.closest('.question-card');
                const questionId = $questionCard.find('input[name*="[id]"]').val() ||
                    $questionCard.find('textarea[name*="[intitule]"]').attr('name').match(
                        /questions\[([^\]]+)\]/)[1];

                $choice.remove();

                // Reindex remaining choices
                $container.find('.choice-entry').each(function(index) {
                    $(this).find('input[name*="[valeur]"]').attr('name',
                        `questions[${questionId}][choices][${index}][valeur]`);
                    $(this).find('input[name*="[id]"]').attr('name',
                        `questions[${questionId}][choices][${index}][id]`);
                    $(this).find('input[type="text"]').attr('placeholder', `Option ${index + 1}`);
                });
            });

            // Initialize existing elements
            $('.question-type-select').each(function() {
                $(this).trigger('change');
            });

            // Auto-resize textareas
            $(document).on('input', '.question-title-input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });

            // Initialize heights on load
            $('.question-title-input').each(function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });

            // Initial category count update
            updateAllCategoryCounts();
        });
    </script>
@endsection
