@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('Evaluation')) {
        $layout = 'layouts.master-other';
    }
@endphp

@extends($layout)

@section('title', 'Gestion des évaluations')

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
                </div>

                <div class="card-body">
                    <form id="salle-form" action="{{ route('defauts.update') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="card shadow-none">
                            <div class="card-body">
                                <div class="questions-container" id="sortable-questions">
                                    @if (count($defauts) > 0)
                                        @foreach ($defauts as $index => $defaut)
                                            <div class="question-card mb-4 card border shadow-sm position-relative"
                                                data-question-id="{{ $defaut->question->id }}">
                                                <div
                                                    class="question-drag-handle position-absolute top-0 start-0 mt-2 ms-2  text-muted cursor-move p-2 rounded-circle">
                                                    <i class="mdi mdi-drag-vertical fs-5"></i>
                                                </div>

                                                <div class="card-body">
                                                    <div
                                                        class="d-flex justify-content-between align-items-center mb-3 ps-3">
                                                        <textarea name="questions[{{ $index }}][intitule]"
                                                            class="form-control form-control-lg border-0 px-0 bg-transparent fs-4 fw-semibold question-title-input flex-grow-1"
                                                            style="resize: none; white-space: pre-wrap; word-break: break-word; min-height: 3.5rem; transition: min-height 0.2s ease;"
                                                            placeholder="Titre de la question" rows="1" style="resize: none; overflow-y: hidden">{{ $defaut->question->intitule }}</textarea>

                                                        <div class="form-check form-switch ms-3">
                                                            <input class="form-check-input" type="checkbox"
                                                                name="questions[{{ $index }}][obligatoire]"
                                                                id="obligatoire-{{ $index }}"
                                                                {{ $defaut->question->obligatoire ? 'checked' : '' }}>
                                                            <label class="form-check-label"
                                                                for="obligatoire-{{ $index }}">
                                                                <span
                                                                    class="badge {{ $defaut->question->obligatoire ? 'bg-danger' : 'bg-secondary' }}">Obligatoire</span>
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <input type="hidden" name="questions[{{ $index }}][id]"
                                                        value="{{ $defaut->question->id }}">
                                                    <input type="hidden" name="questions[{{ $index }}][position]"
                                                        class="question-position" value="{{ $index }}">

                                                    {{-- Question content --}}
                                                    <div class="question-content ps-3">
                                                        <div class="d-flex align-items-center gap-3 mb-4">
                                                            <span class="text-muted small">Type:</span>
                                                            <select name="questions[{{ $index }}][type_id]"
                                                                class="form-select form-select-sm w-auto question-type-select"
                                                                style="max-width: 200px;">
                                                                <option value="" disabled>Sélectionner un type
                                                                </option>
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
                                                                                name="questions[{{ $index }}][choices][{{ $choiceIndex }}][id]"
                                                                                value="{{ $choice->id ?? '' }}">
                                                                            <input
                                                                                name="questions[{{ $index }}][choices][{{ $choiceIndex }}][valeur]"
                                                                                value="{{ $choice->valeur }}"
                                                                                class="form-control w-auto form-control-sm"
                                                                                style="max-width: 50ch; min-width: 35ch; width: auto !important;"
                                                                                placeholder="Option {{ $loop->iteration }}">
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-link text-danger remove-choice">
                                                                                <i class="mdi mdi-close-thick"></i>
                                                                            </button>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-primary mt-3 add-choice-option">
                                                                <i class="mdi mdi-plus me-1"></i>Ajouter une option
                                                            </button>
                                                        </div>

                                                        <div class="question-actions mt-4 pt-3 border-top d-flex gap-2">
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
                                                                <i class="mdi mdi-trash-can-outline me-1"></i>Supprimer
                                                            </button>
                                                        </div>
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
                                    <button type="button" id="add-question-btn" class="btn btn-primary rounded-pill px-4">
                                        <i class="mdi mdi-plus me-1"></i>Ajouter une question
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
                // const $container = $button.siblings('.row.g-2').first();
                const $container = $button.prev('.d-flex.flex-column.gap-2');
                const choiceIndex = $container.children('.choice-entry').length;

                console.log(
                    `Adding choice ${choiceIndex} to question at position ${questionIndex}`); // Debug log

                const choiceHtml = `
                <div class="choice-entry d-flex align-items-center gap-2">
                    <span class="text-muted">
                        <i class="mdi mdi-circle-small align-middle"></i>
                    </span>
                    <input type="text" 
                           name="questions[${questionIndex}][choices][${choiceIndex}][valeur]"
                           class="w-auto"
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
            $(document).on('input', '.question-title-input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });

            // Initialize heights on load
            $('.question-title-input').each(function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        });
    </script>
@endsection
