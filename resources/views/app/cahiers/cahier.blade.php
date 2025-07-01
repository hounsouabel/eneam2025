@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)
{{-- @section('title')
    Cahier de texte - {{ $classe->nom }}
@endsection
@section('subtitle')
    Département : {{ $classe->filiere->departement->nom }}
@endsection
@section('subsubtitle')
    Filière : {{ $classe->filiere->nom }}
@endsection --}}
@section('css')
    <link href="{{ URL::asset('build/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
<div class="row">
    <div class="col">
        <div class="h-100">
            <!-- Sélection de classe et cours -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="border card rounded-0">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3">
                                    <span class="avatar-title bg-primary rounded-circle fs-18">
                                        <i class="ri-book-open-line"></i>
                                    </span>
                                </div>
                                <div>
                                    <h5 class="card-title mb-1">Cahier de texte</h5>
                                    <p class="text-muted mb-0">Sélectionnez une classe et un cours pour gérer le cahier de texte</p>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="live-preview">
                                <div class="row">
                                    <!-- Sélection de classe -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">
                                            <i class="ri-team-line me-1"></i>
                                            Sélectionner une classe
                                        </label>
                                        <select class="select2-classe form-control" 
                                                name="classe" 
                                                onchange="selectClasse(this)"
                                                style="height: 35px; font-size: small;">
                                            <option value="">-- Choisir une classe --</option>
                                            @foreach ($classes as $c)
                                                <option value="{{ $c->id }}" 
                                                        {{ ($classe && $classe->id == $c->id) ? 'selected' : '' }}
                                                        data-filiere="{{ $c->filiere->nom }}"
                                                        data-departement="{{ $c->filiere->departement->nom }}">
                                                    {{ $c->nom }} - {{ $c->filiere->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if($classe)
                                            <div class="mt-2">
                                                <small class="text-muted">
                                                    <i class="ri-building-line me-1"></i>
                                                    <strong>Département:</strong> {{ $classe->filiere->departement->nom }} |
                                                    <strong>Filière:</strong> {{ $classe->filiere->nom }}
                                                </small>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Sélection de cours -->
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">
                                            <i class="ri-book-line me-1"></i>
                                            Sélectionner un cours
                                        </label>
                                        <select class=" form-control"
                                                name="cours"
                                                onchange="selectCours(this)"
                                                style="height: 35px; font-size: small;"
                                                {{ !$classe ? 'disabled' : '' }}>
                                            <option value="">
                                                {{ $classe ? 'Sélectionner un cours' : 'Choisir d\'abord une classe' }}
                                            </option>
                                            @if($classe)
                                                @foreach ($ecues as $e)
                                                @php
            // Utiliser un séparateur qui ne peut pas être dans l'ID encrypté
            $optionValue = rechercherEcue($e->ecue)->id . '|' . $classe->id . '|' . encryptid($e->id);
        @endphp
                                                    <option value="{{ $optionValue }}"
                                                    {{ ($ecue && $e->ecue == $ecue->id) ? 'selected' : '' }}>
                                                {{ rechercherEcue($e->ecue)->nom }}
                                            </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @if($cours)
                                            <div class="mt-2">
                                                <small class="text-success">
                                                    <i class="ri-check-line me-1"></i>
                                                    <strong>Cours sélectionné:</strong> {{ $ecue->nom }}
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Statistiques rapides -->
                                @if($classe && $ecues->isNotEmpty())
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="alert alert-info border-0">
                                                <div class="d-flex align-items-center">
                                                    <i class="ri-information-line fs-18 me-2"></i>
                                                    <div>
                                                        <strong>{{ $classe->nom }}</strong> - 
                                                        {{ $ecues->count() }} cours disponibles
                                                        @if($cours)
                                                            | Enseignant: {{ $enseignant->nom ?? 'Non assigné' }} {{ $enseignant->prenom ?? '' }}
                                                            | Masse horaire: {{ $masse }}H
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($cours)
                <div class="row">
                    <div class="mb-3 d-flex justify-content-between">
                        @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
                            <a href="{{ route('cahier.create', ['ecue' => $ecue->id, 'programmation_id' => encryptid($cours->id)]) }}">
                                <button disabled type="button" class="btn btn-success add-btn">
                                    <i class="align-bottom ri-add-line me-1"></i> Ajouter un cours au cahier de texte
                                </button>
                            </a>
                            
                        @endif
                        
                        
                        <!-- Modal pour terminer le cours -->
                        <button type="button" class="btn btn-primary add-btn" data-bs-toggle="modal" data-bs-target="#terminerCoursModal">
                            <i class="align-bottom ri-check-double-line me-1"></i> Terminer le cours
                        </button>
                    </div>

                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header align-items-center d-flex">
                                <h4 class="card-title mb-0 flex-grow-1">
                                    <i class="ri-user-line me-2"></i>
                                    Enseignant : {{ $enseignant->nom ?? 'Pas d\'enseignant' }} {{ $enseignant->prenom ?? ''}}
                                </h4>
                                <div>
                                    <h4 class="card-title mb-0 flex-grow-1">
                                        <i class="ri-time-line me-2"></i>
                                        Masse horaire : {{ $masse }}H
                                    </h4>
                                </div>
                            </div>

                            <div class="card-body">
                                @if($cahiers->isNotEmpty())
                                    <div class="table-responsive table-card">
                                        <table class="table table-borderless table-hover table-nowrap align-middle mb-0">
                                            <thead class="table-light">
                                                <tr class="text-muted">
                                                    <th scope="col"><i class="ri-calendar-line me-1"></i>Date</th>
                                                    <th scope="col"><i class="ri-time-line me-1"></i>Heure début</th>
                                                    <th scope="col"><i class="ri-time-line me-1"></i>Heure fin</th>
                                                    <th scope="col"><i class="ri-timer-line me-1"></i>Durée</th>
                                                    <th scope="col"><i class="ri-bar-chart-line me-1"></i>Cumul</th>
                                                    <th scope="col" style="width: 10px;"><i class="ri-settings-line me-1"></i>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($cahiers as $cahier)
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <i class="ri-calendar-2-line text-primary me-2"></i>
                                                                {{ $cahier->date ? date('d/m/Y', strtotime($cahier->date)) : ''}}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span style="font-size: 12px;" class="badge bg-success-subtle text-success">
                                                                {{ $cahier->heure_debut ? date('H:i', strtotime($cahier->heure_debut)) : '' }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span style="font-size: 12px;" class="badge bg-danger-subtle text-danger">
                                                                {{ $cahier->heure_fin ? date('H:i', strtotime($cahier->heure_fin)) : '' }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span style="font-size: 12px;" class="badge bg-info-subtle text-info">
                                                                {{ $cahier->duree }}H
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span style="font-size: 12px;" class="badge bg-primary-subtle text-primary">
                                                                {{ $cahier->cumul }}H
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex gap-1">
                                                                <a href="{{ route('cahier.showw', ['cahier_id' => encryptid($cahier->id)]) }}"
                                                                    class="btn btn-sm btn-info btn-icon waves-effect waves-light"
                                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Voir">
                                                                    <i class="ri-eye-line"></i>
                                                                </a>
                                                                @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR'))
                                                                    <button type="button" 
                                                                            class="btn btn-sm btn-danger btn-icon waves-effect waves-light delete-cahier"
                                                                            data-url="{{ route('cahier.destroy', ['cahier_id' => encryptid($cahier->id)]) }}"
                                                                            data-bs-toggle="modal" 
                                                                            data-bs-target="#confirmDeleteCahierModal"
                                                                            data-bs-toggle="tooltip" 
                                                                            data-bs-placement="top" 
                                                                            title="Supprimer">
                                                                        <i class="ri-delete-bin-line"></i>
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <div class="avatar-lg mx-auto mb-4">
                                            <span class="avatar-title bg-warning-subtle text-warning rounded-circle fs-2">
                                                <i class="ri-book-open-line"></i>
                                            </span>
                                        </div>
                                        <h5 class="text-muted">Aucune entrée dans le cahier</h5>
                                        <p class="text-muted">Commencez par ajouter un cours au cahier de texte.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($classe && $ecues->isNotEmpty())
                <div class="alert alert-warning alert-dismissible alert-additional fade show mb-3" role="alert">
                    <div class="alert-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <i class="ri-book-line fs-16 align-middle"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading">Sélectionner un cours</h5>
                                <p class="mb-0">Classe sélectionnée : <strong>{{ $classe->nom }}</strong>. Veuillez maintenant choisir un cours.</p>
                            </div>
                        </div>
                    </div>
                    <div class="alert-content">
                        <p class="mb-0">{{ $ecues->count() }} cours disponibles pour cette classe</p>
                    </div>
                </div>
            @elseif($classe && $ecues->isEmpty())
                <div class="alert alert-warning alert-dismissible alert-additional fade show mb-3" role="alert">
                    <div class="alert-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <i class="ri-alert-line fs-16 align-middle"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading">Aucun cours disponible</h5>
                                <p class="mb-0">La classe <strong>{{ $classe->nom }}</strong> n'a aucun cours programmé.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-primary alert-dismissible alert-additional fade show mb-3" role="alert">
                    <div class="alert-body">
                        <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                                <i class="ri-team-line fs-16 align-middle"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading">Choisir une classe</h5>
                                <p class="mb-0">Veuillez d'abord sélectionner une classe pour afficher ses cours.</p>
                            </div>
                        </div>
                    </div>
                    <div class="alert-content">
                        <p class="mb-0">{{ $classes->count() }} classes disponibles selon vos permissions</p>
                    </div>
                </div>
            @endif

            <!-- Modal de confirmation pour terminer le cours -->
            @if($cours)
                <div class="modal fade" id="terminerCoursModal" tabindex="-1" aria-labelledby="terminerCoursModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="terminerCoursModalLabel">
                                    <i class="ri-check-double-line me-2"></i>
                                    Confirmer la fin du cours
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-warning">
                                    <i class="ri-alert-line me-2"></i>
                                    <strong>Attention !</strong> Cette action marquera le cours comme terminé.
                                </div>
                                <p>Êtes-vous sûr de vouloir terminer ce cours ?</p>
                                <ul class="text-muted">
                                    <li><strong>Cours :</strong> {{ $ecue->nom ?? 'N/A' }}</li>
                                    <li><strong>Enseignant :</strong> {{ $enseignant->nom ?? 'N/A' }} {{ $enseignant->prenom ?? '' }}</li>
                                    <li><strong>Classe :</strong> {{ $classe->nom }}</li>
                                </ul>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="ri-close-line me-1"></i>
                                    Annuler
                                </button>
                                <form action="{{ route('cahier.terminer_cours') }}" method="POST" style="display: inline;">
                                    @csrf
                                    <input type="hidden" name="ecue" value="{{ $ecue->id }}">
                                    <input type="hidden" name="programmation_id" value="{{ $cours->id }}">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ri-check-double-line me-1"></i>
                                        Terminer le cours
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Modal de confirmation pour suppression -->
            <div class="modal fade" id="confirmDeleteCahierModal" tabindex="-1" aria-labelledby="confirmDeleteCahierModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="confirmDeleteCahierModalLabel">Confirmer la suppression</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-danger">
                                <i class="ri-delete-bin-line me-2"></i>
                                <strong>Attention !</strong> Cette action est irréversible.
                            </div>
                            <p>Voulez-vous vraiment supprimer cette entrée du cahier de texte ?</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <a href="#" id="confirmDeleteBtn" class="btn btn-danger">
                                <i class="ri-delete-bin-line me-1"></i>
                                Supprimer
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    function selectClasse(selectObject) {
        var classeId = selectObject.value;
        console.log('Classe sélectionnée:', classeId);
        
        if (classeId) {
            // Utiliser la route nommée avec l'ID de classe
            var url = "{{ route('cahier.classe', ':classe') }}";
            url = url.replace(':classe', classeId);
            console.log('URL générée:', url);
            window.location.href = url;
        } else {
            // Rediriger vers la page sans paramètres
            window.location.href = "{{ route('cahier') }}";
        }
    }

    function selectCours(selectObject) {
    var value = selectObject.value;
    console.log('Cours sélectionné:', value);
    
    if (value) {
        // Maintenant on utilise | comme séparateur au lieu de /
        var parts = value.split('|');
        console.log('Parts:', parts.length);
        console.log('Parts détail:', parts);
        
        if (parts.length === 3) {
            var ecue_id = parts[0];
            var classe_id = parts[1];
            var programmation_id = parts[2];
            
            console.log('Détails séparés:');
            console.log('- ECUE ID:', ecue_id);
            console.log('- Classe ID:', classe_id);
            console.log('- Programmation ID:', programmation_id);
            
            // Construction de l'URL
            var url = "{{ route('cahier.cours', [':classe', ':ecue', ':programmation']) }}";
            url = url.replace(':classe', classe_id)
                    .replace(':ecue', ecue_id)
                    .replace(':programmation', programmation_id);
            
            console.log('URL générée:', url);
            window.location.href = url;
        } else {
            console.error('Format de valeur incorrect. Attendu: 3 parties, reçu:', parts.length);
            console.error('Valeur complète:', value);
            console.error('Parties:', parts);
            
            // Optionnel : afficher une alerte à l'utilisateur
            alert('Erreur dans la sélection du cours. Veuillez rafraîchir la page et réessayer.');
        }
    }
}

    // Debug: Afficher les routes dans la console
    console.log('Route cahier:', "{{ route('cahier') }}");
    console.log('Route cahier.classe:', "{{ route('cahier.classe', 'CLASSE_ID') }}");
    
    // Gestion du modal de confirmation de suppression
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.delete-cahier');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const deleteUrl = this.getAttribute('data-url');
                confirmDeleteBtn.setAttribute('href', deleteUrl);
            });
        });
    });
</script>
@endsection