<div class="form-section">
    <h2>Informations étudiant</h2>

    <div class="form-row">
        <label for="nom_prenoms">
            <span class="label-number">1.</span> NOM DE L'ETUDIANT
        </label>
        <input type="text" name="nom" value="{{ old('nom', $formulaire->nom ?? '') }}" class="form-control @error('nom') is-invalid @enderror" id="nom_prenoms" v-model="formData.nom_prenoms" required placeholder="Entrez votre nom">
        @error('nom')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-row">
        <label for="nom_prenoms">
            <span class="label-number">2.</span> PRENOM DE L'ETUDIANT
        </label>
        <input type="text" name="prenom" value="{{ old('prenom', $formulaire->prenom ?? '') }}" class="form-control @error('prenom') is-invalid @enderror" id="nom_prenoms" v-model="formData.nom_prenoms" required placeholder="Entrez votre prénom">
        @error('prenom')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-row">
        <label for="matricule">
            <span class="label-number">3.</span> N° MATRICULE DE L'ETUDIANT
        </label>
        <input type="text" name="matricule" value="{{ old('matricule', $formulaire->matricule ?? '') }}" class="form-control @error('matricule') is-invalid @enderror" id="matricule" v-model="formData.matricule" required placeholder="Votre numéro de matricule">
        @error('matricule')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-row">
        <label for="groupe">
            <span class="label-number">4.</span> FILIERE/ANNEE/GROUPE 
        </label>
        <input type="text" name="classe" value="{{ old('classe', $formulaire->classe ?? '') }}" class="form-control @error('classe') is-invalid @enderror" id="classe" v-model="formData.groupe" placeholder="Ex: IG1 A">>
        @error('classe')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
</div>

<dix class="form-section">
    <h2>Informations académiques</h2>

    <div class="form-row">
        <label for="annee_academique">
            <span class="label-number">5.</span> ANNEE ACADEMIQUE ACTUELLE
        </label>
        <div class="select-wrapper">
        <select name="annee" id="annee_academique" class="form-control @error('annee') is-invalid @enderror" required>
    <option value="" disabled selected>Sélectionnez</option>
    @foreach ($academicYears as $year)
        <option value="{{ $year }}" {{ old('annee', $formulaire->annee ?? '') == $year ? 'selected' : '' }}>
            {{ $year }}
        </option>
    @endforeach
</select>
        </div>
        @error('annee')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-row dual-inputs">
        <div class="input-group">
            <label for="date_deliberation">
              <span class="label-number">6.</span> DATE DE DELIBERATION
            </label>
            <input type="date" name="date_delibaration" value="{{ old('date_delibaration', $formulaire->date_delibaration ?? '') }}" class="form-control @error('date_delibaration') is-invalid @enderror" id="date_delibaration" v-model="formData.date_deliberation" required>
        </div>
        @error('date_delibaration')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-row">
        <div class="input-group">
            <label for="date_demande">
              <span class="label-number">7.</span> DATE DE LA DEMANDE
            </label>
            <input type="date" name="date_demande" value="{{ old('date_demande', $formulaire->date_demande ?? '') }}" class="form-control @error('date_demande') is-invalid @enderror" id="date_demande" v-model="formData.date_demande" required>
        </div>
        @error('date_demande')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
    
</dix>

<div class="form-section">
    <h2>Détails de la réclamation</h2>

    <div class="form-row radio-group">
        <label for="type_reclamation">
            <span class="label-number">8.</span> TYPE DE LA RECLAMATION (cochez une case) :
        </label>
        <div class="radio-options">
            <label class="radio-option">
                <input type="checkbox" name="type_reclamation" value="Erreur matérielle de report de note" {{ old('type_reclamation', $formulaire->type_reclamation ?? '') == 'Erreur matérielle de report de note' ? 'checked' : '' }}>
                <span class="radio-custom"></span>
                <span class="radio-label">L'effort fourni ne reflète pas la note obtenue</span>
            </label>

            <label class="radio-option">
                <input type="checkbox" name="type_reclamation" value="Erreur de calcul de moyenne" {{ old('type_reclamation', $formulaire->type_reclamation ?? '') == 'Erreur de calcul de moyenne' ? 'checked' : '' }}>
                <span class="radio-custom"></span>
                <span class="radio-label">Ma note de TP n'a pas été prise en compte</span>
            </label>

            <label class="radio-option">
                <input type="checkbox" name="type_reclamation" value="Absence de note" {{ old('type_reclamation', $formulaire->type_reclamation ?? '') == 'Absence de note' ? 'checked' : '' }}>
                <span class="radio-custom"></span>
                <span class="radio-label">Ma note de contrôle continu n'a pas été prise en compte</span>
            </label>

            <label class="radio-option">
                <input type="checkbox" name="type_reclamation" value="Absence de note" {{ old('type_reclamation', $formulaire->type_reclamation ?? '') == 'Absence de note' ? 'checked' : '' }}>
                <span class="radio-custom"></span>
                <span class="radio-label">Certaines évaluations n'ont pas été prise en compte</span>
            </label>

            <label class="radio-option">
                <input type="checkbox" name="type_reclamation" value="Absence de note" {{ old('type_reclamation', $formulaire->type_reclamation ?? '') == 'Absence de note' ? 'checked' : '' }}>
                <span class="radio-custom"></span>
                <span class="radio-label">La matière n'a pas été prise en compte</span>
            </label>

            <label class="radio-option">
                <input type="checkbox" name="type_reclamation" value="Absence de note" {{ old('type_reclamation', $formulaire->type_reclamation ?? '') == 'Absence de note' ? 'checked' : '' }}>
                <span class="radio-custom"></span>
                <span class="radio-label">J'avais déjà validé cette matière</span>
            </label>

            <label class="radio-option">
                <input type="checkbox" name="type_reclamation" value="Absence de note" {{ old('type_reclamation', $formulaire->type_reclamation ?? '') == 'Absence de note' ? 'checked' : '' }}>
                <span class="radio-custom"></span>
                <span class="radio-label">Mon nom est est sur la liste mais mes résultats sont voilés</span>
            </label>

            <label class="radio-option">
                <input type="checkbox" name="type_reclamation" value="Absence de note" {{ old('type_reclamation', $formulaire->type_reclamation ?? '') == 'Absence de note' ? 'checked' : '' }}>
                <span class="radio-custom"></span>
                <span class="radio-label">Mon nom n'est pas sur la liste</span>
            </label>

            <label class="radio-option">
                <input type="checkbox" name="type_reclamation" value="Autre" id="type_reclamation_autre" {{ old('type_reclamation', $formulaire->type_reclamation ?? '') == 'Autre' ? 'checked' : '' }}>
                <span class="radio-custom"></span>
                <span class="radio-label">Autre (à préciser)</span>
            </label>
        </div>

        <!-- Champ texte conditionnel pour "Autre" -->
        <div id="autre_reclamation_container" style="display: {{ old('type_reclamation', $formulaire->type_reclamation ?? '') == 'Autre' ? 'block' : 'none' }};">
            <textarea 
                name="autre_reclamation" 
                id="autre_reclamation" 
                rows="2" 
                placeholder="Précisez votre réclamation..." 
                class="form-control @error('autre_reclamation') is-invalid @enderror"
            >{{ old('autre_reclamation', $formulaire->autre_reclamation ?? '') }}</textarea>
            @error('autre_reclamation')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>
    </div>
    @error('type_reclamation')
        <span class="invalid-feedback">{{ $message }}</span>
    @enderror
