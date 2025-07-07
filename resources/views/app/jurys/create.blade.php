@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Gestion des jurys
@endsection

@section('content')
@component('components.breadcrumb')
    @slot('title')
        {{$titlepage ?? "Gestion des jurys"}}
    @endslot
    @slot('li_1')
        {{ $title ?? "Jurys" }}
    @endslot
    @slot('route')
        {{ route('jurys.index') }}
    @endslot
    @slot('subtitle')
        {{$titlepage ?? "Création"}}
    @endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">

        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    Créer un jury
                </div>
            </div>
            <div class="card-body">

                <!-- Formulaire de création -->
                <form id="jury-form" action="{{ route('jurys.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('app.jurys.form', ['enseignants' => $enseignants])
                </form>

            </div>

            <!-- Boutons hors du form -->
            <div class="card-footer">
                <div class="row">
                    <div class="d-flex justify-content-between">

                        <a href="{{ route('jurys.index') }}" type="button" class="btn btn-info d-flex align-items-center justify-content-center gap-2" style="height: 40px;">
                            <i class="ri-arrow-left-line label-icon fs-2"></i> Annuler
                        </a>

                        <button type="submit" form="jury-form" class="btn float-end btn-success d-flex justify-items-center align-items-center gap-2" style="height: 40px;">
                            <i class="ri-save-line label-icon align-middle fs-2"></i>
                            <span class="text-btn">Enregistrer</span>
                        </button>

                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection

