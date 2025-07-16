@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Planification des soutenances
@endsection

@section('css')
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
    <style>
        /* Style des cards */
        .card-stat {
            transition: all 0.3s ease;
            border-left: 4px solid #3b82f6;
        }

        .card-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card-stat .card-title {
            font-size: 0.9rem;
            color: #64748b;
        }

        .card-stat .fs-3 {
            color: #1e293b;
            font-weight: 600;
        }

        /* Style de la datatable */
        #example th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        /* Style du cycle */
        .cycle-circle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-weight: bold;
            color: #fff;
            text-align: center;
            font-size: 16px;
        }

        .cycle-licence {
            background-color: #cccccc;
        }

        .cycle-master {
            background-color: #cccccc;
        }
    </style>
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title') Planification @endslot
        @slot('li_1') Soutenances @endslot
        @slot('route') {{ route('soutenances.planning') }} @endslot
        @slot('subtitle') Par jour @endslot
    @endcomponent

    <!-- Cards Stats -->
    <!--div class="row">
        <div class="col-md-4">
            <div class="card card-stat position-relative" style="min-height: 90px;">
                <div class="card-body py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fs-4 text-primary">
                            <i class="ri-file-list-3-line fs-1"></i>
                        </span>
                        <span class="card-title mb-0 fw-light text-uppercase text-primary">Soutenances</span>
                    </div>
                    <span class="fs-1 fw-semibold text-end position-absolute text-primary"
                        style="right: 1.5rem; bottom: 1rem;" id="stat-soutenances">{{ $soutenances->count() }}</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-stat position-relative" style="min-height: 90px;">
                <div class="card-body py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fs-4 text-secondary">
                            <i class="ri-door-line fs-1"></i>
                        </span>
                        <span class="card-title mb-0 fw-light text-uppercase text-secondary">Salles occupées</span>
                    </div>
                    <span class="fs-1 fw-semibold text-end position-absolute text-secondary"
                        style="right: 1.5rem; bottom: 1rem;" id="stat-salles">{{ $soutenances->pluck('salle_id')->unique()->count() }}</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-stat position-relative" style="min-height: 90px;">
                <div class="card-body py-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fs-4 text-warning">
                            <i class="ri-group-line fs-1"></i>
                        </span>
                        <span class="card-title mb-0 fw-light text-uppercase text-warning">Jurys</span>
                    </div>
                    <span class="fs-1 fw-semibold text-end position-absolute text-warning"
                        style="right: 1.5rem; bottom: 1rem;" id="stat-jurys">{{ $soutenances->flatMap(function($soutenance) { return [$soutenance->president_id, $soutenance->vice_president_id, $soutenance->examinateur_id, $soutenance->rapporteur_id]; })->filter()->unique()->count() }}</span>
                </div>
            </div>
        </div>
    </div-->

    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
            <div class="card-title mb-0">
                Liste des soutenances
            </div>
        </div>

        <div class="card-body">
            <table id="example" class="table table-bordered dt-responsive wrap table-striped align-top" style="width:100%;">
                <thead>
                    <tr>
                        <th width="25%">Thème</th>
                        <th width="15%">Étudiant(s)</th>
                        <th width="20%">Jury</th>
                        <th width="5%">Salle</th>
                        <th width="12%">Date</th>
                        <th width="8%">Heure</th>
                        <th width="5%">Cycle</th>
                        @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
                            <th width="15%">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($soutenances as $soutenance)
                        <tr data-id="{{ $soutenance->id }}">
                            <td class="fw-semibold">
                                <i class="ri-book-line label-icon text-primary align-middle fs-4"></i>
                                {{ $soutenance->binome?->memoire?->theme ?? 'N/A' }}
                            </td>
                            <td>
                                <i class="ri-user-line label-icon align-middle fs-5"></i>
                                {{ $soutenance->binome->etudiant1 ? ($soutenance->binome->etudiant1->nom ?? 'N/A') . ' ' . ($soutenance->binome->etudiant1->prenoms ?? '') : '' }}<br/>
                                <i class="ri-user-line label-icon align-middle fs-5"></i>
                                {{ $soutenance->binome->etudiant2 ? ($soutenance->binome->etudiant2->nom ?? 'N/A') . ' ' . ($soutenance->binome->etudiant2->prenoms ?? '') : '' }}
                            </td>
                            <td>
                                @if ($soutenance->president)
                                    <i class="ri-team-line label-icon align-middle fs-5"></i>
                                    {{ $soutenance->president->civilite . ' ' . $soutenance->president->nom . ' ' . $soutenance->president->prenom }}<br/>
                                @endif
                                @if ($soutenance->vice_president)
                                    <i class="ri-team-line label-icon align-middle fs-5"></i>
                                    {{ $soutenance->vice_president->civilite . ' ' . $soutenance->vice_president->nom . ' ' . $soutenance->vice_president->prenom }}<br/>
                                @endif
                                @if ($soutenance->examinateur)
                                    <i class="ri-team-line label-icon align-middle fs-5"></i>
                                    {{ $soutenance->examinateur->civilite . ' ' . $soutenance->examinateur->nom . ' ' . $soutenance->examinateur->prenom }}<br/>
                                @endif
                                @if ($soutenance->rapporteur)
                                    <i class="ri-team-line label-icon align-middle fs-5"></i>
                                    {{ $soutenance->rapporteur->civilite . ' ' . $soutenance->rapporteur->nom . ' ' . $soutenance->rapporteur->prenom }}
                                @endif
                            </td>
                            <td style="text-align: center" class="text-primary fs-5">{{ $soutenance->salle?->nom ?? 'N/A' }}</td>
                            <td>
                                <i class="ri-calendar-line label-icon align-middle fs-4"></i>
                                {{ $soutenance->date->translatedFormat('j M Y') }}
                            </td>
                            <td>
                                <i class="ri-time-line label-icon align-middle fs-4"></i>
                                {{ $soutenance->heure->format('H:i') }}
                            </td>
                            <td style="text-align: center">
                                <span class="cycle-circle {{ $soutenance->binome->etudiant1->classe->cycle->code == 'L' ? 'cycle-licence' : 'cycle-master' }}">
                                    {{ $soutenance->binome->etudiant1->classe->cycle->code }}
                                </span>
                            </td>
                            @if (Auth::user()->hasRole('ROLE_ADMINISTRATEUR') || Auth::user()->hasRole('ROLE_MANAGER'))
                                <td>
                                    <div class="">
                                        <!-- Bouton pour les fiches de présence -->
                                        <button type="button" class="btn rounded-0 btn-sm btn-primary" 
                                                title="Télécharger les fiches de présence" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#confirmDownloadPresenceModal" 
                                                data-binome-id="{{ $soutenance->binome->id }}"
                                               style="width:100%"
