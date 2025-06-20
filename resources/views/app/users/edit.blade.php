@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
    ? $layout = 'layouts.master'
    : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des utilisateurs
@endsection

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        {{ $titlepage ?? "Gestion des utilisateurs" }}
    @endslot
    @slot('li_1')
        {{ $title ?? "Utilisateurs" }}
    @endslot
    @slot('route')
        {{ route('users.index') }}
    @endslot
    @slot('subtitle')
        {{ $titlepage ?? "Édition" }}
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    Modifier un utilisateur
                </div>
            </div>
            <!-- Formulaire d'édition -->
            <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <!-- Méthode PUT pour l'édition -->

                <div class="card-body">

                    <!-- Formulaire pré-rempli avec le composant -->
                    @include('app.users.form', ['user' => $user, 'selectedRoles' => $userRoles])
                </div>

                <div class="card-footer">
                    <div class="row">
                        <div class="">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('users.index') }}" type="button" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                                    <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                                </a>                                

                                <button type="submit" class="btn btn-warning d-flex justify-content-center align-items-center gap-2" style="height: 40px;">
                                    <i class="ri-edit-2-line label-icon align-middle fs-2"></i>
                                    <span class="text-btn"> Mettre à jour </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let currentStep = 1;
        const totalSteps = 3;
        const prevStep = document.getElementById("prevStep");
        const nextStep = document.getElementById("nextStep");
        const nav = document.getElementById('navigation');

        //const passwordInput = document.getElementById("password");
        //const confirmPasswordInput = document.getElementById("confirm-password");
        //const toggleButton = document.getElementById("togglePassword");
        //const toggleConfirmButton = document.getElementById("toggleConfirmPassword");

        const defaultFields = document.getElementById("default-field");
        const etudiantFields = document.getElementById("etudiant-field");
        const enseignantFields = document.getElementById("enseignant-field");
        const chefdepartementFields = document.getElementById("chefdepartement-field");

        // Initialiser Select2
        $('#roles').select2({
            placeholder: '-- Sélectionnez les rôles --',
            allowClear: true,
            width: '100%'
        });

        // Déclencher l'événement change après l'initialisation de Select2
        $('#roles').trigger('change');

        // Visibilité du mot de passe
        // toggleButton.addEventListener("click", function () {
        //     const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
        //     passwordInput.setAttribute("type", type);
        //     this.textContent = type === "password" ? "👁️" : "🙈";
        // });

        // toggleConfirmButton.addEventListener("click", function () {
        //     const type = confirmPasswordInput.getAttribute("type") === "password" ? "text" : "password";
        //     confirmPasswordInput.setAttribute("type", type);
        //     this.textContent = type === "password" ? "👁️" : "🙈";
        // });

        // Fonction pour afficher/cacher les champs selon les rôles sélectionnés
        function toggleRoleFields() {
            const selectedRoleIds = $('#roles').val() || []; // Tableau des IDs des rôles sélectionnés
            let selectedRoleNames = [];

            // Récupérer les noms des rôles sélectionnés
            $('#roles option:selected').each(function() {
                selectedRoleNames.push($(this).text().toLowerCase());
            });

            // Afficher/masquer les champs pour chaque rôle indépendamment
            // Étudiant
            etudiantFields.style.display = selectedRoleNames.some(name => name.includes('étudiant') || name.includes('etudiant')) ? "block" : "none";

            // Enseignant ou Maitre Mémoire
            enseignantFields.style.display = selectedRoleNames.some(name => name.includes('enseignant') || name.includes('maitre mémoire') || name.includes('maitre memoire')) ? "block" : "none";

            // Chef de Département
            chefdepartementFields.style.display = selectedRoleNames.some(name => name.includes('chef de departement') || name.includes('chef de département')) ? "block" : "none";

            // Afficher les boutons de navigation si le rôle Enseignant est sélectionné
            if (selectedRoleNames.some(name => name.includes('enseignant') || name.includes('maitre mémoire') || name.includes('maitre memoire'))) {
                nav.classList.add("block");
                nav.classList.remove("d-none");
            } else {
                nav.classList.add("d-none");
                nav.classList.remove("block");
            }
        }

        // Fonction pour afficher/cacher les steps
        function showStep(step) {
            document.querySelectorAll('.step').forEach((div, index) => {
                div.classList.toggle('d-none', index !== (step - 1));
            });
            currentStep = step;
            if (step == 1) {
                defaultFields.classList.remove('d-none');
                defaultFields.classList.add('row');
                prevStep.style.display = "none";
                nav.classList.remove('justify-content-center');
                nav.classList.add('justify-content-end');
            } else if (step == totalSteps) {
                defaultFields.classList.add('d-none');
                defaultFields.classList.remove('row');
                nextStep.style.display = "none";
                nav.classList.remove('justify-content-center');
                nav.classList.add('justify-content-start');
            } else {
                defaultFields.classList.add('d-none');
                defaultFields.classList.remove('row');
                nextStep.style.display = "block";
                prevStep.style.display = "block";
                nav.classList.remove('justify-content-end');
                nav.classList.add('justify-content-center');
            }
        }

        // Écouter les changements sur le Select2
        $('#roles').on('change', toggleRoleFields);

        // Navigation entre les steps
        prevStep.addEventListener('click', () => {
            if (currentStep > 1) {
                showStep(currentStep - 1);
            }
        });
        nextStep.addEventListener('click', () => {
            if (currentStep < totalSteps) {
                showStep(currentStep + 1);
            }
        });

        // Exécuter au chargement initial
        showStep(1);
        toggleRoleFields(); 
    });
</script>
@endsection