{{-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création Multiple de Jurys</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #2c3e50;
        }
        .jury-block {
            border: 1px dashed #3498db;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            background-color: #f8fafc;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .member-item {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
            align-items: center;
        }
        .member-item select, .member-item input {
            flex: 1;
        }
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
        }
        button.remove {
            background-color: #e74c3c;
        }
        button.add-jury {
            background-color: #27ae60;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Création Multiple de Jurys</h1>
        
        <div id="juries-container">
            <!-- Les blocs de jury seront ajoutés ici -->
        </div>
        
        <button class="add-jury" onclick="addJuryBlock()">+ Ajouter un nouveau jury</button>
        
        <div class="actions">
            <button onclick="saveAllJuries()">Enregistrer tous les jurys</button>
            <button onclick="previewAllJuries()">Prévisualiser tous les jurys</button>
        </div>
        
        <h2>Jurys Créés</h2>
        <table id="saved-juries">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Membres</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Les jurys enregistrés apparaîtront ici -->
            </tbody>
        </table>
    </div>

    <script>
        // Template pour un bloc de jury
        const juryTemplate = `
            <div class="jury-block" data-id="{id}">
                <h3>Jury #{id}</h3>
                <button class="remove" onclick="removeJuryBlock('{id}')">Supprimer ce jury</button>
                
                <div class="form-group">
                    <label>Nom du jury</label>
                    <input type="text" class="jury-name" placeholder="Nom du jury">
                </div>
                
                <div class="form-group">
                    <label>Date de soutenance</label>
                    <input type="date" class="jury-date">
                </div>
                
                <div class="form-group">
                    <label>Type de jury</label>
                    <select class="jury-type">
                        <option value="academic">Académique</option>
                        <option value="professional">Professionnel</option>
                        <option value="mixed">Mixte</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Membres du jury</label>
                    <div class="members-container" id="members-{id}">
                        <div class="member-item">
                            <select class="member-role">
                                <option value="president">Président</option>
                                <option value="reporter">Rapporteur</option>
                                <option value="member">Membre</option>
                            </select>
                            <input type="text" class="member-name" placeholder="Nom complet">
                            <input type="text" class="member-title" placeholder="Titre/Fonction">
                            <select class="member-type">
                                <option value="academic">Académique</option>
                                <option value="professional">Professionnel</option>
                            </select>
                            <button class="remove" onclick="removeMember(this)">×</button>
                        </div>
                    </div>
                    <button onclick="addMember('{id}')">+ Ajouter un membre</button>
                </div>
            </div>
        `;
        
        let juryCounter = 1;
        let savedJuries = [];
        
        // Ajouter un nouveau bloc jury
        function addJuryBlock() {
            const container = document.getElementById('juries-container');
            const newJury = juryTemplate.replace(/{id}/g, juryCounter);
            container.insertAdjacentHTML('beforeend', newJury);
            juryCounter++;
        }
        
        // Supprimer un bloc jury
        function removeJuryBlock(id) {
            const block = document.querySelector(`.jury-block[data-id="${id}"]`);
            if (block) block.remove();
        }
        
        // Ajouter un membre à un jury spécifique
        function addMember(juryId) {
            const container = document.querySelector(`#members-${juryId}`);
            const newMember = document.createElement('div');
            newMember.className = 'member-item';
            newMember.innerHTML = `
                <select class="member-role">
                    <option value="president">Président</option>
                    <option value="reporter">Rapporteur</option>
                    <option value="member">Membre</option>
                </select>
                <input type="text" class="member-name" placeholder="Nom complet">
                <input type="text" class="member-title" placeholder="Titre/Fonction">
                <select class="member-type">
                    <option value="academic">Académique</option>
                    <option value="professional">Professionnel</option>
                </select>
                <button class="remove" onclick="removeMember(this)">×</button>
            `;
            container.appendChild(newMember);
        }
        
        // Supprimer un membre
        function removeMember(button) {
            button.closest('.member-item').remove();
        }
        
        // Enregistrer tous les jurys
        function saveAllJuries() {
            const juryBlocks = document.querySelectorAll('.jury-block');
            const newJuries = [];
            
            juryBlocks.forEach(block => {
                const id = block.getAttribute('data-id');
                const name = block.querySelector('.jury-name').value;
                const date = block.querySelector('.jury-date').value;
                const type = block.querySelector('.jury-type').value;
                
                const members = [];
                block.querySelectorAll('.member-item').forEach(item => {
                    const role = item.querySelector('.member-role').value;
                    const memberName = item.querySelector('.member-name').value;
                    const title = item.querySelector('.member-title').value;
                    const memberType = item.querySelector('.member-type').value;
                    
                    if (memberName) {
                        members.push({ role, name: memberName, title, type: memberType });
                    }
                });
                
                if (name && date && members.length > 0) {
                    // Vérifier qu'il y a au moins un président
                    const hasPresident = members.some(m => m.role === 'president');
                    if (!hasPresident) {
                        alert(`Le jury #${id} doit avoir au moins un président`);
                        return;
                    }
                    
                    newJuries.push({
                        id: `jury-${Date.now()}-${id}`,
                        name,
                        date,
                        type,
                        members
                    });
                }
            });
            
            if (newJuries.length > 0) {
                savedJuries = [...savedJuries, ...newJuries];
                updateSavedJuriesTable();
                alert(`${newJuries.length} jurys ont été enregistrés avec succès!`);
            } else {
                alert('Aucun jury valide à enregistrer');
            }
        }
        
        // Prévisualiser tous les jurys
        function previewAllJuries() {
            const juryBlocks = document.querySelectorAll('.jury-block');
            let previewContent = '<h2>Prévisualisation des Jurys</h2>';
            
            juryBlocks.forEach(block => {
                const id = block.getAttribute('data-id');
                const name = block.querySelector('.jury-name').value || 'Sans nom';
                
                previewContent += `<h3>Jury #${id}: ${name}</h3>`;
                
                const members = block.querySelectorAll('.member-item');
                if (members.length > 0) {
                    previewContent += '<ul>';
                    members.forEach(item => {
                        const role = item.querySelector('.member-role').value;
                        const memberName = item.querySelector('.member-name').value || 'Nom non spécifié';
                        previewContent += `<li>${getRoleName(role)}: ${memberName}</li>`;
                    });
                    previewContent += '</ul>';
                } else {
                    previewContent += '<p>Aucun membre ajouté</p>';
                }
            });
            
            const newWindow = window.open();
            newWindow.document.write(previewContent);
        }
        
        // Mettre à jour le tableau des jurys enregistrés
        function updateSavedJuriesTable() {
            const tableBody = document.querySelector('#saved-juries tbody');
            tableBody.innerHTML = '';
            
            savedJuries.forEach(jury => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${jury.id.split('-')[2]}</td>
                    <td>${jury.name}</td>
                    <td>${new Date(jury.date).toLocaleDateString('fr-FR')}</td>
                    <td>${getJuryTypeName(jury.type)}</td>
                    <td>${jury.members.length}</td>
                    <td>
                        <button onclick="viewJuryDetails('${jury.id}')">Voir</button>
                        <button class="remove" onclick="deleteJury('${jury.id}')">Supprimer</button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        }
        
        // Voir les détails d'un jury
        function viewJuryDetails(id) {
            const jury = savedJuries.find(j => j.id === id);
            if (!jury) return;
            
            let details = `<h3>${jury.name}</h3>`;
            details += `<p><strong>Date:</strong> ${new Date(jury.date).toLocaleDateString('fr-FR')}</p>`;
            details += `<p><strong>Type:</strong> ${getJuryTypeName(jury.type)}</p>`;
            details += '<h4>Membres:</h4><ul>';
            
            jury.members.forEach(member => {
                details += `<li><strong>${getRoleName(member.role)}:</strong> ${member.name} (${member.title}) - ${member.type === 'academic' ? 'Académique' : 'Professionnel'}</li>`;
            });
            
            details += '</ul>';
            
            const newWindow = window.open();
            newWindow.document.write(details);
        }
        
        // Supprimer un jury
        function deleteJury(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer ce jury?')) {
                savedJuries = savedJuries.filter(j => j.id !== id);
                updateSavedJuriesTable();
            }
        }
        
        // Helper functions
        function getRoleName(role) {
            const roles = {
                president: 'Président',
                reporter: 'Rapporteur',
                member: 'Membre'
            };
            return roles[role] || role;
        }
        
        function getJuryTypeName(type) {
            const types = {
                academic: 'Académique',
                professional: 'Professionnel',
                mixed: 'Mixte'
            };
            return types[type] || type;
        }
        
        // Ajouter un premier jury au chargement
        window.onload = addJuryBlock;
    </script>
</body>
</html> --}}