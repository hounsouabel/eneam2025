<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENEAM - Navbar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'bleu': '#1e40af',
                        'green_cbrs': '#059669'
                    }
                }
            }
        }
    </script>
    <style>
        .glass-effect {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border-bottom: 1px solid rgba(30, 64, 175, 0.1);
        }
        
        .dropdown-content {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .dropdown:hover .dropdown-content {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #1e40af, #3b82f6);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .mobile-menu {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        
        .mobile-menu.active {
            transform: translateX(0);
        }
        
        .overlay {
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(30, 64, 175, 0.3);
        }
        
        .search-modal {
            backdrop-filter: blur(10px);
            background: rgba(0, 0, 0, 0.8);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .search-modal.active {
            opacity: 1;
            visibility: visible;
        }
        
        .search-content {
            transform: scale(0.9);
            transition: all 0.3s ease;
        }
        
        .search-modal.active .search-content {
            transform: scale(1);
        }
        
        .animate-bounce-custom {
            animation: bounce-custom 2s infinite;
        }
        
        @keyframes bounce-custom {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .hero-section {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="white" opacity="0.1"><polygon points="0,0 0,100 1000,100"/></svg>');
            background-size: 100% 100%;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="fixed w-full top-0 z-50 glass-effect">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo et titre -->
                <div class="flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 flex items-center justify-center">
                            <img src="{{ asset('images/partenaires/logo_eneam.png') }}" 
                                alt="ENEAM" 
                                class="w-full h-full object-contain"
                            >
                        </div>
                    </div>
                    <div class="hidden lg:block">
                        <div class="text-sm font-semibold text-gray-800">
                            <div>École Nationale d'Économie </div>
                            <div>Appliquée et de Management</div>
                        </div>
                    </div>
                </div>

                <!-- Menu principal desktop -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('welcome') }}" class="nav-link px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 rounded-lg hover:bg-blue-50">
                        ACCUEIL
                    </a>
                    
                    <!-- Dropdown L'ENEAM -->
                    <div class="dropdown relative">
                        <button class="nav-link px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 rounded-lg hover:bg-blue-50 flex items-center space-x-1">
                            <span>L'ENEAM</span>
                            <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="dropdown-content absolute top-full left-0 mt-2 w-64 bg-white rounded-xl shadow-lg border border-gray-100 py-2">
                            <a href="{{ route('historique') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">Historique & Anciens directeurs</div>
                            </a>
                            <a href=" {{ route('mission') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">Mission & Vocation</div>
                            </a>
                            <a href=" {{ route('fonctionnement') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">Fonctionnement</div>
                            </a>
                            <a href=" {{ route('service') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">Les Services</div>
                            </a>
                            <a href=" {{ route('administration') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">L'Administration</div>
                            </a>
                            <a href=" {{ route('enseignant') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">Annuaire des enseignants</div>
                            </a>
                            <a href=" {{ route('bibliothèque') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">Bibliothèque</div>
                            </a>
                            <a href=" {{ route('partenaire') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">Partenaires</div>
                            </a>
                            <a href=" {{ route('contact') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">Contact</div>
                            </a>
                        </div>
                    </div>

                    <!-- Dropdown FORMATION -->
                    <div class="dropdown relative">
                        <button class="nav-link px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 rounded-lg hover:bg-blue-50 flex items-center space-x-1">
                            <span>FORMATION</span>
                            <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="dropdown-content absolute top-full left-0 mt-2 w-64 bg-white rounded-xl shadow-lg border border-gray-100 py-2">
                            <a href=" {{ route('lmd') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">Système LMD</div>
                            </a>
                            <a href=" {{ route('departement') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">Les DÉPARTEMENTS de formation</div>
                            </a>
                        </div>
                    </div>

                    <!-- Dropdown RECHERCHES -->
                    <div class="dropdown relative">
                        <button class="nav-link px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 rounded-lg hover:bg-blue-50 flex items-center space-x-1">
                            <span>RECHERCHES</span>
                            <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="dropdown-content absolute top-full left-0 mt-2 w-64 bg-white rounded-xl shadow-lg border border-gray-100 py-2">
                            <a href=" {{ route('cream') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">CREAM</div>
                            </a>
                            <a href=" {{ route('publication') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">PUBLICATIONS</div>
                            </a>
                            <a href=" {{ route('doctorant') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">DOCTORANTS</div>
                            </a>
                        </div>
                    </div>

                    <!-- Dropdown ÉTUDIANTS -->
                    <div class="dropdown relative">
                        <button class="nav-link px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 rounded-lg hover:bg-blue-50 flex items-center space-x-1">
                            <span>ÉTUDIANTS</span>
                            <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="dropdown-content absolute top-full left-0 mt-2 w-64 bg-white rounded-xl shadow-lg border border-gray-100 py-2">
                            <a href=" {{ route('bue') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">BUE</div>
                            </a>
                            <a href=" {{ route('bcs') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">BCS</div>
                            </a>
                            <a href=" {{ route('club') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">CLUBS & ASSOCIATIONS</div>
                            </a>
                            <a href=" {{ route('cous-uac') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">COUS-UAC</div>
                            </a>
                            <a href=" {{ route('infirmerie') }} " class="block px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                <div class="font-medium">INFIRMERIE</div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex items-center space-x-3">
                    <!-- Bouton de recherche -->
                   <button id="searchBtn" class="p-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                </button>

                    <!-- Bouton menu mobile -->
                    <button id="mobileMenuBtn" class="md:hidden p-2 text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Menu mobile -->
    <div id="mobileMenu" class="mobile-menu fixed inset-y-0 left-0 z-50 w-80 bg-white shadow-xl md:hidden">
        <div class="flex items-center justify-between p-6 border-b">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-800 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-lg">E</span>
                </div>
                <div class="text-lg font-semibold text-gray-800">ENEAM</div>
            </div>
            <button id="closeMobileMenu" class="p-2 text-gray-600 hover:text-blue-600 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <div class="p-6 overflow-y-auto h-full">
            <div class="space-y-2">
                <a href="#" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                    Accueil
                </a>
                
                <!-- Mobile dropdowns -->
                <div class="space-y-2">
                    <button class="mobile-dropdown-btn w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                        <span>L'ENEAM</span>
                        <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="mobile-dropdown-content hidden pl-4 space-y-1">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">Historique & Anciens directeurs</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">Mission & Vocation</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">Fonctionnement</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">Les Services</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">L'Administration</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">Annuaire des enseignants</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">Bibliothèque</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">Partenaires</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">Contact</a>
                    </div>
                </div>

                <div class="space-y-2">
                    <button class="mobile-dropdown-btn w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                        <span>FORMATION</span>
                        <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="mobile-dropdown-content hidden pl-4 space-y-1">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">Système LMD</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">Les DÉPARTEMENTS de formation</a>
                    </div>
                </div>

                <div class="space-y-2">
                    <button class="mobile-dropdown-btn w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                        <span>RECHERCHES</span>
                        <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="mobile-dropdown-content hidden pl-4 space-y-1">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">CREAM</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">PUBLICATIONS</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">DOCTORANTS</a>
                    </div>
                </div>

                <div class="space-y-2">
                    <button class="mobile-dropdown-btn w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                        <span>ÉTUDIANTS</span>
                        <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="mobile-dropdown-content hidden pl-4 space-y-1">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">BUE</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">BCS</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">CLUBS & ASSOCIATIONS</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">COUS-UAC</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:text-blue-600 rounded-lg">INFIRMERIE</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overlay pour menu mobile -->
    <div id="overlay" class="overlay fixed inset-0 bg-black bg-opacity-50 z-40"></div>

    <!-- Modal de recherche -->
    <div id="searchModal" class="search-modal fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="search-content bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden">
            <div class="flex items-center justify-between p-6 border-b">
                <h2 class="text-2xl font-bold text-gray-800">Liens Rapides</h2>
                <button id="closeSearchModal" class="p-2 text-gray-600 hover:text-blue-600 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="p-6 overflow-y-auto max-h-[70vh]">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center space-x-2">
                            <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                            <span>Dépôts</span>
                        </h3>
                        <div class="space-y-3">
                            <a href="{{ route('admission') }}" class="block p-3 bg-gray-50 hover:bg-blue-50 rounded-lg transition-colors group">
                                <div class="font-medium text-gray-800 group-hover:text-blue-600">Admission Licence & Master</div>
                            </a>
                            <a href="{{ route('depot-memoire') }}" class="block p-3 bg-gray-50 hover:bg-blue-50 rounded-lg transition-colors group">
                                <div class="font-medium text-gray-800 group-hover:text-blue-600">Mémoires Licence & Master</div>
                            </a>
                            <a href="{{ route('acte-academique') }}" class="block p-3 bg-gray-50 hover:bg-blue-50 rounded-lg transition-colors group">
                                <div class="font-medium text-gray-800 group-hover:text-blue-600">Retrait Bulletin & Attestation</div>
                            </a>
                            <a href="{{ route('depot-plainte') }}" class="block p-3 bg-gray-50 hover:bg-blue-50 rounded-lg transition-colors group">
                                <div class="font-medium text-gray-800 group-hover:text-blue-600">Plaintes & suggestions</div>
                            </a>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center space-x-2">
                            <div class="w-2 h-2 bg-green-600 rounded-full"></div>
                            <span>Consultations</span>
                        </h3>
                        <div class="space-y-3">
                            <a href="{{ route('consultation') }}" class="block p-3 bg-gray-50 hover:bg-green-50 rounded-lg transition-colors group">
                                <div class="font-medium text-gray-800 group-hover:text-green-600">Procès Verbal (PV)</div>
                            </a>
                            <a href="{{ route('consultation') }}" class="block p-3 bg-gray-50 hover:bg-green-50 rounded-lg transition-colors group">
                                <div class="font-medium text-gray-800 group-hover:text-green-600">Reprises</div>
                            </a>
                            <a href="{{ route('reclamation') }}" class="block p-3 bg-gray-50 hover:bg-green-50 rounded-lg transition-colors group">
                                <div class="font-medium text-gray-800 group-hover:text-green-600">Réclamations</div>
                            </a>
                            <a href="{{ route('deliberation.resultats') }}" class="block p-3 bg-gray-50 hover:bg-green-50 rounded-lg transition-colors group">
                                <div class="font-medium text-gray-800 group-hover:text-green-600">Délibérations</div>
                            </a>
                            <a href="{{ route('deliberation.resultats') }}" class="block p-3 bg-gray-50 hover:bg-green-50 rounded-lg transition-colors group">
                                <div class="font-medium text-gray-800 group-hover:text-green-600">Formulaires d'évaluation</div>
                            </a>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center space-x-2">
                            <div class="w-2 h-2 bg-purple-600 rounded-full"></div>
                            <span>Communiqués</span>
                        </h3>
                        <div class="space-y-3">
                            <a href="{{ route('communiques') }}" class="block p-3 bg-gray-50 hover:bg-purple-50 rounded-lg transition-colors group">
                                <div class="font-medium text-gray-800 group-hover:text-purple-600">DESCOGEF 2020</div>
                            </a>
                            <a href="{{ route('communiques') }}" class="block p-3 bg-gray-50 hover:bg-purple-50 rounded-lg transition-colors group">
                                <div class="font-medium text-gray-800 group-hover:text-purple-600">DESCOGEF 2021</div>
                            </a>
                            <a href="{{ route('communiques') }}" class="block p-3 bg-gray-50 hover:bg-purple-50 rounded-lg transition-colors group">
                                <div class="font-medium text-gray-800 group-hover:text-purple-600">RESA 2020-2021</div>
                            </a>
                            <div class="mt-4">
                                <a href="{{ route('alumni') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-sm font-medium">
                                    Voir plus
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-800 flex items-center space-x-2">
                            <div class="w-2 h-2 bg-orange-600 rounded-full"></div>
                            <span>Alumni Etudiant</span>
                        </h3>
                        <div class="bg-gray-50 p-6 rounded-xl">
                            <p class="text-sm text-gray-600 leading-relaxed mb-4">
                                Rejoignez notre réseau d'anciens étudiants de l'ENEAM. Restez connecté avec vos camarades de promotion et bénéficiez d'opportunités professionnelles exclusives.
                            </p>
                            <a href="#" class="inline-flex items-center px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors text-sm font-medium">
                                S'inscrire maintenant
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const overlay = document.getElementById('overlay');
    const closeMobileMenu = document.getElementById('closeMobileMenu');

    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('active');
        overlay.classList.toggle('active');
    });

    closeMobileMenu.addEventListener('click', () => {
        mobileMenu.classList.remove('active');
        overlay.classList.remove('active');
    });

    // Search modal toggle
    const searchBtn = document.getElementById('searchBtn');
    const searchModal = document.getElementById('searchModal');
    const closeSearchModal = document.getElementById('closeSearchModal');

    searchBtn.addEventListener('click', () => {
        searchModal.classList.add('active');
    });

    closeSearchModal.addEventListener('click', () => {
        searchModal.classList.remove('active');
    });

    // Close modals on overlay click
    overlay.addEventListener('click', () => {
        mobileMenu.classList.remove('active');
        overlay.classList.remove('active');
    });
</script>