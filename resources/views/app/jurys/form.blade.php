
<div class='repeater'>
    <div data-repeater-list="jurys">
        <div data-repeater-item>
            <div class="border card rounded-0 mb-3">
                <div class="card-header">
                    <h5 class="jury-number">Jury #1</h5>
                </div>
                <div class="card-body">
                    <div class="py-2 row">
                        <div class="mb-3 col-md-4">
                            <label for="nom" class="form-label">Nom du jury <span class="text-danger"> *</span></label>
                            <input  class="form-control" name="nom" required>
                            @error('jurys.*.nom')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="cycle" class="form-label">Cycle</label>
                            <select class="form-select cycle-select" name="cycle" required>
                                <option value="">Sélectionner un cycle</option>
                                <option value="licence">Licence</option>
                                <option value="master">Master</option>
                            </select>
                            @error('jurys.*.cycle')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-4">
                            <label for="statut" class="form-label">Statut</label>
                            <select class="form-select" name="statut" required>
                                <option value="À valider">À valider</option>
                                <option value="Validé">Validé</option>
                            </select>
                            @error('jurys.*.statut')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-4 president-section">
                            <label for="president" class="form-label">Président</label>
                            <select class="form-select" name="president" required>
                                <option value="">Sélectionner un enseignant</option>
                                @foreach ($enseignants as $enseignant)
                                    <option value="{{ $enseignant->id }}">{{ $enseignant->nom }} {{ $enseignant->prenoms }}</option>
                                @endforeach
                            </select>
                            @error('jurys.*.president')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-4 vice-president-section" style="display: none;">
                            <label for="vice_president" class="form-label">Vice-Président</label>
                            <select class="form-select" name="vice_president">
                                <option value="">Sélectionner un enseignant</option>
                                @foreach ($enseignants as $enseignant)
                                    <option value="{{ $enseignant->id }}">{{ $enseignant->nom }} {{ $enseignant->prenoms }}</option>
                                @endforeach
                            </select>
                            @error('jurys.*.vice_president')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-4 examinateur-section" style="display: none;">
                            <label for="examinateur" class="form-label">Examinateur</label>
                            <select class="form-select" name="examinateur">
                                <option value="">Sélectionner un enseignant</option>
                                @foreach ($enseignants as $enseignant)
                                    <option value="{{ $enseignant->id }}">{{ $enseignant->nom }} {{ $enseignant->prenoms }}</option>
                                @endforeach
                            </select>
                            @error('jurys.*.examinateur')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3 col-md-4 rapporteur-section" style="display: none;">
                            <label for="rapporteur" class="form-label">Rapporteur</label>
                            <select class="form-select" name="rapporteur">
                                <option value="">Sélectionner un enseignant</option>
                                @foreach ($enseignants as $enseignant)
                                    <option value="{{ $enseignant->id }}">{{ $enseignant->nom }} {{ $enseignant->prenoms }}</option>
                                @endforeach
                            </select>
                            @error('jurys.*.rapporteur')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <input data-repeater-delete type="button" class="btn btn-danger" value="Supprimer le jury"/>
                </div>
            </div>
        </div>
    </div>
    <input data-repeater-create type="button" class="btn btn-primary repeater-button" value="Ajouter un jury" />
</div>

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery.repeater@1.2.1/jquery.repeater.min.js"></script>
    <script>
        $(document).ready(function () {
            // Fonction pour mettre à jour les numéros des jurys
            function updateJuryNumbers() {
                $('.repeater [data-repeater-item]').each(function(index) {
                    $(this).find('.jury-number').text('Jury #' + (index + 1));
                });
            }

            $('.repeater').repeater({
                initEmpty: false,
                show: function () {
                    $(this).slideDown();
                    toggleFields($(this));
                    updateJuryNumbers(); // Mettre à jour les numéros après l'ajout
                },
                hide: function (deleteElement) {
                    if (confirm("Voulez-vous vraiment supprimer ce jury ?")) {
                        $(this).slideUp(deleteElement);
                        setTimeout(updateJuryNumbers, 500); // Mettre à jour les numéros après la suppression
                    }
                },
                isFirstItemUndeletable: false
            });

            function toggleFields(element) {
                element.find('.cycle-select').on('change', function () {
                    var cycle = $(this).val();
                    var parent = $(this).closest('[data-repeater-item]');
                    parent.find('.vice-president-section').hide();
                    parent.find('.examinateur-section').hide();
                    parent.find('.rapporteur-section').hide();

                    if (cycle === 'licence') {
                        parent.find('.vice-president-section').show();
                    } else if (cycle === 'master') {
                        parent.find('.examinateur-section').show();
                        parent.find('.rapporteur-section').show();
                    }
                });
            }

            // Initialisation pour les éléments existants
            toggleFields($('.repeater'));
            updateJuryNumbers(); // Initialiser les numéros au chargement

            $('.repeater-button').click(function () {
                setTimeout(function () {
                    var newItem = $('.repeater').find('[data-repeater-item]').last();
                    toggleFields(newItem);
                    updateJuryNumbers(); // Mettre à jour les numéros après l'ajout
                }, 100);
            });
        });
    </script>
@endsection