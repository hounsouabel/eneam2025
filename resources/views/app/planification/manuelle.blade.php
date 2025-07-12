@php
    (Auth::user()->hasRole("ROLE_ADMINISTRATEUR") || Auth::user()->hasRole("ROLE_MANAGER"))
        ? $layout = 'layouts.master'
        : $layout = 'layouts.master-other'
@endphp
@extends($layout)

@section('title')
    Planification des soutenances
@endsection

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <style>
        #external-events {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .external-event {
            cursor: move;
            margin-bottom: 10px;
            padding: 8px 12px;
            background: #0d6efd;
            color: white;
            border-radius: 4px;
        }
        
        #calendar-container {
            position: relative;
            z-index: 1;
        }
        
        #calendar {
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        
        .fc-event {
            cursor: move;
        }
        
        .split-container {
            display: flex;
            gap: 20px;
        }
        
        .binomes-list {
            flex: 0 0 300px;
        }
        
        .calendar-view {
            flex: 1;
        }
        
        @media (max-width: 992px) {
            .split-container {
                flex-direction: column;
            }
            
            .binomes-list {
                flex: 1;
            }
        }
    </style>
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('title')
            {{ $titlepage ?? "Soutenances" }}
        @endslot
        @slot('li_1')
            {{ $title ?? "Planification" }}
        @endslot
        @slot('route')
            {{ route('planning-soutenance') }}
        @endslot
        @slot('subtitle')
            {{ $titlepage ?? "Liste" }}
        @endslot
    @endcomponent

    <div class="col">
        <div class="card">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <div class="card-title mb-0">
                    Planning manuelle des soutenances
                </div>
                <div class="">
                    <button id="save-planning" class="btn btn-primary">
                        Enregistrer le planning
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="split-container">
                    <!-- Liste des binômes non planifiés -->
                    <div class="binomes-list">
                        <h5>Binômes disponibles</h5>
                        <div id="external-events">
                            @foreach($unplannedBinomes as $binome)
                                <div class="external-event" data-id="{{ $binome->id }}">
                                    {{ $binome->etudiant1->nom }} & {{ $binome->etudiant2 ? $binome->etudiant2->nom : ' '}}
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Calendrier -->
                    <div class="calendar-view">
                        <div id="calendar-container">
                            <div id="calendar"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/fr.js'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialisation des événements externes (binômes)
            let containerEl = document.getElementById('external-events');
            new FullCalendar.Draggable(containerEl, {
                itemSelector: '.external-event',
                eventData: function(eventEl) {
                    return {
                        title: eventEl.innerText,
                        duration: '01:00', // Durée par défaut d'une soutenance
                        extendedProps: {
                            binome_id: eventEl.getAttribute('data-id')
                        }
                    };
                }
            });

            // Initialisation du calendrier
            let calendarEl = document.getElementById('calendar');
            let calendar = new FullCalendar.Calendar(calendarEl, {
                locale: 'fr',
                initialView: 'timeGridWeek',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                editable: true,
                droppable: true,
                slotMinTime: '08:00:00',
                slotMaxTime: '18:00:00',
                slotDuration: '00:30:00',
                allDaySlot: false,
                events: {!! json_encode($plannedSoutenances) !!},
                drop: function(info) {
                    // Lorsqu'un binôme est déposé sur le calendrier
                    if (!confirm('Confirmez-vous la planification de cette soutenance ?')) {
                        info.revert();
                        return;
                    }
                    
                    // Création de l'événement dans le calendrier
                    let event = {
                        title: info.draggedEl.innerText,
                        start: info.date,
                        allDay: false,
                        extendedProps: info.draggedEl.dataset
                    };
                    
                    calendar.addEvent(event);
                },
                eventDrop: function(info) {
                    // Lorsqu'une soutenance est déplacée
                    if (!confirm('Confirmez-vous le déplacement de cette soutenance ?')) {
                        info.revert();
                    }
                },
                eventClick: function(info) {
                    // Lorsqu'on clique sur une soutenance
                    if (confirm('Voulez-vous supprimer cette soutenance ?')) {
                        info.event.remove();
                    }
                }
            });

            calendar.render();

            // Sauvegarde du planning
            document.getElementById('save-planning').addEventListener('click', function() {
                let events = calendar.getEvents();
                let plannedSoutenances = [];
                
                events.forEach(function(event) {
                    plannedSoutenances.push({
                        binome_id: event.extendedProps.binome_id,
                        date: event.start.toISOString().split('T')[0],
                        debut_creneau: event.start.toTimeString().split(' ')[0],
                        fin_creneau: event.end.toTimeString().split(' ')[0],
                        statut: 'Planifiée'
                    });
                });
                
                // Envoi des données au serveur
                fetch('{{ route("soutenances.store-planning") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ soutenances: plannedSoutenances })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Planning enregistré avec succès !');
                        window.location.reload();
                    } else {
                        alert('Erreur lors de l\'enregistrement : ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Une erreur est survenue');
                });
            });
        });
    </script>
@endsection