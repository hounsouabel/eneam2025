<div class="row">
    <form action="{{ route('cours.store') }}" method="POST">
        @csrf

        <div class="form-group col-lg-6 mb-3">
            <label for="classe_id">Classe</label>
            <select name="classe_id" class="form-control" required>
                <option value=""> Choisir une classe </option>
                @foreach ($classes as $classe)
                    <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                        {{ $classe->nom ?? 'Classe ' . $classe->id }}
                    </option>
                @endforeach
            </select>
            @error('classe_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group col-lg-6 mb-3">
            <label for="semestre">Semestre</label>
            <input type="number" name="semestre" class="form-control" required>
            @error('semestre')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group col-lg-6 mb-3">
            <label for="ue_id">Unité d'Enseignement (UE)</label>
            <select name="ue_id" class="form-control" required>
                <option value=""> Choisir une UE </option>
                @foreach ($ues as $ue)
                    <option value="{{ $ue->id }}">{{ $ue->code ?? 'UE ' . $ue->id }}</option>
                @endforeach
            </select>
            @error('ue_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group col-lg-6 mb-3">
            <label for="credit">Crédit</label>
            <input type="number" name="credit" class="form-control" required>
        </div>

        <div class="form-group col-lg-6 mb-3">
            <label for="ecue1">ECUE 1</label>
            <select name="ecue1" class="form-control">
                <option value=""> Choisir un ECUE </option>
                @foreach ($ecues as $ecue)
                    <option value="{{ $ecue->id }}">{{ $ecue->libelle ?? 'ECUE ' . $ecue->id }}</option>
                @endforeach
            </select>
            @error('ecue_id')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group col-lg-6 mb-3">
            <label for="code_ecue1">Code ECUE 1</label>
            <input type="text" name="code_ecue1" class="form-control">
            @error('code_ecue1')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group col-lg-12 mb-3">
            <label for="heure_theorique1">Heures théoriques 1</label>
            <input type="number" name="heure_theorique1" class="form-control">
            @error('heure_theorique1')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group col-lg-6 mb-3">
            <label for="ecue2">ECUE 2</label>
            <select name="ecue2" class="form-control">
                <option value="">Choisir un ECUE </option>
                @foreach ($ecues as $ecue)
                    <option value="{{ $ecue->id }}">{{ $ecue->libelle ?? 'ECUE ' . $ecue->id }}</option>
                @endforeach
            </select>
            @error('ecue2')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group col-lg-6 mb-3">
            <label for="code_ecue2">Code ECUE 2</label>
            <input type="text" name="code_ecue2" class="form-control">
            @error('code_ecue2')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group col-lg-12 mb-3">
            <label for="heure_theorique2">Heures théoriques 2</label>
            <input type="number" name="heure_theorique2" class="form-control">
            @error('heure_theorique2')
                <span class="invalid-feedback">{{ $message }}</span>
            @enderror
        </div>

</div>