</div>

    <div class="form-row">
        <label for="matiere_concerned">
            <span class="label-number">9.</span> MATIÈRE CONCERNÉE
          </label>
        <input type="text" name="matiere" value="{{ old('matiere', $formulaire->matiere ?? '') }}" class="form-control @error('matiere') is-invalid @enderror" id="matiere" v-model="formData.matiere_concerned" placeholder="Nom de la matière concernée">
        @error('matiere')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-row">
        <label for="probleme" class="form-label">
            <span class="label-number">10.</span> PROBLEME RENCONTRE
        </label>
        <textarea name="probleme" class="form-control @error('probleme') is-invalid @enderror" id="probleme" placeholder="Décrivez le problème">{{ old('probleme', $formulaire->probleme ?? '') }}</textarea>
        @error('probleme')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-row">
        <label for="decision_jury" class="form-label">
            <span class="label-number">11.</span> DECISION DU JURY
        </label>
        <input type="text" name="decision_jury" value="{{ old('decision_jury', $formulaire->decision_jury ?? '') }}" class="form-control @error('decision_jury') is-invalid @enderror" id="decision_jury" placeholder="Décision du jury">
        @error('decision_jury')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-row">
        <label for="semestre_concerne" class="form-label">
            <span class="label-number">12.</span> SEMESTRE CONCERNÉ
        </label>
        <input type="text" name="semestre_concerne" value="{{ old('semestre_concerne', $formulaire->semestre_concerne ?? '') }}" class="form-control @error('semestre_concerne') is-invalid @enderror" id="semestre_concerne" placeholder="Semestre concerné">
        @error('semestre_concerne')
            <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
</div>

<script>
    // Gérer l'affichage du champ "Autre" et la valeur à enregistrer
    document.addEventListener('DOMContentLoaded', function () {
    // Récupérer la case à cocher "Autre"
    const autreCheckbox = document.getElementById('type_reclamation_autre');
    const autreReclamationContainer = document.getElementById('autre_reclamation_container');
    const autreReclamationTextarea = document.getElementById('autre_reclamation');

    // Fonction pour gérer l'affichage du champ "Autre"
    function toggleAutreField() {
        if (autreCheckbox && autreCheckbox.checked) {
                    autreReclamationContainer.style.display = 'block';
                } else {
                    autreReclamationContainer.style.display = 'none';
                    autreReclamationTextarea.value = ''; // Réinitialiser le champ texte si "Autre" est désélectionné
                }
    }

    // Initialiser l'état au chargement de la page
    toggleAutreField();

    // Écouter les changements sur la case à cocher "Autre"
    if (autreCheckbox) {
        autreCheckbox.addEventListener('change', toggleAutreField);
    }

    // Pour permettre de décocher les cases si l'utilisateur clique à nouveau dessus
    const checkboxes = document.querySelectorAll('input[name="type_reclamation[]"]');
    checkboxes.forEach(checkbox => {
        // Ajouter une classe pour styliser les cases cochées différemment si nécessaire
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                this.parentElement.classList.add('checked');
            } else {
                this.parentElement.classList.remove('checked');
            }

            // Si c'est la case "Autre", vérifier si on doit afficher le champ texte
            if (this.id === 'type_reclamation_autre') {
                toggleAutreField();
            }
        });
    });
});
</script>