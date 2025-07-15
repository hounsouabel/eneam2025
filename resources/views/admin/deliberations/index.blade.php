@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('ROLE_DELIBERATION')) {
        $layout = 'layouts.master-other';
    }
@endphp
@extends($layout)
@section('title')
    Délibérations
@endsection
@section('css')
    <!--datatable css-->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
    <!--datatable responsive css-->
    <link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css" rel="stylesheet"
        type="text/css" />
    <link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">
    <link href="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ 'Délibérations' }}
    @endslot
    @slot('li_1')
    {{ 'Délibérations' }}
    @endslot
    @slot('route')
    {{ route('deliberations.index') }}
    @endslot
    @slot('subtitle')
    {{ 'Liste' }}
    @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Liste des délibérations</h4>
                        <div class="d-flex" style="gap: 0.5rem;">
                            @php
                                $unpublishedCount = \App\Models\Deliberation::where('isPublier', false)->count();
                            @endphp
                            @if ($unpublishedCount > 0)
                                <form action="{{ route('deliberations.publish-all') }}" method="POST" id="publish-all-form">
                                    @csrf
                                    <button type="submit" class="btn btn-info">
                                        <i class="ri-send-plane-2-line align-middle me-1"></i> Publier tout ({{ $unpublishedCount }})
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('deliberations.create') }}" class="btn btn-primary">
                                <i class="ri-add-line align-middle me-1"></i> Nouvelle délibération
                            </a>
                            <a href="{{ route('deliberations.import-multiple') }}" class="btn btn-success">
                                <i class="ri-upload-cloud-2-line align-middle me-1"></i> Import multiple
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table id="deliberationsTable" class="table align-middle table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Classe</th>
                                    <th>Période de reclammation</th>
                                    <th>Année académique</th>
                                    <th>Statut</th>
                                    <th class="text-center" data-sort="action" style="width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($deliberations as $deliberation)
                                    <tr>
                                        <td>{{ $deliberation->id }}</td>
                                        <td>
                                            @if (str_contains($deliberation->nom, 'Délibération Finale'))
                                                <span class="badge bg-danger">{{ $deliberation->nom }}</span>
                                                <small class="text-muted d-block">DÉFINITIVE</small>
                                            @else
                                                {{ $deliberation->nom }}
                                            @endif
                                        </td>
                                        <td>{{ $deliberation->classes->first() ? $deliberation->classes->first()->nom : 'N/A' }}</td>
                                        <td>
                                            @if($deliberation->debut_reclamation && $deliberation->fin_reclamation)
                                                {{ $deliberation->debut_reclamation->format('d/m/Y') }} au {{ $deliberation->fin_reclamation->format('d/m/Y') }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ $deliberation->annee ? $deliberation->annee->nom : 'N/A' }}</td>
                                        <td>
                                            @if ($deliberation->isPublier)
                                                <span class="badge bg-success">Publiée</span>
                                            @else
                                                <span class="badge bg-warning">En attente</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                               <a href="{{ route('deliberations.show', $deliberation) }}"
                                                    class="mb-1 ms-1 btn btn-sm btn-info btn-icon waves-effect waves-light"
                                                    data-bs-toggle="tooltip" data-bs-placement="bottom" title="Voir">
                                                    <i class="ri-eye-line"></i> 
                                                </a>
                                              <!--  <a href="{{ route('deliberations.download', $deliberation) }}"
                                                    class="mb-1 ms-1 btn btn-sm btn-secondary btn-icon waves-effect waves-light"
                                                    data-bs-toggle="tooltip" data-bs-placement="bottom" title="Télécharger">
                                                    <i class="ri-download-line"></i>
                                                </a>-->
                                      <!--        <a href="{{ route('deliberations.edit', $deliberation) }}"
                                                    class="mb-1 ms-1 btn btn-sm btn-warning btn-icon waves-effect waves-light"
                                                    data-bs-toggle="tooltip" data-bs-placement="bottom" title="Modifier">
                                                    <i class="ri-edit-line"></i>
                                                </a> -->                                                @if (!$deliberation->isPublier)
                                                    <form action="{{ route('deliberations.publish', $deliberation) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit"
                                                            class="mb-1 ms-1 btn btn-sm btn-success btn-icon waves-effect waves-light publish-btn"
                                                            data-bs-toggle="tooltip" data-bs-placement="bottom" title="Publier">
                                                            <i class="ri-check-line"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                @if (!str_contains($deliberation->nom, 'Délibération Finale'))
                                                    <form action="{{ route('deliberations.destroy', $deliberation) }}" method="POST" class="d-inline delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="mb-1 ms-1 btn btn-sm btn-danger btn-icon waves-effect waves-light"
                                                            data-bs-toggle="tooltip" data-bs-placement="bottom" title="Supprimer">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <button type="button"
                                                        class="mb-1 ms-1 btn btn-sm btn-secondary btn-icon waves-effect waves-light"
                                                        data-bs-toggle="tooltip" data-bs-placement="bottom" title="Délibération finale - Suppression interdite"
                                                        disabled>
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Aucune délibération disponible</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $deliberations->links() }}
                    </div>
                </div>
                <!-- end card -->
            </div>
            <!-- end col -->
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.7.0/js/dataTables.select.min.js"></script>

    <script src="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('/assets/js/app.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#deliberationsTable').DataTable({
                responsive: true,
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/fr-FR.json',
                }
            });

            // Confirmer la suppression
            $('.delete-form').on('submit', function(e) {
                e.preventDefault();
                const form = this;
                Swal.fire({
                    title: "Êtes-vous sûr ?",
                    text: "Cette action est irréversible !",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Oui, supprimer",
                    cancelButtonText: "Annuler",
                    customClass: {
                        confirmButton: 'btn btn-danger me-2',
                        cancelButton: 'btn btn-light'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // Confirmer la publication
            $('.publish-btn').on('click', function(e) {
                e.preventDefault();
                const button = this;
                Swal.fire({
                    title: "Publier cette délibération ?",
                    text: "Les résultats seront visibles par les étudiants.",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Oui, publier",
                    cancelButtonText: "Annuler",
                    customClass: {
                        confirmButton: 'btn btn-success me-2',
                        cancelButton: 'btn btn-light'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        button.closest('form').submit();
                    }
                });
            });

            // Initialiser les tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Confirmer la publication de tout
            $('#publish-all-form').on('submit', function(e) {
                e.preventDefault();
                const form = this;
                const count = {{ $unpublishedCount }};
                Swal.fire({
                    title: `Publier ${count} délibération(s) ?`,
                    text: "Les résultats seront rendus visibles pour tous les étudiants concernés et les notifications par email seront envoyées.",
                    icon: "info",
                    showCancelButton: true,
                    confirmButtonText: "Oui, publier tout",
                    cancelButtonText: "Annuler",
                    customClass: {
                        confirmButton: 'btn btn-info me-2',
                        cancelButton: 'btn btn-light'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Disable button and show spinner
                        const button = $(form).find('button[type="submit"]');
                        button.prop('disabled', true);
                        button.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Lancement...');
                        form.submit();
                    }
                });
            });

            // Polling for batch status
            @if (session('batch_id'))
                const publishAllButton = $('#publish-all-form button[type="submit"]');
                
                // Disable the button and show a loading state
                publishAllButton.prop('disabled', true);
                publishAllButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Publication en cours...');

                // Show a toast indicating the process has started
                Swal.fire({
                    title: 'Publication lancée',
                    text: 'Le traitement a commencé en arrière-plan. La page se rechargera automatiquement dans 10 secondes.',
                    icon: 'info',
                    timer: 10000,
                    timerProgressBar: true,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                });

                // Reload the page after 10 seconds
                setTimeout(function() {
                    location.reload();
                }, 10000); 
            @endif
        });
    </script>
@endsection
