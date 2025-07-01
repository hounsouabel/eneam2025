// Component for CRUD button
<div class="d-flex justify-content-between">
    <a href="{{ route('stages.index') }}" class="btn btn-secondary">
        <i class="ri-arrow-left-line align-middle me-2"></i> Retour
    </a>
    <a href="{{ route('stages.edit', $stage->id) }}" class="btn btn-primary">
        <i class="ri-edit-2-line align-middle me-2"></i> Modifier
    </a>
</div>

// Style for select2
<style>
  /* Style de base pour Select2 pour correspondre à .form-select */
.select2-container--default .select2-selection--single {
  height: auto;
  padding: 0.5rem 2.7rem 0.5rem 0.9rem;
  font-size: 0.8125rem;
  font-weight: 400;
  line-height: 1.5;
  color: var(--vz-body-color);
  background-color: var(--vz-input-bg);
  border: 1px solid var(--vz-input-border);
  border-radius: 0.25rem;
  transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

/* Flèche du dropdown */
.select2-container--default .select2-selection--single .select2-selection__arrow {
  height: 100%;
  width: 2.7rem;
  right: 0;
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
  background-repeat: no-repeat;
  background-position: center;
  background-size: 16px 12px;
}

.select2-container--default .select2-selection--single .select2-selection__arrow b {
  display: none; /* Cache la flèche par défaut de Select2 */
}

/* Style au focus */
.select2-container--default.select2-container--focus .select2-selection--single {
  border-color: var(--vz-input-focus-border);
  outline: 0;
  box-shadow: 0 0 0 0 rgba(75, 56, 179, 0.25);
}

/* Style du dropdown ouvert */
.select2-container--default .select2-results__option {
  padding: 0.5rem 0.9rem;
  font-size: 0.8125rem;
}

.select2-container--default .select2-results__option--highlighted[aria-selected] {
  background-color: #f8f9fa;
  color: var(--vz-body-color);
}

.select2-container--default .select2-results__option[aria-selected=true] {
  background-color: #e7f1ff;
  color: #212529;
}

/* Style pour les tailles sm et lg comme .form-select */
.select2-sm .select2-container--default .select2-selection--single {
  padding: 0.25rem 2.2rem 0.25rem 0.5rem;
  font-size: 0.7109375rem;
  border-radius: 0.2rem;
}

.select2-lg .select2-container--default .select2-selection--single {
  padding: 0.7rem 3rem 0.7rem 1.2rem;
  font-size: 1.015625rem;
  border-radius: 0.3rem;
}

/* Style pour les selects multiples */
.select2-container--default .select2-selection--multiple {
  min-height: calc(1.5em + 1rem + 2px);
  padding: 0.5rem 0.9rem;
  font-size: 0.8125rem;
  border: 1px solid var(--vz-input-border);
  border-radius: 0.25rem;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
  background-color: #f8f9fa;
  border: 1px solid #dee2e6;
  border-radius: 0.2rem;
  padding: 0 0.5rem;
  font-size: 0.7109375rem;
}

/* Style du placeholder */
.select2-container--default .select2-selection--single .select2-selection__placeholder {
  color: #6c757d;
}
</style>

