@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Planification des soutenances
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        Planification
    @endslot
    @slot('li_1')
        Soutenances
    @endslot
    @slot('route')
        {{ route('soutenances.index') }}
    @endslot
    @slot('subtitle')
        Création
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">Plannifier soutenance(s)</div>
            </div>
            <div class="card-body">
                <form id="salle-form" action="{{ route('soutenances.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="date" class="form-label fw-bold">Date de soutenance</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="cycle" class="form-label fw-bold">Cycle</label>
                            <select name="cycle" class="form-control select2" required>
                                <option value="">-- Sélectionner le cycle --</option>
                                @foreach(App\Models\Cycle::all() as $cycle)
                                    <option value="{{ $cycle->id }}">{{ $cycle->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="soutenances-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Binôme</th>
                                    <th>Jury</th>
                                    <th>Heure</th>
                                    <th>Salle</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="soutenances-body">
                                <!-- lignes dynamiques ici -->
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-primary mt-3" id="add-row">
                            <i class="ri-add-line"></i> Ajouter une soutenance
                        </button>
                    </div>

                </form>
            </div>

            <div class="card-footer">
                <div class="row">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('soutenances.index') }}" class="btn btn-info">
                            <i class="ri-arrow-left-line"></i> Annuler
                        </a>
                        <button type="submit" form="salle-form" class="btn btn-success">
                            <i class="ri-save-line"></i> Enregistrer
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Ajouter Jury -->
<div class="modal fade" id="juryModal" tabindex="-1" aria-labelledby="juryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="jury-create-form" method="POST" action="{{ route('jurys.store') }}">
        @csrf
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="juryModalLabel">Créer un nouveau jury</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nom du jury</label>
                    <input type="text" class="form-control" name="nom" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </div>
        </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
    const binomes = @json($etudiants);
    const jurys = @json($enseignants->get());
    const salles = @json(\App\Models\Salle::all());

    let rowId = 0;

    function getBinomeOptions() {
        return binomes.map(b => `<option value="${b.id}">${b.nom_binome ?? `Binôme #${b.id}`}</option>`).join('');
    }

    function getJuryOptions() {
        return jurys.map(j => `<option value="${j.id}">${j.nom ?? j.name}</option>`).join('') +
               `<option value="__add_new__">\u2795 Ajouter un jury</option>`;
    }

    function getSalleOptions() {
        return salles.map(s => `<option value="${s.id}">${s.nom}</option>`).join('');
    }

    $('#add-row').on('click', function () {
        rowId++;
        const row = `
            <tr id="row-${rowId}">
                <td>
                    <select name="binomes[]" class="form-control select2" required>
                        <option value="">-- Binôme --</option>
                        ${getBinomeOptions()}
                    </select>
                </td>
                <td>
                    <select name="jurys[]" class="form-control select2 jury-select" data-row="${rowId}" required>
                        <option value="">-- Jury --</option>
                        ${getJuryOptions()}
                    </select>
                </td>
                <td>
                    <input type="time" name="heures[]" class="form-control" required>
                </td>
                <td>
                    <select name="salles[]" class="form-control select2" required>
                        <option value="">-- Salle --</option>
                        ${getSalleOptions()}
                    </select>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm remove-row" data-id="${rowId}">
                        <i class="ri-delete-bin-2-line"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#soutenances-body').append(row);
        $('.select2').select2();
    });

    $(document).on('click', '.remove-row', function () {
        const id = $(this).data('id');
        $(`#row-${id}`).remove();
    });

    $(document).on('change', '.jury-select', function () {
        const selected = $(this).val();
        if (selected === '__add_new__') {
            $('#juryModal').modal('show');
            $(this).val('').trigger('change');
        }
    });
</script>
@endsection
