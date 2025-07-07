@php
    $layout = 'layouts.master';

    if (Auth::check() && Auth::user()->hasRole('ROLE_DELIBERATION')) {
        $layout = 'layouts.master-other';
    }
@endphp

@extends($layout)

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header"><h4>Progression de l'importation</h4></div>

                <div class="card-body">
                    <p>Votre importation est en cours de traitement. Cette page se mettra à jour automatiquement.</p>

                    @if($batch)
                        <div id="batch-status-container">
                            <div class="progress" style="height: 25px;">
                                <div id="progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ $batch->progress() }}%;" aria-valuenow="{{ $batch->progress() }}" aria-valuemin="0" aria-valuemax="100">{{ $batch->progress() }}%</div>
                            </div>

                            <div class="mt-3">
                                <p><strong>ID du lot :</strong> {{ $batch->id }}</p>
                                <p><strong>Statut :</strong> <span id="batch-status">En cours...</span></p>
                                <p><strong>Fichiers traités :</strong> <span id="processed-jobs">{{ $batch->processedJobs() }}</span> / {{ $batch->totalJobs }}</p>
                            </div>
                        </div>

                        <div id="batch-finished-container" style="display: none;">
                            <div class="alert alert-success">
                                <h4>Importation terminée !</h4>
                                <p>Tous les fichiers ont été traités.</p>
                                <a href="{{ route('deliberations.index') }}" class="btn btn-primary">Retour à la liste des délibérations</a>
                            </div>
                        </div>

                    @else
                        <div class="alert alert-danger">
                            Lot d'importation non trouvé.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const batchId = '{{ $batch->id ?? null }}';
        if (batchId) {
            const progressBar = document.getElementById('progress-bar');
            const batchStatus = document.getElementById('batch-status');
            const processedJobs = document.getElementById('processed-jobs');
            const batchStatusContainer = document.getElementById('batch-status-container');
            const batchFinishedContainer = document.getElementById('batch-finished-container');

            const interval = setInterval(function () {
                fetch(`{{ route('deliberations.batch-status-json', ['batchId' => $batch->id]) }}`)
                    .then(response => response.json())
                    .then(data => {
                        progressBar.style.width = data.progress + '%';
                        progressBar.innerText = data.progress + '%';
                        processedJobs.innerText = data.processedJobs;

                        if (data.finishedAt) {
                            clearInterval(interval);
                            batchStatus.innerText = 'Terminé';
                            batchStatusContainer.style.display = 'none';
                            batchFinishedContainer.style.display = 'block';

                            // Rediriger après 3 secondes
                            setTimeout(function() {
                                window.location.href = "{{ route('deliberations.index') }}";
                            }, 3000);
                        }
                    });
            }, 2000);
        }
    });
</script>
@endpush