>
                                            <i class="ri-download-2-line me-1"></i> Présence
                                        </button>
                                        <!-- Bouton pour le PV de soutenances -->
                                        <button type="button" class="btn rounded-0 btn-sm btn-info" 
                                                title="Télécharger le PV de soutenances" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#confirmDownloadSoutenanceModal" 
                                                data-binome-id="{{ $soutenance->binome->id }}"
                                                style="width:100%">
                                            <i class="ri-download-2-line me-1"></i> PV
                                        </button>
                                        {{-- <!-- Bouton de suppression -->
                                        <button type="button" class="btn btn-danger btn-sm" 
                                                title="Supprimer la soutenance"
                                                data-id="{{ $soutenance->id }}">
                                            <i class="ri-delete-bin-2-line"></i>
                                        </button> --}}
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="deleteSoutenanceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0">
                <div class="modal-header bg-danger-subtle">
                    <h5 class="modal-title text-danger">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    <p>Voulez-vous vraiment supprimer cette soutenance ?</p>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger" id="confirm-delete-soutenance">Supprimer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation pour les fiches de présence -->
    <div class="modal fade" id="confirmDownloadPresenceModal" tabindex="-1" aria-labelledby="confirmDownloadPresenceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDownloadPresenceModalLabel">Confirmer le téléchargement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    Voulez-vous télécharger les fiches de présence pour ce binôme ?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <a id="downloadPresenceLink" href="#" class="btn btn-primary">Télécharger</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation pour le PV de soutenances -->
    <div class="modal fade" id="confirmDownloadSoutenanceModal" tabindex="-1" aria-labelledby="confirmDownloadSoutenanceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDownloadSoutenanceModalLabel">Confirmer le téléchargement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body">
                    Voulez-vous télécharger le PV de soutenances pour ce binôme ?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <a id="downloadSoutenanceLink" href="#" class="btn btn-primary">Télécharger</a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

    <script src="{{ URL::asset('assets/js/pages/datatables.init.js') }}"></script>

    <script>
        $(document).ready(function () {
            // Gestion des modals de téléchargement
            const presenceModal = document.getElementById('confirmDownloadPresenceModal');
            if (presenceModal) {
                presenceModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const binomeId = button.getAttribute('data-binome-id');
                    const downloadLink = presenceModal.querySelector('#downloadPresenceLink');
                    if (downloadLink && binomeId) {
                        downloadLink.setAttribute('href', `/admin/print-presence/${binomeId}`);
                    } else {
                        console.error('Lien de téléchargement ou ID manquant pour les fiches de présence');
                    }
                });
            }

            const soutenanceModal = document.getElementById('confirmDownloadSoutenanceModal');
            if (soutenanceModal) {
                soutenanceModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const binomeId = button.getAttribute('data-binome-id');
                    const downloadLink = soutenanceModal.querySelector('#downloadSoutenanceLink');
                    if (downloadLink && binomeId) {
                        downloadLink.setAttribute('href', `/admin/print-evaluation/${binomeId}`);
                    } else {
                        console.error('Lien de téléchargement ou ID manquant pour le PV de soutenances');
                    }
                });
            }
        });
    </script>
@endsection