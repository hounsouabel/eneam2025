@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('css')
    {{--
    <link href="{{ URL::asset('build/css/select2.min.css') }}" rel="stylesheet" type="text/css" /> --}}

    {{-- add --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

@endsection

@section('title')
    Table de spécification - {{ $classe->nom }}
@endsection

@php
    $semestresData = collect(getSemestre($classe->niveau))->map(fn($s) => ['numero' => $s, 'ues' => []]);
@endphp

@section('content')
    @component('components.breadcrumb')
    @slot('title')
    {{ $titlepage ?? 'Table de spécification' }}
    @endslot
    @slot('li_1')
    {{ $title ?? 'Gestion de cours' }}
    @endslot
    @slot('route')
    {{ route('cours_.index') }}
    @endslot
    @slot('subtitle')
    {{ $titlepage ?? 'Modification' }}
    @endslot
    @endcomponent

    <form action="{{ route('cours_.copier') }}" method="POST">
        @csrf
        <input type="hidden" name="departement_id" value="{{$departement->id}}">
        <input type="hidden" name="classe" value="{{ $classe->id }}" />
        <div class="border card rounded-0">
            <div class="card-body">
                <div class="row">
                    <label for="" class="form-label">Copier les TS à partir d'une autre classe</label>
                    <div class="col-12">
                        <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                            <div class="flex-grow-1">
                                <select style="height: 40px; padding-left: 10px; font-size: small;" class="select2-classe form-control" style="height: 43px; font-size: small;" name="source_classe"
                                    required>
                                    <option value="">Selectionner une classe</option>
                                    @foreach ($classes as $c)
                                        @if($c->id != $classe->id && $c->niveau == $classe->niveau)
                                            <option value="{{ $c->id }}">{{ $c->nom }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="mt-3 mt-lg-0" style="margin-left: 10px;">
                                <button type="submit" style="height: 40px;"
                                    class="btn btn-success rounded-0 btn-label waves-effect waves-light"><i
                                        class="align-middle ri-check-line label-icon fs-16 me-2"></i> Copier</button>
                            </div>
                        </div><!-- end card header -->
                    </div>
                    <!--end col-->
                </div>
            </div>
        </div>
    </form>
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Error!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div x-data="formManager({{ json_encode($semestresDataArray) }})" x-ref="formComponent">
        <form action="{{ route('cours_.store', $classe->id) }}" method="post">
            @csrf
            @method('POST')
            <input type="hidden" name="classe" value="{{ $classe->id }}" />
            {{--
            <pre x-text="JSON.stringify(semestres, null, 2)"></pre> --}}
            <template x-for="(semestre, sIndex) in semestres" :key="sIndex">
                <div class="card border mb-4">
                    <div class="card-header">
                        <h4>Semestre <span x-text="semestre.numero"></span></h4>
                    </div>
                    <div class="card-body" x-data>
                        <!-- UE Loop -->
                        <template x-for="(ue, ueIndex) in semestre.ues" :key="ueIndex">
                            <div class="card mb-3 border">
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-md-2">
                                            <label>Code UE</label>
                                            <input style="height: 40px; font-size: small;" type="text" class="form-control"
                                                 :name="`programmation${semestre . numero}[${ueIndex}][code_ue]`"
                                                x-model="ue.code_ue" placeholder="Code UE">
                                            {{-- <small x-show="!ue.code_ue" class="text-danger">Ce champ est
                                                requis.</small> --}}
                                        </div>
                                        <div class="col-md-8">
                                            <label>Unité d'Enseignement</label>
                                            <select style="height: 40px; font-size: small;" class="form-select form-control"
                                                 :name="`programmation${semestre . numero}[${ueIndex}][ue]`"
                                                x-model="ue.ue">
                                                <option value="">Sélectionner une UE</option>
                                                @foreach ($ues as $ueOption)
                                                    <option value="{{ $ueOption->id }}">{{ $ueOption->nom }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label>Crédit</label>
                                            <input style="height: 40px; font-size: small;" type="number"
                                                class="form-control" 
                                               required :name="`programmation${semestre . numero}[${ueIndex}][credit]`"
                                                x-model="ue.credit">
                                        </div>
                                    </div>


                                    <!-- ECUEs Loop -->
                                    <div x-data>
                                        <template x-for="(ecue, ecueIndex) in ue.ecues" :key="ecueIndex">
                                            <div class="row mb-2 mt-2">
                                                <hr>
                                                <div class="col-md-2">
                                                    <input  style="height: 40px; font-size: small;" type="text"
                                                        class="form-control" placeholder="Code EC"
                                                        :name="`programmation${semestre . numero}[${ueIndex}][ecues][${ecueIndex}][code_ecue]`"
                                                        x-model="ecue.code_ecue">
                                                </div>
                                                <div class="col-md-3">
                                                    <select  style="height: 40px; font-size: small;"
                                                        class="form-select" :name="`programmation${semestre . numero}[${ueIndex}][ecues][${ecueIndex}][ecue]`"
                                                        x-model="ecue.ecue">
                                                        <option value="">Sélectionner un EC</option>
                                                        @foreach ($ecues as $ecueOption)
                                                            <option value="{{ $ecueOption->id }}">{{ $ecueOption->nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <select style="height: 40px; font-size: small;" class="form-select"
                                                        :name="`programmation${semestre . numero}[${ueIndex}][ecues][${ecueIndex}][enseignant]`"
                                                        x-model="ecue.enseignant">
                                                        <option value="">Sélectionner un enseignant</option>
                                                        @foreach (getEnseignantsByUfr(getUfr()->id) as $ens)
                                                            <option value="{{ $ens->id }}">{{ $ens->nom }} {{ $ens->prenom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <input required style="height: 40px; font-size: small;" type="number"
                                                        class="form-control" placeholder="Masse"
                                                        :name="`programmation${semestre . numero}[${ueIndex}][ecues][${ecueIndex}][masse]`"
                                                        x-model="ecue.masse">
                                                </div>
                                                <div class="col-md-2 text-start">
                                                    <button style="height: 40px; font-size: small;" type="button"
                                                        class="btn btn-outline-danger btn-md "
                                                        @click="openModal(() => ue.ecues.splice(ecueIndex, 1), 'Voulez-vous vraiment supprimer ce EC ?')"
                                                        {{-- @click="ue.ecues.splice(ecueIndex, 1)" --}}>Supprimer le
                                                        EC</button>
                                                </div>
                                            </div>
                                        </template>

                                        <div class="text-start">
                                            <button type="button" class="btn btn-secondary btn-md"
                                                @click="ue.ecues.push({ code_ecue: '', ecue: '', enseignant: '', masse: '' })">Ajouter
                                                EC</button>
                                        </div>
                                    </div>
                                    <div class="col-md mt-4">
                                        <button type="button" class="btn btn-danger btn-md"
                                            @click="openModal(() => semestre.ues.splice(ueIndex, 1), 'Voulez-vous vraiment supprimer cette UE ?')">Supprimer
                                            l'UE</button>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <button type="button" class="btn btn-primary" @click="semestre.ues.push({
                                code_ue: '',
                                ue: '',
                                credit: '',
                                ecues: [
                                    { code_ecue: '', ecue: '', enseignant: '', masse: '' }
                                ]
                            })">Ajouter une UE</button>
                    </div>
                </div>
            </template>

            <div class="px-2 py-3 mt-3 bg-light d-flex justify-content-between">
                <a href="{{ route('cours_.index') }}" type="button"
                    class="btn btn-info rounded-0 btn-label waves-effect waves-light"><i
                        class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler </a>
                <button type="submit" class="btn btn-success">Enregistrer</button>
            </div>
        </form>
        {{-- Modal de confirmation Bootstrap --}}
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body" x-text="modalMessage">
                        Voulez-vous vraiment supprimer cette UE ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" class="btn btn-danger"
                            @click="confirmDelete(); bootstrap.Modal.getInstance(document.getElementById('confirmDeleteModal')).hide()">Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <!-- Alpine.js -->
    <script defer src="{{URL::asset('build/js/pages/alpine.min.js')}}"></script>
    {{-- <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script> --}}


    {{-- Gestion de modal --}}
    <script>
        function formManager(initialSemestres) {
            return {
                semestres: initialSemestres,
                showConfirmation: false,
                pendingAction: null,

                openModal(action, message = 'Êtes-vous sûr ?') {
                    this.pendingAction = action;
                    this.showConfirmation = true;
                    this.modalMessage = message;

                    // Bootstrap 5 way to show modal
                    const modal = new bootstrap.Modal(document.getElementById('confirmDeleteModal'));
                    modal.show();
                },

                confirmDelete() {
                    if (this.pendingAction) {
                        this.pendingAction();
                        this.pendingAction = null;
                    }
                    this.showConfirmation = false;
                }
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{--
    <script src="{{ URL::asset('/assets/js/app.min.js') }}"></script> --}}
@endsection