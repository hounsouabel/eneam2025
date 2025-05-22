@extends('layouts.master')

@section('title')
    Gestion des évaluations
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            {{ $titlepage ?? 'Gestion des évaluations' }}
        @endslot
        @slot('li_1')
            {{ $title ?? 'Évaluations' }}
        @endslot
        @slot('route')
            {{ route('evaluations.index') }}
        @endslot
        @slot('subtitle')
            {{ $titlepage ?? 'Création' }}
        @endslot
    @endcomponent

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

                        <!-- Basic Information Section -->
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
                                        <input type="text" name="titre" value=""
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
                                        <input type="text" name="date_expiration" value="" data-provider="flatpickr" data-date-format="d M, Y" data-minDate="21 5, 2025"
                                            class="form-control @error('date_expiration') is-invalid @enderror" id="date_expiration"
                                            placeholder="Entrez la date d'expiration de l'évaluation">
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
                                            rows="3" placeholder="Décrivez cette évaluation"></textarea>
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
                                                {{-- TODO: Afficher nom de cours + nom de prof --}}
                                                <option value="{{ $cour->id }}">{{ $cour->id }}</option>
                                            @endforeach
                                        </select>
                                        @error('cour_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Questions Section -->
                        <div class="card shadow-sm">
                            <div class="card-header bg-light">
                                <h4 class="card-title mb-0">Questions d'évaluation</h4>
                            </div>
                            <div class="card-body">
                                @if (count($defauts) > 0)
                                    <div class="questions-container" id="sortable-questions">
                                        @foreach ($defauts as $index => $defaut)
                                            <div class="question-card mb-4 border rounded p-3 position-relative"
                                                data-question-id="{{ $defaut->question->id }}">
                                                <!-- Drag handle -->
                                                <div
                                                    class="question-drag-handle position-absolute top-0 start-0 mt-2 ms-2 text-muted cursor-move">
                                                    <i class="mdi mdi-drag-vertical"></i>
                                                </div>

                                                <!-- Question Header -->
                                                <div class="d-flex justify-content-between align-items-center mb-3 ps-4">
                                                    <!-- Question Title Input -->
                                                    <input type="text" name="questions[{{ $loop->index }}][intitule]"
                                                        value="{{ $defaut->question->intitule }}"
                                                        class="form-control form-control-lg border-0 h5 mb-0 question-title-input"
                                                        placeholder="Titre de la question">

                                                    <!-- Required toggle -->
                                                    <div class="form-check form-switch ms-3">
                                                        <input class="form-check-input" type="checkbox"
                                                            name="questions[{{ $index }}][obligatoire]"
                                                            id="obligatoire-{{ $index }}"
                                                            {{ $defaut->question->obligatoire ? 'checked' : '' }}>
                                                        <label class="form-check-label"
                                                            for="obligatoire-{{ $loop->index }}">
                                                            <span class="badge bg-danger">Obligatoire</span>
                                                        </label>
                                                    </div>
                                                </div>

                                                <!-- Hidden Question ID -->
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
                                                            class="form-select form-select-sm w-auto @error('questions[{{ $index }}][type_id]') is-invalid @enderror"
                                                            data-choices data-choices-search-false>
                                                            <option value="" disabled>Sélectionner un type</option>
                                                            @foreach ($types as $type)
                                                                <option @selected(old('type_id', $defaut->question->type_id) === $type->id)
                                                                    value="{{ $type->id }}">
                                                                    {{ $type->nom }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error("questions[{$loop->index}][type_id]")
                                                            <span class="invalid-feedback">{{ $message }}</span>
                                                        @enderror
                                                    </div>

                                                    <!-- Multiple Choice Options -->
                                                    @if ($defaut->question->type_id === 2 && !empty($defaut->question->choices))
                                                        <div class="choices-container mt-3">
                                                            <p class="text-muted small mb-2">Options de réponse:</p>
                                                            <div class="row g-2"
                                                                id="choices-for-question-{{ $index }}">
                                                                @foreach ($defaut->question->choices as $key => $choice)
                                                                    <div class="col-md-4 col-sm-6"
                                                                        data-choice-index="{{ $key }}">
                                                                        <div
                                                                            class="input-group input-group-sm choice-input-group">
                                                                            <span class="input-group-text bg-light">
                                                                                <i class="mdi mdi-circle-small"></i>
                                                                            </span>
                                                                            <input type="text"
                                                                                name="questions[{{ $index }}][choices][{{ $key }}][valeur]"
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
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-primary mt-2 add-choice-option"
                                                                data-question-index="{{ $index }}">
                                                                <i class="mdi mdi-plus"></i> Ajouter une option
                                                            </button>
                                                        </div>
                                                    @endif

                                                    <!-- Question Actions -->
                                                    <div class="question-actions mt-3">
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-danger remove-question"
                                                            title="Supprimer cette question">
                                                            <i class="mdi mdi-trash-can-outline"></i> Supprimer
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Add new question button -->
                                    <div class="text-center mt-3">
                                        <button type="button" id="add-question-btn" class="btn btn-primary">
                                            <i class="mdi mdi-plus"></i> Ajouter une question
                                        </button>
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        <i class="mdi mdi-information-outline me-2"></i>
                                        Aucune question n'a été définie pour cette évaluation.
                                    </div>

                                    <!-- Add first question button -->
                                    <div class="text-center mt-3">
                                        <button type="button" id="add-first-question-btn" class="btn btn-primary">
                                            <i class="mdi mdi-plus"></i> Ajouter votre première question
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Question Template (hidden) -->
                        <template id="question-template">
                            <div class="question-card mb-4 border rounded p-3 position-relative" data-question-id="new">
                                <div
                                    class="question-drag-handle position-absolute top-0 start-0 mt-2 ms-2 text-muted cursor-move">
                                    <i class="mdi mdi-drag-vertical"></i>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-3 ps-4">
                                    {{-- Intitulé --}}
                                    <input type="text" name="questions[INDEX][intitule]"
                                        class="form-control form-control-lg border-0 h5 mb-0 question-title-input"
                                        placeholder="Titre de la question">

                                    <div class="form-check form-switch ms-3">
                                        {{-- Check obligatoire --}}
                                        <input class="form-check-input" type="checkbox"
                                            name="questions[INDEX][obligatoire]" id="obligatoire-INDEX">
                                        <label class="form-check-label" for="obligatoire-INDEX">
                                            <span class="badge bg-danger">Obligatoire</span>
                                        </label>
                                    </div>
                                </div>

                                {{-- <input type="hidden" name="questions[INDEX][id]" value=""> --}}
                                <input type="hidden" name="questions[INDEX][position]" class="question-position"
                                    value="INDEX">

                                <div class="question-content ps-4">
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <p class="text-muted small mb-0">
                                            Type de question:
                                        </p>
                                        <select name="questions[INDEX][type_id]" class="form-select form-select-sm w-auto"
                                            data-choices data-choices-search-false>
                                            <option value="" selected disabled>Sélectionner un type</option>
                                            @foreach ($types as $type)
                                                <option value="{{ $type->id }}">
                                                    {{ $type->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="question-actions mt-3">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-question"
                                            title="Supprimer cette question">
                                            <i class="mdi mdi-trash-can-outline"></i> Supprimer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- Choice Template (hidden) -->
                        <template id="choice-template">
                            <div class="col-md-4 col-sm-6" data-choice-index="INDEX">
                                <div class="input-group input-group-sm choice-input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="mdi mdi-circle-small"></i>
                                    </span>
                                    <input type="text" name="questions[QUESTION_INDEX][choices][INDEX][valeur]"
                                        class="form-control border-start-0" placeholder="Option">
                                    <button type="button" class="btn btn-outline-secondary btn-sm remove-choice"
                                        title="Supprimer cette option">
                                        <i class="mdi mdi-close"></i>
                                    </button>
                                </div>
                            </div>
                        </template>

                        {{--
                        <div class="mt-4 text-end">
                            <button type="button" class="btn btn-light me-2">Annuler</button>
                            <button type="submit" class="btn btn-primary">Enregistrer l'évaluation</button>
                        </div>
                    --}}
                    </form>


                </div>

                {{-- Boutons hors du form --}}
                <div class="card-footer">
                    <div class="row">
                        <div class="d-flex justify-content-between">

                            <a href="{{ route('evaluations.index') }}" type="button"
                                class="btn btn-info d-flex align-items-center justify-content-center gap-2"
                                style="height: 40px;">
                                <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                            </a>

                            <button type="submit" form="salle-form"
                                class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2"
                                style="height: 40px;">
                                <i class="ri-save-line label-icon align-middle fs-2"></i>
                                <span class="text-btn">Enregistrer</span>
                            </button>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection


@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <!-- JavaScript for functionality -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Sortable.js
            if (typeof Sortable !== 'undefined') {
                const sortableContainer = document.getElementById('sortable-questions');
                if (sortableContainer) {
                    const sortable = new Sortable(sortableContainer, {
                        handle: '.question-drag-handle',
                        animation: 150,
                        ghostClass: 'bg-light',
                        onEnd: function() {
                            updateQuestionPositions();
                        }
                    });
                }
            }

            // Initialize question title input styling
            initializeInputStyling();

            // Add a new question
            document.querySelectorAll('#add-question-btn, #add-first-question-btn').forEach(button => {
                button.addEventListener('click', addNewQuestion);
            });

            // Remove question
            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-question')) {
                    const questionCard = e.target.closest('.question-card');
                    if (questionCard) {
                        if (confirm('Êtes-vous sûr de vouloir supprimer cette question?')) {
                            questionCard.remove();
                            updateQuestionPositions(); // Update all questions afterwards
                        }
                    }
                }
            });

            // Add choice option
            document.addEventListener('click', function(e) {
                const addButton = e.target.closest('.add-choice-option');
                if (addButton) {
                    const questionIndex = parseInt(addButton.dataset.questionIndex, 10);
                    addChoiceOption(questionIndex);
                }
            });

            // Remove choice option
            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-choice')) {
                    const choiceElement = e.target.closest('[data-choice-index]');
                    if (choiceElement) {
                        choiceElement.remove();
                        // Update the choice indices after removal
                        const choicesRow = choiceElement.closest('.row');
                        if (choicesRow) {
                            updateChoiceIndices(choicesRow);
                        }
                    }
                }
            });

            // Handle question type changes
            document.addEventListener('change', function(e) {
                if (e.target.name && e.target.name.includes('[type_id]')) {
                    const questionCard = e.target.closest('.question-card');
                    const selectedType = e.target.value;

                    // Get current question index from position input - most reliable source
                    const positionInput = questionCard.querySelector('.question-position');
                    const questionIndex = positionInput ? parseInt(positionInput.value, 10) : null;

                    if (questionIndex === null) return;

                    // Handle multiple choice type (2)
                    if (selectedType == '2') {
                        // Check if choices container already exists
                        let choicesContainer = questionCard.querySelector('.choices-container');
                        if (!choicesContainer) {
                            const questionContent = questionCard.querySelector('.question-content');
                            const actionsDiv = questionCard.querySelector('.question-actions');

                            // Create choices container
                            choicesContainer = document.createElement('div');
                            choicesContainer.className = 'choices-container mt-3';
                            choicesContainer.innerHTML = `
                    <p class="text-muted small mb-2">Options de réponse:</p>
                    <div class="row g-2" id="choices-for-question-${questionIndex}"></div>
                    <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-choice-option" 
                        data-question-index="${questionIndex}">
                        <i class="mdi mdi-plus"></i> Ajouter une option
                    </button>
                `;

                            // Insert before actions
                            questionContent.insertBefore(choicesContainer, actionsDiv);

                            // Add initial choices
                            addChoiceOption(questionIndex);
                            addChoiceOption(questionIndex);
                        } else {
                            // Make sure existing choices container has right index
                            const choicesRow = choicesContainer.querySelector('.row');
                            if (choicesRow) {
                                choicesRow.id = `choices-for-question-${questionIndex}`;
                                // Update all existing choices to ensure they have correct indices
                                updateChoiceIndices(choicesRow, questionIndex);
                            }
                        }
                    } else {
                        // Remove choices container if exists for non-multiple choice types
                        const choicesContainer = questionCard.querySelector('.choices-container');
                        if (choicesContainer) {
                            choicesContainer.remove();
                        }
                    }
                }
            });

            // Form submission handler - Final validation before sending
            document.addEventListener('DOMContentLoaded', function() {
                const evaluationForm = document.getElementById('salle-form');
                if (evaluationForm) {
                    evaluationForm.addEventListener('submit', function(e) {
                        // First ensure all questions and choices are properly indexed before submission
                        updateQuestionPositions();

                        // Force a final sanity check on all form data
                        validateFormIndices();

                        // Validate required fields
                        const titre = document.getElementById('titre');
                        const description = document.getElementById('description');
                        const cour = document.getElementById('cour');

                        let isValid = true;

                        if (!titre.value.trim()) {
                            titre.classList.add('is-invalid');
                            isValid = false;
                        }

                        if (!description.value.trim()) {
                            description.classList.add('is-invalid');
                            isValid = false;
                        }

                        if (!cour.value) {
                            cour.classList.add('is-invalid');
                            isValid = false;
                        }

                        // Question validation
                        const questions = document.querySelectorAll('.question-card');
                        if (questions.length === 0) {
                            alert('Veuillez ajouter au moins une question à l\'évaluation.');
                            isValid = false;
                        } else {
                            // Validate each question
                            questions.forEach((question) => {
                                const titleInput = question.querySelector(
                                    '.question-title-input');
                                if (!titleInput.value.trim()) {
                                    titleInput.classList.add('border', 'border-danger');
                                    isValid = false;
                                }

                                // Check multiple choice questions have at least 2 options
                                const typeSelect = question.querySelector(
                                    'select[name*="[type_id]"]');
                                if (typeSelect && typeSelect.value == '2') {
                                    const choicesCount = question.querySelectorAll(
                                        '[data-choice-index]').length;
                                    if (choicesCount < 2) {
                                        alert(
                                            `La question "${titleInput.value || 'sans titre'}" nécessite au moins 2 options de réponse.`
                                        );
                                        isValid = false;
                                    }
                                }
                            });
                        }

                        if (!isValid) {
                            e.preventDefault();
                            window.scrollTo(0, 0);
                        }
                    });
                }
            });
        });

        // Function to add a new question
        function addNewQuestion() {
            const questionsContainer = document.getElementById('sortable-questions');
            const template = document.getElementById('question-template');
            const newIndex = document.querySelectorAll('.question-card').length;

            // Clone the template
            const newQuestion = template.content.cloneNode(true);

            // Update indices
            updateElementIndices(newQuestion, 'INDEX', newIndex);

            // NOTE: Populate type options
            // const typeSelect = newQuestion.querySelector('select[name*="[type_id]"]');
            // const existingTypeSelect = document.querySelector('select[name*="[type_id]"]');
            // if (existingTypeSelect) {
            //     typeSelect.innerHTML = existingTypeSelect.innerHTML;
            // }

            // Create container if doesn't exist
            if (!questionsContainer) {
                const cardBody = document.querySelector('.card-body');
                if (cardBody) {
                    // Remove the no questions alert
                    const alert = cardBody.querySelector('.alert');
                    if (alert) alert.remove();

                    // Remove the add first question button
                    const addFirstButton = cardBody.querySelector('#add-first-question-btn');
                    if (addFirstButton) addFirstButton.parentElement.remove();

                    // Create container
                    const newContainer = document.createElement('div');
                    newContainer.className = 'questions-container';
                    newContainer.id = 'sortable-questions';
                    newContainer.appendChild(newQuestion);

                    // Add the container
                    cardBody.insertBefore(newContainer, cardBody.firstChild);

                    // Add the add question button
                    const addButtonContainer = document.createElement('div');
                    addButtonContainer.className = 'text-center mt-3';
                    addButtonContainer.innerHTML = `
                <button type="button" id="add-question-btn" class="btn btn-primary">
                    <i class="mdi mdi-plus"></i> Ajouter une question
                </button>
            `;
                    cardBody.appendChild(addButtonContainer);

                    // Initialize sortable
                    if (typeof Sortable !== 'undefined') {
                        new Sortable(newContainer, {
                            handle: '.question-drag-handle',
                            animation: 150,
                            ghostClass: 'bg-light',
                            onEnd: function() {
                                updateQuestionPositions();
                            }
                        });
                    }

                    // Add event listener to new button
                    document.getElementById('add-question-btn').addEventListener('click', addNewQuestion);
                }
            } else {
                // Add to existing container
                questionsContainer.appendChild(newQuestion);
            }

            // Initialize the styling for the new question
            initializeInputStyling();

            // Update positions
            updateQuestionPositions();

            // Initialize choices mechanism in new select if needed
            if (typeof Choices !== 'undefined') {
                const newSelect = questionsContainer.lastElementChild.querySelector('select[data-choices]');
                if (newSelect) {
                    new Choices(newSelect, {
                        searchEnabled: false,
                        itemSelectText: ''
                    });
                }
            }
        }

        // Function to validate all form indices to ensure consistency
        function validateFormIndices() {
            // Check all questions have consecutive indices
            const questionCards = document.querySelectorAll('.question-card');
            const questionCount = questionCards.length;

            // Verify each question's position matches its index in the DOM
            questionCards.forEach((card, domIndex) => {
                const positionInput = card.querySelector('.question-position');
                if (positionInput) {
                    const storedIndex = parseInt(positionInput.value, 10);

                    // If position doesn't match DOM index, update all fields
                    if (storedIndex !== domIndex) {
                        console.warn(`Question position mismatch: DOM=${domIndex}, Stored=${storedIndex}`);

                        // Update position value
                        positionInput.value = domIndex;

                        // Find a field with the old index pattern
                        const namedFields = card.querySelectorAll('[name*="questions["]');
                        if (namedFields.length > 0) {
                            const firstField = namedFields[0];
                            const match = firstField.name.match(/questions\[(\d+)\]/);

                            if (match && match[1]) {
                                const oldIndex = match[1];

                                // Update all fields with the new index
                                namedFields.forEach(field => {
                                    field.name = field.name.replace(
                                        new RegExp(`questions\\[${oldIndex}\\]`, 'g'),
                                        `questions[${domIndex}]`
                                    );
                                });
                            }
                        }

                        // Update any related elements
                        const choicesContainer = card.querySelector('[id*="choices-for-question-"]');
                        if (choicesContainer) {
                            choicesContainer.id = `choices-for-question-${domIndex}`;
                            updateChoiceIndices(choicesContainer, domIndex);
                        }

                        // Update choice add button
                        const addChoiceBtn = card.querySelector('.add-choice-option');
                        if (addChoiceBtn) {
                            addChoiceBtn.dataset.questionIndex = domIndex;
                        }
                    }
                }
            });
        }

        // Function to add a new choice option - completely rewritten for reliability
        function addChoiceOption(questionIndex) {
            const choicesContainer = document.getElementById(`choices-for-question-${questionIndex}`);
            if (!choicesContainer) return;

            const template = document.getElementById('choice-template');
            const newIndex = choicesContainer.querySelectorAll('[data-choice-index]').length;

            // Clone the template
            const newChoice = template.content.cloneNode(true);

            // Create a completely new name with the exact format needed
            const inputElement = newChoice.querySelector('input');
            if (inputElement) {
                inputElement.name = `questions[${questionIndex}][choices][${newIndex}][valeur]`;
                inputElement.placeholder = `Option ${newIndex + 1}`;
            }

            // Set the choice index data attribute
            const choiceDiv = newChoice.querySelector('[data-choice-index]');
            if (choiceDiv) {
                choiceDiv.dataset.choiceIndex = newIndex;
            }

            // Append the new choice
            choicesContainer.appendChild(newChoice);
        }

        // Helper function to update element indices
        function updateElementIndices(element, placeholder, newIndex) {
            // Update attributes with placeholder
            element.querySelectorAll(`[name*="${placeholder}"]`).forEach(el => {
                el.name = el.name.replace(new RegExp(placeholder, 'g'), newIndex);
            });

            element.querySelectorAll(`[id*="${placeholder}"]`).forEach(el => {
                el.id = el.id.replace(new RegExp(placeholder, 'g'), newIndex);
            });

            element.querySelectorAll(`[for*="${placeholder}"]`).forEach(el => {
                el.htmlFor = el.htmlFor.replace(new RegExp(placeholder, 'g'), newIndex);
            });

            element.querySelectorAll(`[data-question-index="${placeholder}"]`).forEach(el => {
                el.dataset.questionIndex = newIndex;
            });

            element.querySelectorAll(`[data-choice-index="${placeholder}"]`).forEach(el => {
                el.dataset.choiceIndex = newIndex;
            });

            // Update inner HTML that might contain the placeholder
            element.querySelectorAll(`[id*="choices-for-question-${placeholder}"]`).forEach(el => {
                el.id = `choices-for-question-${newIndex}`;
            });
        }

        // Function to update question positions and all associated form elements
        function updateQuestionPositions() {
            const questionCards = document.querySelectorAll('.question-card');

            // First pass: just update the position inputs to get proper indices
            questionCards.forEach((card, index) => {
                const positionInput = card.querySelector('.question-position');
                if (positionInput) {
                    positionInput.value = index;
                }
            });

            // Second pass: update all the form field names based on the new indices
            questionCards.forEach((card) => {
                // Get the new index (position value)
                const positionInput = card.querySelector('.question-position');
                if (!positionInput) return;

                const newIndex = parseInt(positionInput.value, 10);

                // Extract old index from any named element
                const namedElement = card.querySelector('[name*="questions["]');
                let oldIndex = -1;

                if (namedElement) {
                    const match = namedElement.name.match(/questions\[(\d+)\]/);
                    if (match && match[1]) {
                        oldIndex = parseInt(match[1], 10);
                    }
                }

                // Only update if indices are different
                if (oldIndex !== newIndex && oldIndex !== -1) {
                    // Update all field names with the new index
                    card.querySelectorAll('[name*="questions["]').forEach(field => {
                        // Make sure the pattern matches the exact question index
                        // This prevents partial matches like questions[1] matching questions[10]
                        field.name = field.name.replace(
                            new RegExp(`questions\\[${oldIndex}\\](\\[|$)`, 'g'),
                            `questions[${newIndex}]$1`
                        );
                    });

                    // Update IDs and labels for checkboxes
                    const checkbox = card.querySelector(`[id*="obligatoire-${oldIndex}"]`);
                    if (checkbox) {
                        const newId = `obligatoire-${newIndex}`;
                        checkbox.id = newId;
                        const label = card.querySelector(`[for*="obligatoire-${oldIndex}"]`);
                        if (label) {
                            label.htmlFor = newId;
                        }
                    }

                    // Update choice add button
                    const addChoiceBtn = card.querySelector('.add-choice-option');
                    if (addChoiceBtn) {
                        addChoiceBtn.dataset.questionIndex = newIndex;
                    }

                    // Update choices container ID and all its child choices
                    const oldChoicesRowId = `choices-for-question-${oldIndex}`;
                    const choicesRow = card.querySelector(`[id="${oldChoicesRowId}"]`);
                    if (choicesRow) {
                        // Update the container ID
                        choicesRow.id = `choices-for-question-${newIndex}`;

                        // Update all choice elements within this question
                        updateChoiceIndices(choicesRow, newIndex);
                    }
                }
            });

            // Final sanity check: ensure no duplicate indices exist
            validateFormIndices();
        }

        // Function to update choice indices within a question
        function updateChoiceIndices(choicesContainer, questionIndex = null) {
            if (!choicesContainer) return;

            // If questionIndex is null, try to extract from container ID
            if (questionIndex === null) {
                const match = choicesContainer.id.match(/choices-for-question-(\d+)/);
                if (match && match[1]) {
                    questionIndex = parseInt(match[1], 10);
                } else {
                    return; // Can't determine question index
                }
            }

            // Get all choice elements and update their indices
            const choiceElements = choicesContainer.querySelectorAll('[data-choice-index]');

            choiceElements.forEach((choice, index) => {
                // Update data attribute
                choice.dataset.choiceIndex = index;

                // Update all input names - very important for proper form submission
                choice.querySelectorAll('input[name*="[choices]"]').forEach(input => {
                    // Create a completely new name to ensure consistency
                    // Format: questions[questionIndex][choices][choiceIndex][valeur]
                    input.name = `questions[${questionIndex}][choices][${index}][valeur]`;
                });
            });
        }

        // Function to get question index from question card
        function getQuestionIndex(questionCard) {
            const positionInput = questionCard.querySelector('.question-position');
            if (positionInput) {
                return parseInt(positionInput.value, 10);
            }

            // Fallback: try to get index from named element
            const namedElement = questionCard.querySelector('[name*="questions["]');
            if (namedElement) {
                const match = namedElement.name.match(/questions\[(\d+)\]/);
                if (match && match[1]) {
                    return parseInt(match[1], 10);
                }
            }

            return null;
        }

        // Function to initialize input styling for borderless inputs until focus
        function initializeInputStyling() {
            // Question title inputs
            document.querySelectorAll('.question-title-input').forEach(input => {
                // Remove existing event listeners to prevent duplicates
                input.removeEventListener('focus', handleInputFocus);
                input.removeEventListener('blur', handleInputBlur);

                // Add new event listeners
                input.addEventListener('focus', handleInputFocus);
                input.addEventListener('blur', handleInputBlur);

                // Initial state check
                if (!input.value.trim()) {
                    input.classList.add('border', 'border-danger');
                }
            });
        }

        function handleInputFocus(e) {
            e.target.classList.add('border');
            e.target.classList.add('border-primary');
            e.target.classList.remove('border-danger');
        }

        function handleInputBlur(e) {
            if (!e.target.value.trim()) {
                e.target.classList.add('border');
                e.target.classList.add('border-danger');
                e.target.classList.remove('border-primary');
            } else {
                e.target.classList.remove('border');
                e.target.classList.remove('border-primary');
                e.target.classList.remove('border-danger');
            }
        }

        // CSS for the component
        document.addEventListener('DOMContentLoaded', function() {
            const style = document.createElement('style');
            style.textContent = `
        .question-card {
            transition: all 0.3s ease;
            border-color: #f0f0f0 !important;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }
        
        .question-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .question-drag-handle {
            cursor: grab;
            opacity: 0.5;
            transition: opacity 0.2s ease;
        }
        
        .question-card:hover .question-drag-handle {
            opacity: 1;
        }
        
        .question-title-input {
            transition: all 0.3s ease;
            background-color: transparent;
        }
        
        .question-title-input:focus {
            background-color: #f8f9fa;
        }
        
        .choice-input-group {
            margin-bottom: 0.5rem;
        }
        
        .cursor-move {
            cursor: move;
        }
        
        /* Hide buttons until hover */
        .remove-question, .add-choice-option {
            opacity: 0.7;
            transition: opacity 0.2s ease;
        }
        
        .question-card:hover .remove-question,
        .question-card:hover .add-choice-option {
            opacity: 1;
        }
        
        /* Validation styling */
        .is-invalid {
            border-color: #dc3545 !important;
        }
    `;
            document.head.appendChild(style);
        });
    </script>
@endsection
