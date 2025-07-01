@php
    $layout = 'layouts.master-other';

    if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')) {
        $layout = 'layouts.master';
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

        .category-order-controls {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .category-order-btn {
            width: 32px;
            height: 32px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }

        .category-order-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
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
                                        @foreach ($allCategories as $categoryName)
                                            <div class="category-section mb-5 bg-light p-2"
                                                data-category="{{ $categoryName }}">
                                                <div
                                                    class="category-header d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <textarea class="form-control form-control-sm border-0 bg-light category-name-input fw-bold"
                                                            style="font-size: 1rem; resize: none; white-space: pre-wrap; word-break: break-word; transition: min-height 0.2s ease; min-width: 400px; "
                                                            autocorrect="off" spellcheck="false" placeholder="Nom de la catégorie" oninput="autoResizeTextarea(this)"
                                                            rows="1" data-full-name="{{ $categoryName }}">{{ preg_replace('/^\d+\.\s*/', '', $categoryName) }}</textarea>
                                                        <span
                                                            class="badge bg-secondary category-count">{{ count($categories[$categoryName]) }}
                                                            question(s)</span>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        {{-- Category order controls --}}
                                                        <div class="category-order-controls"
                                                            style="display: flex; flex-direction: column; gap: 2px;">
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-secondary move-category-up"
                                                                style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center; border-radius: 4px;"
                                                                title="Déplacer vers le haut">
                                                                <i class="mdi mdi-arrow-up-bold"></i>
                                                            </button>
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-secondary move-category-down"
                                                                style="width: 32px; height: 32px; padding: 0; display: flex; align-items: center; justify-content: center; border-radius: 4px;"
                                                                title="Déplacer vers le bas">
                                                                <i class="mdi mdi-arrow-down-bold"></i>
                                                            </button>
                                                        </div>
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
                                                    @foreach ($categories[$categoryName] as $index => $defaut)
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
        @include('admin.evaluations.partials.question-template', ['allChoices' => $allChoices])
    </div>

    <!-- Category Template -->
    <div id="category-template" style="display: none;">
        @include('admin.evaluations.partials.category-template')
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        // Fonction pour ajuster la hauteur des inputs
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
        // Helper function to extract category name without number
        function getCategoryDisplayName(fullCategoryName) {
            return fullCategoryName.replace(/^\d+\.\s*/, '').trim();
        }

        // Helper function to extract category number
        function getCategoryNumber(fullCategoryName) {
            const match = fullCategoryName.match(/^(\d+)\./);
            return match ? parseInt(match[1]) : 0;
        }

        // Helper function to create full category name with number
        function createFullCategoryName(number, displayName) {
            return `${number}. ${displayName}`;
        }

        function updateCategoryNumbers() {
            $('.category-section').each(function(index) {
                const $section = $(this);
                const currentFullName = $section.find('.category-name-input').data('full-name');
                const displayName = getCategoryDisplayName(currentFullName);
                const newNumber = index + 1;
                const newFullName = `${newNumber}. ${displayName}`;

                // Update data attributes
                $section.find('.category-name-input')
                    .data('full-name', newFullName);

                // Update DOM attributes
                $section.attr('data-category', newFullName);
                updateCategorySectionAttributes($section, newFullName);
            });
        }

        // Function to update category display names throughout the interface
        function updateCategoryDisplayNames() {
            $('.category-name-input').each(function() {
                const $input = $(this);
                const fullName = $input.val();
                const displayName = getCategoryDisplayName(fullName);

                // Store the full name in a data attribute
                $input.data('full-name', fullName);
                // Show only the display name to the user
                $input.val(displayName);
            });
        }

        function reorderCategories() {
            const $container = $('#categories-container');
            const $categories = $container.find('.category-section').toArray();

            // Sort categories by their number
            $categories.sort((a, b) => {
                const aName = $(a).find('.category-name-input').data('full-name') || $(a).find(
                    '.category-name-input').val();
                const bName = $(b).find('.category-name-input').data('full-name') || $(b).find(
                    '.category-name-input').val();
                return getCategoryNumber(aName) - getCategoryNumber(bName);
            });

            // Reorder DOM elements
            $categories.forEach(category => {
                $container.append(category);
            });

            // Update button states
            updateCategoryOrderButtons();
        }
        // Function to update category order button states
        function updateCategoryOrderButtons() {
            $('.category-section').each(function(index, element) {
                const $section = $(element);
                const $moveUpBtn = $section.find('.move-category-up');
                const $moveDownBtn = $section.find('.move-category-down');
                const totalCategories = $('.category-section').length;

                // Disable move up for first category
                $moveUpBtn.prop('disabled', index === 0);

                // Disable move down for last category
                $moveDownBtn.prop('disabled', index === totalCategories - 1);
            });
        }

        // Function to move category down
        function moveCategoryDown($categorySection) {
            const $nextSection = $categorySection.next('.category-section');
            if ($nextSection.length) {
                $categorySection.insertAfter($nextSection);
                updateCategoryNumbers();
                updateCategoryOrderButtons();
            }
        }

        // Function to move category up
        function moveCategoryUp($categorySection) {
            const $prevSection = $categorySection.prev('.category-section');
            if ($prevSection.length) {
                $categorySection.insertBefore($prevSection);
                updateCategoryNumbers();
                updateCategoryOrderButtons();
            }
        }

        // Function to update all attributes in a category section
        function updateCategorySectionAttributes($section, newFullName) {
            const displayName = getCategoryDisplayName(newFullName);

            // Update all relevant attributes
            $section.attr('data-category', newFullName);
            $section.find('.questions-container').attr('data-category', newFullName);
            $section.find('.add-question-to-category').attr('data-category', newFullName);
            $section.find('.remove-category').attr('data-category', newFullName);

            // Update questions in this category
            $section.find('.question-card').each(function() {
                $(this).attr('data-category', newFullName);
                $(this).find('input[name*="[categorie]"]').val(newFullName);
            });

            // Update input display
            $section.find('.category-name-input').val(displayName);
        }

        // Event handlers for category reordering
        $(document).on('click', '.move-category-up', function() {
            const $categorySection = $(this).closest('.category-section');
            moveCategoryUp($categorySection);
        });

        $(document).on('click', '.move-category-down', function() {
            const $categorySection = $(this).closest('.category-section');
            moveCategoryDown($categorySection);
        });

        function initializeCategoryDisplay() {
            // Set initial numbers and data attributes
            $('.category-section').each(function(index) {
                const $section = $(this);
                const currentName = $section.attr('data-category');
                const currentNumber = getCategoryNumber(currentName) || index + 1;
                const displayName = getCategoryDisplayName(currentName);
                const fullName = `${currentNumber}. ${displayName}`;

                $section.find('.category-name-input')
                    .data('full-name', fullName)
                    .val(displayName);

                $section.attr('data-category', fullName);
            });

            updateCategoryNumbers();
            updateCategoryOrderButtons();
        }

        $(document).on('submit', '#salle-form', function() {
            // Before submitting, restore the full category names in the inputs
            $('.category-name-input').each(function() {
                const $input = $(this);
                const displayName = $input.val().trim();
                const fullName = $input.data('full-name');
                const number = getCategoryNumber(fullName);

                $input.val(`${number}. ${displayName}`);
            });
        });

        $(document).ready(function() {
            initializeCategoryDisplay();
        });
    </script>
    <script>
        $(document).ready(function() {
            let questionIdCounter = {{ $defauts->max('question.id') ?? 0 }} + 1;
            let allCategories = @json($allCategories->toArray());
            let allChoices = @json($allChoices ?? []);

            // Initialize Sortable for each category
            function initializeSortable() {
                $('.sortable-questions').each(function() {
                    new Sortable(this, {
                        handle: '.question-drag-handle',
                        animation: 150,
                        ghostClass: 'opacity-50',
                        group: {
                            name: 'questions',
                            pull: false,
                            put: false
                        },
                        onUpdate: function(evt) {
                            updateQuestionIndexesInCategory(evt.to);
                        }
                    });
                });
            }

            // Function to populate choices for checkbox questions
            function populateCheckboxChoices($questionCard, questionId) {
                const $choicesContainer = $questionCard.find('.choices-container');
                let $choicesDiv = $choicesContainer.find('.d-flex.flex-column.gap-2');

                // If the choices div doesn't exist, create it
                if ($choicesDiv.length === 0) {
                    const choicesDivHtml = '<div class="d-flex flex-column gap-2"></div>';
                    $choicesContainer.prepend(choicesDivHtml);
                    $choicesDiv = $choicesContainer.find('.d-flex.flex-column.gap-2');
                }

                // Clear existing choices first
                $choicesDiv.empty();

                // Only populate if we have allChoices
                if (allChoices && allChoices.length > 0) {
                    allChoices.forEach(function(choice, index) {
                        const choiceHtml = `
                <div class="choice-entry d-flex align-items-center gap-2">
                    <span class="text-muted">
                        <i class="mdi mdi-circle-small align-middle"></i>
                    </span>
                    <input type="hidden"
                           name="questions[${questionId}][choices][${index}][id]"
                           value="${choice.id || ''}">
                    <input type="text"
                           name="questions[${questionId}][choices][${index}][valeur]"
                           value="${choice.valeur || choice.label || choice.name || choice}"
                           class="form-control w-auto form-control-sm"
                           style="max-width: 50ch; min-width: 35ch; width: auto !important;"
                           placeholder="Option ${index + 1}">
                    <button type="button" class="btn btn-sm btn-link text-danger remove-choice">
                        <i class="mdi mdi-close-thick"></i>
                    </button>
                </div>`;
                        $choicesDiv.append(choiceHtml);
                    });
                }
            }

            // Updated question type change handler
            $(document).on('change', '.question-type-select', function() {
                const $select = $(this);
                const $questionCard = $select.closest('.question-card');
                const $choicesContainer = $questionCard.find('.choices-container');
                const typeId = $select.val();

                // Get question ID for naming - handle both existing and new questions
                let questionId = $questionCard.find('input[name*="[id]"]').val();
                if (!questionId) {
                    // For new questions, extract from the name attribute
                    const nameMatch = $questionCard.find('textarea[name*="[intitule]"]').attr('name');
                    if (nameMatch) {
                        questionId = nameMatch.match(/questions\[([^\]]+)\]/)[1];
                    }
                }

                // console.log('Type changed to:', typeId, 'for question:', questionId); // Debug log

                if (typeId == 2) { // Checkbox type
                    $choicesContainer.show();

                    // Always populate choices when switching to checkbox type
                    if (questionId) {
                        // console.log('Populating choices for question:', questionId); // Debug log
                        populateCheckboxChoices($questionCard, questionId);
                    }
                } else {
                    $choicesContainer.hide();
                    // Clear choices when not checkbox type
                    const $choicesDiv = $choicesContainer.find('.d-flex.flex-column.gap-2');
                    $choicesDiv.empty();
                }
            });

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
                const $section = $input.closest('.category-section');
                const currentFullName = $input.data('full-name');
                const newDisplayName = $input.val().trim();

                if (newDisplayName && currentFullName) {
                    const currentNumber = getCategoryNumber(currentFullName);
                    const newFullName = createFullCategoryName(currentNumber, newDisplayName);

                    // Check if new name already exists (comparing display names)
                    let nameExists = false;
                    $('.category-section').each(function() {
                        if (this !== $section[0]) {
                            const otherFullName = $(this).find('.category-name-input').data(
                                'full-name');
                            const otherDisplayName = getCategoryDisplayName(otherFullName);
                            if (otherDisplayName.toLowerCase() === newDisplayName.toLowerCase()) {
                                nameExists = true;
                                return false;
                            }
                        }
                    });

                    if (nameExists) {
                        alert('Cette catégorie existe déjà!');
                        $input.val(getCategoryDisplayName(currentFullName));
                        return;
                    }

                    // Update the full name and section attributes
                    $input.data('full-name', newFullName);
                    updateCategorySectionAttributes($section, newFullName);

                    // Update categories array
                    const oldDisplayName = getCategoryDisplayName(currentFullName);
                    const index = allCategories.indexOf(currentFullName);
                    if (index > -1) {
                        allCategories[index] = newFullName;
                    }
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

                // Get question ID for naming - handle both existing and new questions
                let questionId = $questionCard.find('input[name*="[id]"]').val();
                if (!questionId) {
                    // For new questions, extract from the name attribute
                    const nameMatch = $questionCard.find('textarea[name*="[intitule]"]').attr('name');
                    if (nameMatch) {
                        questionId = nameMatch.match(/questions\[([^\]]+)\]/)[1];
                    }
                }

                // console.log('Type changed to:', typeId, 'for question:', questionId); // Debug log

                if (typeId == 2) { // Checkbox type
                    $choicesContainer.show();

                    // Check if choices container is empty (no existing choices)
                    const $choicesDiv = $choicesContainer.find('.d-flex.flex-column.gap-2');
                    const hasExistingChoices = $choicesDiv.find('.choice-entry').length > 0;

                    // console.log('Has existing choices:', hasExistingChoices); // Debug log
                    // console.log('Choices div found:', $choicesDiv.length); // Debug log
                    // console.log('allChoices:', allChoices); // Debug log

                    // Only populate if there are no existing choices and we have questionId
                    if (!hasExistingChoices && questionId) {
                        // console.log('Populating choices for question:', questionId); // Debug log
                        populateCheckboxChoices($questionCard, questionId);
                    }
                } else {
                    $choicesContainer.hide();
                    // Clear choices when not checkbox type
                    const $choicesDiv = $choicesContainer.find('.d-flex.flex-column.gap-2');
                    $choicesDiv.empty();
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
                const $container = $questionCard.find('.choices-container .d-flex.flex-column.gap-2');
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

            // Initialize existing elements - IMPORTANT: This handles existing checkbox questions
            $('.question-type-select').each(function() {
                const $select = $(this);
                const $questionCard = $select.closest('.question-card');
                const typeId = $select.val();

                if (typeId == 2) { // If it's already a checkbox type
                    const $choicesContainer = $questionCard.find('.choices-container');
                    const $choicesDiv = $choicesContainer.find('.d-flex.flex-column.gap-2');
                    const hasExistingChoices = $choicesDiv.find('.choice-entry').length > 0;

                    // Show the container
                    $choicesContainer.show();

                    // If no existing choices, populate with allChoices
                    if (!hasExistingChoices) {
                        const questionId = $questionCard.find('input[name*="[id]"]').val() ||
                            $questionCard.find('textarea[name*="[intitule]"]').attr('name').match(
                                /questions\[([^\]]+)\]/)[1];
                        populateCheckboxChoices($questionCard, questionId);
                    }
                }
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
