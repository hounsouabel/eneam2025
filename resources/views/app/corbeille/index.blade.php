@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title', 'Corbeille - ' . ucfirst($modelName))

@section('content')

@component('components.breadcrumb')
    @slot('title')
        Corbeille des {{ ucfirst($modelName) }}
    @endslot
    @slot('li_1')
        Corbeille
    @endslot
    @slot('route')
        {{ route('corbeille.index', ['modelName' => $modelName]) }}
    @endslot
    @slot('subtitle')
        Liste des éléments supprimés
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    Liste des éléments supprimés
                </div>
            </div>
            <div class="card-body">
                <table id="corbeilleTable" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th width="100px">ID</th>
                            <th>Nom</th>
                            <th width="20px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->nom }}</td> <!-- Suppose que chaque modèle a un champ 'nom' -->
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('corbeille.restore', ['modelName' => $modelName, 'id' => $item->id]) }}" class="btn btn-sm btn-success"><i class="mdi mdi-replay"></i></a>
                                        <a href="{{ route('corbeille.destroy', ['modelName' => $modelName, 'id' => $item->id]) }}" class="btn btn-sm btn-danger"><i class="ri-delete-bin-2-line"></i></a>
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

@endsection
