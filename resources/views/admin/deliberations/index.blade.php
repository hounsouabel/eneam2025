@extends('layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Liste des délibérations</h4>
                        <a href="{{ route('deliberations.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Nouvelle délibération
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Classe</th>
                                    <th>Semestre</th>
                                    <th>Année</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($deliberations as $deliberation)
                                    <tr>
                                        <td>{{ $deliberation->id }}</td>
                                        <td>{{ $deliberation->nom }}</td>
                                        <td>{{ $deliberation->type ?? 'Non spécifié' }}</td>
                                        <td>{{ $deliberation->date->format('d/m/Y') }}</td>
                                        <td>{{ $deliberation->class->nom }}</td>
                                        <td>{{ $deliberation->semestre }}</td>
                                        <td>{{ $deliberation->annee->nom }}</td>
                                        <td>
                                            @if ($deliberation->isfinal)
                                                <span class="badge badge-success">Publiée</span>
                                            @else
                                                <span class="badge badge-warning">En attente</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('deliberations.show', $deliberation) }}" class="btn btn-sm btn-info" title="Voir">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                <a href="{{ route('deliberations.download', $deliberation) }}" class="btn btn-sm btn-secondary" title="Télécharger">
                                                    <i class="fa fa-download"></i>
                                                </a>
                                                <a href="{{ route('deliberations.edit', $deliberation) }}" class="btn btn-sm btn-primary" title="Modifier">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                @if (!$deliberation->isfinal)
                                                    <form action="{{ route('deliberations.publish', $deliberation) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" class="btn btn-sm btn-success" title="Publier" onclick="return confirm('Êtes-vous sûr de vouloir publier cette délibération ?')">
                                                            <i class="fa fa-check-circle"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('deliberations.destroy', $deliberation) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette délibération ?')">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Aucune délibération disponible</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $deliberations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
