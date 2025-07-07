@php
    $layout = 'layouts.master-other';

    if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER')) {
        $layout = 'layouts.master';
    }
@endphp

@extends($layout)

@section('title', 'Gestion des évaluations')

@section('content')

    @include('components.breadcrumb', [
        'title' => $titlepage ?? 'Gestion des évaluations',
        'li_1' => $title ?? 'Évaluations',
        'route' => route('evaluations.index'),
        'subtitle' => $titlepage ?? 'Création',
    ])

    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Créer une évaluation
                    </div>
                </div>
                <div class="card-body">

                    {{-- Formulaire de création --}}
                    <form id="salle-form" action="{{ route('evaluations.store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="card mb-4">
                            <div class="card-header">
                                <h4 class="card-title">Informations de base</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">

                                    {{-- Titre de l'évaluation --}}
                                    <div class="col-12 mb-3">
                                        <label for="titre" class="form-label">
                                            Titre de l'évaluation <span class="text-danger">*</span>
                                        </label>
                                        <input name="titre" value="{{ old('titre') }}"
                                            class="form-control @error('titre') is-invalid @enderror" id="titre"
                                            placeholder="Entrez le titre de l'évaluation">
                                        @error('titre')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    {{-- Date d'expiration --}}
                                    <div class="col-12 mb-3">
                                        <label for="date_expiration" class="form-label">
                                            Date expiration
                                        </label>
                                        <input name="date_expiration" value="{{ old('date_expiration') }}"
                                            data-provider="flatpickr" data-date-format="d M, Y"
                                            {{-- Consider making minDate dynamic or removing if not strictly needed --}}
                                            class="form-control @error('date_expiration') is-invalid @enderror"
                                            id="date_expiration" placeholder="Entrez la date d'expiration de l'évaluation">
                                        @error('date_expiration')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    {{-- Description --}}
                                    <div class="col-12 mb-3">
                                        <label for="description" class="form-label">
                                            Description <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" id="description"
                                            rows="3" placeholder="Décrivez cette évaluation">{{ old('description') }}</textarea>
                                        @error('description')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    {{-- Cours concerné --}}
                                    <div class="col-12">
                                        <label for="cour" class="form-label">
                                            Cours concerné <span class="text-danger">*</span>
                                        </label>
                                        <select name="cour_id" id="cour"
                                            class="form-control @error('cour_id') is-invalid @enderror" data-choices
                                            data-choices-search-true>
                                            <option value="" selected disabled>Sélectionner un cours</option>
                                            @foreach ($cours as $cour)
                                                <option value="{{ $cour->id }}" @selected(old('cour_id') == $cour->id)>
                                                    {{ $cour->ue->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('cour_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h4 class="card-title mb-0">Questions d'évaluation</h4>
                            </div>
                            <div class="card-body">
                                <div class="questions-container" id="sortable-questions">
                                    {{-- Replace the existing questions loop section with this fixed version --}}
                                    @if (count($defauts) > 0)
                                        @foreach ($defauts as $index => $defaut)
                                            <div class="question-card mb-4 border rounded p-3 position-relative"
                                                data-question-id="{{ $defaut->question->id }}">
                                                <div class="question-drag-handle position-absolute top-0 start-0 mt-2 ms-2 text-muted cursor-move p-1"
                                                    title="Réorganiser">
                                                    <i class="mdi mdi-drag-vertical fs-5"></i>
                                                </div>

                                                <div class="d-flex justify-content-between align-items-center mb-3 ps-4">
                                                    <input name="questions[{{ $index }}][intitule]"
                                                        value="{{ $defaut->question->intitule }}"
                                                        class="form-control form-control-lg border-0 h5 mb-0 question-title-input flex-grow-1"
                                                        placeholder="Titre de la question">

                                                    <div class="form-check form-switch ms-3">
                                                        <input class="form-check-input" type="checkbox"
                                                            name="questions[{{ $index }}][obligatoire]"
                                                            id="obligatoire-{{ $index }}"
                                                            {{ $defaut->question->obligatoire ? 'checked' : '' }}>
                                                        <label class="form-check-label"
                                                            for="obligatoire-{{ $index }}">
                                                            <span class="badge bg-danger">Obligatoire</span>
                                                        </label>
                                                    </div>
                                                </div>

                                                <input type="hidden" name="questions[{{ $index }}][id]"
                                                    value="{{ $defaut->question->id }}">
                                                <input type="hidden" name="questions[{{ $index }}][position]"
                                                    class="question-position" value="{{ $index }}">

                                                {{-- Question content --}}
                                                <div class="question-content ps-4">
                                                    <div class="d-flex align-items-center gap-3 mb-3">
                                                        <p class="text-muted small mb-0">
                                                            Type de question:
                                                        </p>
                                                        <select name="questions[{{ $index }}][type_id]"
                                                            class="form-select form-select-sm w-auto question-type-select @error('questions.' . $index . '.type_id') is-invalid @enderror"
                                                            data-question-index="{{ $index }}">
                                                            <option value="" disabled>Sélectionner un type</option>
                                                            @foreach ($types as $type)
                                                                <option @selected(old('questions.' . $index . '.type_id', $defaut->question->type_id) == $type->id)
                                                                    value="{{ $type->id }}">
                                                                    {{ $type->nom }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('questions.' . $index . '.type_id')
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                    <div class="choices-container mt-3"
                                                        id="choices-for-question-{{ $index }}"
                                                        style="{{ $defaut->question->type_id != 2 ? 'display: none;' : '' }}">
                                                        @if ($defaut->question->type_id == 2 && !empty($defaut->question->choices))
                                                            <p class="text-muted small mb-2">Options de réponse:</p>
                                                            <div class="row g-2">
                                                                @foreach ($defaut->question->choices as $choiceIndex => $choice)
                                                                    <div class="col-md-4 col-sm-6 choice-entry"
                                                                        data-choice-index="{{ $choiceIndex }}">
                                                                        <div
                                                                            class="input-group input-group-sm choice-input-group">
                                                                            <span class="input-group-text bg-light">
                                                                                <i class="mdi mdi-circle-small"></i>
                                                                            </span>

                                                                            <input type="hidden"
                                                                                name="questions[{{ $index }}][choices][{{ $choiceIndex }}][id]"
                                                                                value="{{ $choice->id ?? '' }}">

                                                                            <input 
                                                                                name="questions[{{ $index }}][choices][{{ $choiceIndex }}][valeur]"
                                                                                value="{{ $choice->valeur }}"
                                                                                class="form-control border-start-0"
                                                                                placeholder="Option {{ $loop->iteration }}">
                                                                            <button type="button"
                                                                                class="btn btn-outline-secondary btn-sm remove-choice"
                                                                                title="Supprimer cette option">
                                                                                <i class="mdi mdi-close"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <p class="text-muted small mb-2">Options de réponse:</p>
                                                            <div class="row g-2"></div>
                                                        @endif
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-primary mt-2 add-choice-option">
                                                            <i class="mdi mdi-plus"></i> Ajouter une option
                                                        </button>
                                                    </div>

                                                    <div
                                                        class="question-actions mt-4 pt-3 border-top d-flex align-items-center gap-2">
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-secondary move-up-btn"
                                                            title="Monter la question">
                                                            <i class="mdi mdi-arrow-up-bold"></i> <span>Monter</span>
                                                        </button>
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-secondary move-down-btn"
                                                            title="Descendre la question">
                                                            <i class="mdi mdi-arrow-down-bold"></i> <span>Descendre</span>
                                                        </button>
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-danger remove-question ms-auto"
                                                            title="Supprimer cette question">
                                                            <i class="mdi mdi-trash-can-outline"></i> Supprimer
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="alert alert-info text-center">
                                            <i class="mdi mdi-information-outline me-2"></i>
                                            Aucune question par défaut. Cliquez ci-dessous pour en ajouter.
                                        </div>
                                    @endif
                                </div>

                                <div class="text-center mt-4">
                                    <button type="button" id="add-question-btn" class="btn btn-primary">
                                        <i class="mdi mdi-plus"></i> Ajouter une question
                                    </button>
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
    <div id="question-template" style="display: none;">
        @include('admin.evaluations.partials.question-template')
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize question index counter
            let questionIndex = {{ count($defauts) }};

            // Initialize Sortable
            const questionsContainer = document.getElementById('sortable-questions');
            new Sortable(questionsContainer, {
                handle: '.question-drag-handle',
                animation: 150,
                ghostClass: 'opacity-50',
                onUpdate: function() {
                    updateQuestionIndexes();
                }
            });

            // Update all question indexes
            function updateQuestionIndexes() {
                $('.question-card').each(function(index) {
                    const $card = $(this);
                    const newIndex = index;

                    // Update position hidden input
                    $card.find('.question-position').val(newIndex);

                    // Update all name attributes
                    $card.find('[name]').each(function() {
                        const name = $(this).attr('name')
                            .replace(/questions\[[0-9]+\]/g, `questions[${newIndex}]`);
                        $(this).attr('name', name);
                    });

                    // Update data attributes and IDs
                    $card.find('[data-question-index]').attr('data-question-index', newIndex);
                    $card.find('.choices-container').attr('id', `choices-for-question-${newIndex}`);

                    // Update checkbox IDs and labels
                    $card.find('input[type="checkbox"]').attr('id', `obligatoire-${newIndex}`);
                    $card.find('label[for^="obligatoire-"]').attr('for', `obligatoire-${newIndex}`);
                });
            }

            // Move up/down buttons
            $(document).on('click', '.move-up-btn, .move-down-btn', function() {
                const $card = $(this).closest('.question-card');
                if ($(this).hasClass('move-up-btn')) {
                    $card.insertBefore($card.prev('.question-card'));
                } else {
                    $card.insertAfter($card.next('.question-card'));
                }
                updateQuestionIndexes();
            });

            // Question type change handler - Fixed to use DOM traversal instead of index
            $(document).on('change', '.question-type-select', function() {
                const $select = $(this);
                const $questionCard = $select.closest('.question-card');
                const $choicesContainer = $questionCard.find('.choices-container');
                const typeId = $select.val();

                console.log(`Type changed to ${typeId} for question:`, $questionCard.index()); // Debug log

                if (typeId == 2) {
                    $choicesContainer.show();
                    // Ensure there's at least the row container and button
                    if ($choicesContainer.find('.row.g-2').length === 0) {
                        $choicesContainer.prepend(`
                    <p class="text-muted small mb-2">Options de réponse:</p>
                    <div class="row g-2"></div>
                `);
                    }
                } else {
                    $choicesContainer.hide();
                }
            });

            // Add new question
            $('#add-question-btn').click(function() {
                const $template = $('#question-template').html().replace(/__INDEX__/g, questionIndex);
                const $newQuestion = $($template);
                $('#sortable-questions').append($newQuestion);

                // Don't initialize Choices.js for new questions to avoid conflicts
                questionIndex++;
                updateQuestionIndexes();
            });

            // Remove question
            $(document).on('click', '.remove-question', function() {
                $(this).closest('.question-card').remove();
                updateQuestionIndexes();
            });

            // Add choice - Updated to use DOM traversal instead of data attributes
            $(document).on('click', '.add-choice-option', function() {
                const $button = $(this);
                const $questionCard = $button.closest('.question-card');
                const questionIndex = $questionCard.index(); // Use DOM position instead of data attribute
                const $container = $button.siblings('.row.g-2').first();
                const choiceIndex = $container.children('.choice-entry').length;

                console.log(
                    `Adding choice ${choiceIndex} to question at position ${questionIndex}`); // Debug log

                const choiceHtml = `
            <div class="col-md-4 col-sm-6 choice-entry">
                <div class="input-group input-group-sm choice-input-group">
                    <span class="input-group-text bg-light">
                        <i class="mdi mdi-circle-small"></i>
                    </span>
                    <input 
                           name="questions[${questionIndex}][choices][${choiceIndex}][valeur]" 
                           class="form-control border-start-0" 
                           placeholder="Option ${choiceIndex + 1}">
                    <button type="button" class="btn btn-outline-secondary btn-sm remove-choice">
                        <i class="mdi mdi-close"></i>
                    </button>
                </div>
            </div>`;

                $container.append(choiceHtml);
            });

            // Remove choice and reindex
            $(document).on('click', '.remove-choice', function() {
                const $choice = $(this).closest('.choice-entry');
                const $container = $choice.closest('.row.g-2');
                $choice.remove();

                // Reindex remaining choices
                $container.find('.choice-entry').each(function(index) {
                    $(this).find('input[name*="[valeur]"]').attr('name', function(_, name) {
                        return name.replace(/\[choices\]\[[0-9]+\]/, `[choices][${index}]`);
                    });
                    $(this).find('input[name*="[id]"]').attr('name', function(_, name) {
                        return name.replace(/\[choices\]\[[0-9]+\]/, `[choices][${index}]`);
                    });
                    $(this).find('input[type="text"]').attr('placeholder', `Option ${index + 1}`);
                });
            });

            // Initialize existing type selects - trigger change to show/hide choices
            $('.question-type-select').each(function() {
                $(this).trigger('change');
            });
        });
    </script>
@endsection
