@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)
@section('title')
    Cahier de texte - {{ $cahier->programmation->classe->nom }}
@endsection
@section('subtitle')
    Département : {{ $cahier->programmation->classe->filiere->departement->nom }}
@endsection
@section('subsubtitle')
    Filière : {{ $cahier->programmation->classe->filiere->nom }}
@endsection
@section('css')
    <link rel="stylesheet" href="{{ URL::asset('build/css/flatpickr.min.css')}}">
@endsection
@section('content')
    <form action="{{ route('cahier.update', ['cahier_id' => encryptid($cahier->id)]) }}" method="post">
        @csrf
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Matière : {{ $cahier->ecue->nom }}</h4>
            </div><!-- end card header -->

            <div class="card-body">
                <div class="row">
                    <div class="mb-3 col-md-12">
                        <label for="" class="form-label">Date <span style="color: red">*</span></label>
                        <input type="text" value="{{ \Carbon\Carbon::parse($cahier->date)->format('d/m/Y')}}"
                            name="date" class="form-control" 
                            data-date-format="d/m/Y" readonly>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="" class="form-label">Heure début <span style="color: red">*</span></label>
                        <input type="text" value="{{ \Carbon\Carbon::parse($cahier->heure_debut)->format('H:i') }}" name="heure_debut" id="timepicker1"
                            class="form-control"  data-date-format="H:i" readonly>
                    </div>
                    <div class="mb-3 col-md-6">
                        <label for="" class="form-label">Heure fin <span style="color: red">*</span></label>
                        <input type="text" value="{{ \Carbon\Carbon::parse($cahier->heure_fin)->format('H:i') }}" name="heure_fin" id="timepicker2"
                            class="form-control"  data-date-format="H:i" readonly>
                    </div>
                    <div class="mb-3 col-md-12">
                        <label for="" class="form-label">Libellé <span style="color: red">*</span></label>
                        <div class="form-control" style="min-height: 150px; background-color: #f8f9fa; border: 1px solid #dee2e6;">
                            {!! $cahier->libelles !!}
                        </div>
                        <!-- Ou si vous préférez garder le textarea -->
                        <!-- <textarea class="form-control" name="libelles" readonly style="min-height: 150px; background-color: #f8f9fa;">{{ strip_tags($cahier->libelles) }}</textarea> -->
                    </div>
                </div>
            </div><!-- end card body -->

            <div class="card-footer">
                <div class="px-2 py-3 mt-3 bg-light d-flex justify-content-between">
                    @php
                        $programmation = App\Models\Programmation::find($cahier->programmation_id);
                        $classe = $programmation->classe; // Assurez-vous que cette relation existe
                    @endphp
                    <a href="{{ route('cahier', ['ecue' => $cahier->ecue->id, 'classe' => $classe, 'programmation_id' => encryptid($cahier->programmation_id)]) }}"
                        type="button" class="btn btn-info rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-arrow-drop-left-line label-icon fs-16 me-2"></i> Annuler </a>
                    <button disabled type="submit" class="btn btn-success rounded-0 btn-label waves-effect waves-light"><i
                            class="align-middle ri-check-line label-icon fs-16 me-2"></i> Modifier</button>

                </div>
            </div>
        </div>
    </form>
@endsection
@section('script')
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="{{ URL::asset('build/js/pages/flatpickr.min.js')}}"></script>
    <script src="{{ URL::asset('build/js/pages/flatpickr_fr.js')}}"></script>

    <script>

        flatpickr("#datepicker", {
            enableTime: false, // Enable time selection
            dateFormat: "d/m/Y", // Customize the date and time format as needed
            locale: "fr",
        });

        flatpickr("#timepicker", {
            enableTime: true, // Enable time selection
            noCalendar: true,
            enableSeconds: false,
            dateFormat: "H:i", // Customize the date and time format as needed
            locale: "fr",
        });
    </script>

    <script src="{{ URL::asset('build/js/ckeditor.js') }}"></script>
    <script src="{{ URL::asset('build/js/form-editor.init.js') }}"></script>
@endsection