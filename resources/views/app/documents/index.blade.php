@extends('layouts.master')

@section('title')
    Gestion des binômes et des Jurys
@endsection

@section('css')
    <link
        href="https://cdn.datatables.net/v/bs5/jq-3.7.0/jszip-3.10.1/dt-2.1.8/b-3.1.2/b-colvis-3.1.2/b-html5-3.1.2/b-print-3.1.2/r-3.0.3/sb-1.8.1/sp-2.3.3/sl-2.1.0/datatables.min.css"
        rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            {{ $titlepage ?? "Gestion des binômes et des Jurys" }}
        @endslot
        @slot('li_1')
            {{ $title ?? "Documents" }}
        @endslot
        @slot('route')
            {{ route('documents.index') }}
        @endslot
        @slot('subtitle')
            {{ $titlepage ?? "Liste" }}
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                    <div class="card-title mb-0">
                        Liste des Binômes et Jurys
                    </div>
                </div>
                <div class="card-body">
                    <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Étudiants</th>
                                <th>Président</th>
                                <th>Vice-Président</th>
                                <th>Date</th>
                                <th width="20px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($binomes as $binome)
                                <tr>
                                    <td>
                                        {{ $binome->etudiant1->nom ?? 'N/A' }} & {{ $binome->etudiant2->nom ?? 'N/A' }}
                                    </td>
                                    <td>
                                        @if($binome->jury)
                                            {{ $binome->jury->president->name ?? 'Non défini' }}
                                        @else
                                            Non défini
                                        @endif
                                    </td>
                                    <td>
                                        @if($binome->jury)
                                            {{ $binome->jury->vice_president->name ?? 'Non défini' }}
                                        @else
                                            Non défini
                                        @endif
                                    </td>
                                    <td>{{ $binome->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <!-- Bouton pour les fiches de présence -->
                                            <button type="button" class="btn rounded-0 btn-sm btn-primary" 
                                                    title="Télécharger les fiches de présence" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#confirmDownloadPresenceModal" 
                                                    data-binome-id="{{ $binome->id }}">
                                                <i class="ri-download-2-line me-1"></i> Fiches
                                            </button>
                                            <!-- Bouton pour le PV de soutenances -->
                                            <button type="button" class="btn rounded-0 btn-sm btn-info" 
                                                    title="Télécharger le PV de soutenances" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#confirmDownloadSoutenanceModal" 
                                                    data-binome-id="{{ $binome->id }}">
                                                <i class="ri-download-2-line me-1"></i> PV
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmDownloadPresenceModal" tabindex="-1" aria-labelledby="confirmDownloadPresenceModalLabel" aria-hidden="true">
            <div class="modal-dialog">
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

        <div class="modal fade" id="confirmDownloadSoutenanceModal" tabindex="-1" aria-labelledby="confirmDownloadSoutenanceModalLabel" aria-hidden="true">
            <div class="modal-dialog">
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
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
    document.addEventListener('DOMContentLoaded', function () {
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