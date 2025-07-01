<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planification des soutenances - ENEAM</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts (Roboto) -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            background-color: #e3e7eb;
            padding: 15px;
            min-height: 100vh;
        }
        .alert-content {
            margin-top: 10px;
        }
        .fc-primary {
            background-color: #003087 !important;
            border-color: #003087 !important;
        }
        .navbar-brand img {
            height: 40px;
        }
        .card-header {
            background-color: #003087;
            color: white;
        }
        .btn-primary {
            background-color: #003087;
            border-color: #003087;
        }
        .btn-primary:hover {
            background-color: #00205b;
            border-color: #00205b;
        }
        .custom-time {
            display: none;
        }
        .time-toggle {
            cursor: pointer;
            color: #003087;
            text-decoration: underline;
        }
        .time-slot {
            border: 1px solid #dee2e6;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        .time-slot .row {
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- En-tête -->
        <nav class="navbar navbar-light bg-light mb-4">
            <div class="container-fluid">
                <span class="navbar-brand">
                    <img src="https://via.placeholder.com/40?text=ENEAM" alt="Logo ENEAM">
                    ENEAM - Gestion des soutenances
                </span>
                <div>
                    <span>Chef de département: Dr. Amadou Sow</span>
                    <a href="#" class="btn btn-outline-secondary ms-2">Déconnexion</a>
                </div>
            </div>
        </nav>

        <div class="row">
            <!-- Menu latéral -->
            <div class="col-md-2 sidebar">
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link active" href="#">Planification</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Gestion des jurys</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Gestion des documents</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Gestion des utilisateurs</a></li>
                </ul>
            </div>

            <!-- Contenu principal -->
            <div class="col-md-10">
                <!-- Section 1: Génération -->
                <div class="card mb-4">
                    <div class="card-header">Générer le planning</div>
                    <div class="card-body">
                        <form id="generate-form">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="start_date" class="form-label">Du</label>
                                    <input type="date" id="start_date" class="form-control" value="2025-06-01" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="end_date" class="form-label">Au</label>
                                    <input type="date" id="end_date" class="form-control" value="2025-06-30" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="time_slots" class="form-label">Créneaux</label>
                                    <select id="time_slots" class="form-control" onchange="toggleCustomTime()">
                                        <option value="default" selected>8h-12h, 14h-18h</option>
                                        <option value="custom">Personnalisé</option>
                                    </select>
                                    <div id="custom-time" class="custom-time mt-2">
                                        <div id="time-slots-container">
                                            <div class="time-slot">
                                                <div class="row">
                                                    <div class="col-5">
                                                        <label class="form-label">Début</label>
                                                        <input type="time" class="form-control slot-start" value="10:00" required>
                                                    </div>
                                                    <div class="col-5">
                                                        <label class="form-label">Fin</label>
                                                        <input type="time" class="form-control slot-end" value="11:00" required>
                                                    </div>
                                                    <div class="col-2">
                                                        <button type="button" class="btn btn-danger btn-sm mt-4" onclick="removeTimeSlot(this)">Supprimer</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="time-slot">
                                                <div class="row">
                                                    <div class="col-5">
                                                        <label class="form-label">Début</label>
                                                        <input type="time" class="form-control slot-start" value="15:00" required>
                                                    </div>
                                                    <div class="col-5">
                                                        <label class="form-label">Fin</label>
                                                        <input type="time" class="form-control slot-end" value="16:00" required>
                                                    </div>
                                                    <div class="col-2">
                                                        <button type="button" class="btn btn-danger btn-sm mt-4" onclick="removeTimeSlot(this)">Supprimer</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary mt-2" onclick="addTimeSlot()">Ajouter une plage horaire</button>
                                    </div>
                                    <small class="time-toggle mt-1 d-block" onclick="document.getElementById('time_slots').value='custom';toggleCustomTime()">Saisir des créneaux personnalisés</small>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Générer</button>
                        </form>
                        <div id="generate-message" class="alert alert-success alert-content" style="display: none;">
                            Planning généré avec succès
                        </div>
                    </div>
                </div>

                <!-- Section 2: Visualisation -->
                <div class="card mb-4">
                    <div class="card-header">
                        Planning des soutenances
                        <button id="toggle-view" class="btn btn-sm btn-secondary float-end">
                            Vue tableau
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="calendar-view">
                            <div id="calendar"></div>
                        </div>
                        <div id="table-view" style="display: none;">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Étudiant</th>
                                        <th>Date</th>
                                        <th>Heure</th>
                                        <th>Salle</th>
                                        <th>Jurys</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Jean Dupont</td>
                                        <td>2025-06-01</td>
                                        <td>08:00</td>
                                        <td>Salle A1</td>
                                        <td>Prof. X, Prof. Y</td>
                                        <td>En attente</td>
                                        <td><button class="btn btn-sm btn-warning" onclick="openEditModal()">Modifier</button></td>
                                    </tr>
                                    <tr>
                                        <td>Marie Curie</td>
                                        <td>2025-06-01</td>
                                        <td>14:00</td>
                                        <td>Salle A2</td>
                                        <td>Prof. Z, Prof. W</td>
                                        <td>Confirmé</td>
                                        <td><button class="btn btn-sm btn-warning" onclick="openEditModal()">Modifier</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button class="btn btn-secondary" onclick="alert('Exporter en CSV')">Exporter</button>
                    </div>
                </div>

                <!-- Section 3: Ajustements -->
                <div class="card">
                    <div class="card-header">Ajustements</div>
                    <div class="card-body">
                        <button class="btn btn-success mb-3" onclick="alert('Planning validé')">Valider le planning</button>
                        <div id="non-planned">
                            <h5>Étudiants non planifiés</h5>
                            <ul>
                                <li>Paul Martin <button class="btn btn-sm btn-primary" onclick="openEditModal()">Assigner</button></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modale pour édition/assignation -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Modifier la soutenance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="edit_student" class="form-label">Étudiant</label>
                            <input type="text" id="edit_student" class="form-control" value="Jean Dupont" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="edit_date" class="form-label">Date</label>
                            <input type="date" id="edit_date" class="form-control" value="2025-06-01" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_time" class="form-label">Heure</label>
                            <input type="time" id="edit_time" class="form-control" value="08:00" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_room" class="form-label">Salle</label>
                            <select id="edit_room" class="form-control">
                                <option value="1" selected>Salle A1</option>
                                <option value="2">Salle A2</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_juries" class="form-label">Jurys</label>
                            <select id="edit_juries" class="form-control" multiple required>
                                <option value="1" selected>Prof. X</option>
                                <option value="2" selected>Prof. Y</option>
                                <option value="3">Prof. Z</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialiser FullCalendar
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                slotMinTime: '08:00:00',
                slotMaxTime: '18:00:00',
                slotDuration: '01:00:00',
                hiddenDays: [0, 6], // Masquer samedi et dimanche
                events: [
                    {
                        title: 'Jean Dupont (Salle A1)',
                        start: '2025-06-01T08:00:00',
                        backgroundColor: '#003087',
                        extendedProps: {
                            student: 'Jean Dupont',
                            room: 'Salle A1',
                            juries: ['Prof. X', 'Prof. Y'],
                            status: 'pending'
                        }
                    },
                    {
                        title: 'Marie Curie (Salle A2)',
                        start: '2025-06-01T14:00:00',
                        backgroundColor: 'green',
                        extendedProps: {
                            student: 'Marie Curie',
                            room: 'Salle A2',
                            juries: ['Prof. Z', 'Prof. W'],
                            status: 'confirmed'
                        }
                    }
                ],
                eventClick: function (info) {
                    openEditModal(info.event.extendedProps);
                }
            });
            calendar.render();

            // Basculer vue
            document.getElementById('toggle-view').addEventListener('click', function () {
                const isCalendarView = document.getElementById('calendar-view').style.display !== 'none';
                document.getElementById('calendar-view').style.display = isCalendarView ? 'none' : 'block';
                document.getElementById('table-view').style.display = isCalendarView ? 'block' : 'none';
                this.textContent = isCalendarView ? 'Vue calendrier' : 'Vue tableau';
            });

            // Afficher/masquer créneaux personnalisés
            window.toggleCustomTime = function () {
                const select = document.getElementById('time_slots').value;
                document.getElementById('custom-time').style.display = select === 'custom' ? 'block' : 'none';
            };

            // Ajouter une plage horaire
            window.addTimeSlot = function () {
                const container = document.getElementById('time-slots-container');
                const slot = document.createElement('div');
                slot.className = 'time-slot';
                slot.innerHTML = `
                    <div class="row">
                        <div class="col-5">
                            <label class="form-label">Début</label>
                            <input type="time" class="form-control slot-start" required>
                        </div>
                        <div class="col-5">
                            <label class="form-label">Fin</label>
                            <input type="time" class="form-control slot-end" required>
                        </div>
                        <div class="col-2">
                            <button type="button" class="btn btn-danger btn-sm mt-4" onclick="removeTimeSlot(this)">Supprimer</button>
                        </div>
                    </div>`;
                container.appendChild(slot);
            };

            // Supprimer une plage horaire
            window.removeTimeSlot = function (button) {
                const slots = document.querySelectorAll('.time-slot');
                if (slots.length <= 2) {
                    alert('Vous devez conserver au moins deux créneaux personnalisés');
                    return;
                }
                button.closest('.time-slot').remove();
            };

            // Ouvrir la modale
            window.openEditModal = function (props = {}) {
                document.getElementById('edit_student').value = props.student || '';
                document.getElementById('edit_date').value = props.date || '2025-06-01';
                document.getElementById('edit_time').value = props.time || '08:00';
                const modal = new bootstrap.Modal(document.getElementById('editModal'));
                modal.show();
            };

            // Simuler la soumission du formulaire
            document.getElementById('generate-form').addEventListener('submit', function (e) {
                e.preventDefault();
                if (document.getElementById('time_slots').value === 'custom') {
                    const slots = document.querySelectorAll('.time-slot');
                    if (slots.length < 2) {
                        document.getElementById('generate-message').className = 'alert alert-danger alert-content';
                        document.getElementById('generate-message').textContent = 'Veuillez définir au moins deux créneaux personnalisés';
                        document.getElementById('generate-message').style.display = 'block';
                        return;
                    }
                    let valid = true;
                    let times = [];
                    slots.forEach(slot => {
                        const start = slot.querySelector('.slot-start').value;
                        const end = slot.querySelector('.slot-end').value;
                        if (!start || !end || start >= end) {
                            valid = false;
                        }
                        times.push({ start, end });
                    });
                    // Vérifier les chevauchements
                    for (let i = 0; i < times.length; i++) {
                        for (let j = i + 1; j < times.length; j++) {
                            if (times[i].start < times[j].end && times[j].start < times[i].end) {
                                valid = false;
                            }
                        }
                    }
                    if (!valid) {
                        document.getElementById('generate-message').className = 'alert alert-danger alert-content';
                        document.getElementById('generate-message').textContent = 'Les créneaux doivent être valides et sans chevauchement';
                        document.getElementById('generate-message').style.display = 'block';
                        return;
                    }
                }
                document.getElementById('generate-message').className = 'alert alert-success alert-content';
                document.getElementById('generate-message').textContent = 'Planning généré avec succès';
                document.getElementById('generate-message').style.display = 'block';
            });
        });
    </script>
</body>
</html>