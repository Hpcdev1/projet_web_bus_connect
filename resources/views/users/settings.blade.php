@extends('users.app')

@section('content')
    <!-- Page Content -->
    <main class="main-content">
        <!-- Onglet Préférences -->
                <div id="preferencesTab" class="tab-content hidden">
                    <div class="max-w-4xl mx-auto">
                        <!-- Section Paramètres généraux -->
                        <div class="bg-white rounded-xl shadow-sm border p-6 mb-6 card-hover">
                            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-cog text-blue-600 mr-3"></i>
                                Paramètres généraux
                            </h2>
                            
                            <div class="space-y-6">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Langue de l'application</p>
                                        <p class="text-sm text-gray-600">Choisissez la langue d'affichage de l'interface</p>
                                    </div>
                                    <select id="languageSelect" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="fr" selected>Français</option>
                                        <option value="en">English</option>
                                        <option value="es">Español</option>
                                        <option value="de">Deutsch</option>
                                    </select>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Mode sombre</p>
                                        <p class="text-sm text-gray-600">Activez le thème sombre pour plus de confort visuel</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" id="darkModeToggle">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Format de date</p>
                                        <p class="text-sm text-gray-600">Choisissez votre format de date préféré</p>
                                    </div>
                                    <select id="dateFormatSelect" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="dd/mm/yyyy">DD/MM/YYYY</option>
                                        <option value="mm/dd/yyyy">MM/DD/YYYY</option>
                                        <option value="yyyy-mm-dd">YYYY-MM-DD</option>
                                    </select>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Fuseau horaire</p>
                                        <p class="text-sm text-gray-600">Ajustez l'affichage des heures selon votre localisation</p>
                                    </div>
                                    <select id="timezoneSelect" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="Europe/Paris" selected>Europe/Paris (UTC+2)</option>
                                        <option value="Europe/London">Europe/London (UTC+1)</option>
                                        <option value="America/New_York">America/New_York (UTC-4)</option>
                                        <option value="Asia/Tokyo">Asia/Tokyo (UTC+9)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Section Préférences de notifications -->
                        <div class="bg-white rounded-xl shadow-sm border p-6 card-hover">
                            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                                <i class="fas fa-bell text-blue-600 mr-3"></i>
                                Préférences de notifications
                            </h2>
                            
                            <div class="space-y-6">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Notifications par email</p>
                                        <p class="text-sm text-gray-600">Recevez des mails pour vos réservations et rappels</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" id="emailNotifications" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Notifications SMS</p>
                                        <p class="text-sm text-gray-600">Recevez des SMS pour vos rappels de voyage</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" id="smsNotifications" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-medium text-gray-800">Notifications internes</p>
                                        <p class="text-sm text-gray-600">Recevez des notifications dans l'application</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" id="pushNotifications" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="pt-6 mt-6 border-t">
                                <button id="savePreferencesBtn" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center">
                                    <i class="fas fa-save mr-2"></i>
                                    Enregistrer les préférences
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
        </main>
@endsection