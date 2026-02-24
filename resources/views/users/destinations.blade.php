@extends('users.app')

@section('content')
        <!-- Main Content -->
        <main class="main-content">
            
            <!-- Destinations Content -->
            <div class="p-6">
                <!-- Page Header -->
                <div class="mb-8 fade-in">
                    <div class="flex flex-col md:flex-row md:items-center justify-between mb-6">
                        <div>
                            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">
                                Destinations
                            </h1>
                            <p class="text-gray-600">
                                Choisissez votre prochaine destination et réservez en quelques clics.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Destinations Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Destinations -->
                    @if($destinations->isEmpty())
                        <p class="text-gray-600">Aucune destination disponible pour le moment. Veuillez revenir plus tard.</p>
                    @else
                        @foreach($destinations as $destination)
                            <div class="dashboard-card destination-card fade-in">
                                <div class="relative overflow-hidden">
                                    <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=800&q=80" 
                                        alt="Abidjan à Yamoussoukro">
                                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-4 text-white">
                                        <h3 class="text-xl font-bold">{{ $destination->ville_depart }} → {{ $destination->ville_arrivee }}</h3>
                                        <p class="text-sm opacity-90">Trajet direct</p>
                                    </div>
                                </div>
                                
                                <div class="p-6">
                                    <!-- Horaires -->
                                    <div class="flex justify-between items-center mb-4">
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-gray-900">{{ $destination->heures_depart }}</div>
                                            <div class="text-sm text-gray-600">Départ</div>
                                        </div>
                                        <div class="flex-1 px-4 text-center">
                                            <div class="text-gray-400 mb-1">
                                                <i class="fas fa-arrow-right"></i>
                                            </div>
                                            <div class="text-sm text-gray-600">{{ $destination->duree }}h</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-gray-900">{{ $destination->heures_arrivee }}</div>
                                            <div class="text-sm text-gray-600">Arrivée</div>
                                        </div>
                                    </div>
                                    
                                    <!-- Services -->
                                    <div class="flex items-center space-x-4 mb-6">
                                        <div class="flex items-center text-gray-600">
                                            <i class="fas fa-wifi mr-2"></i>
                                            <span class="text-sm">Wi-Fi</span>
                                        </div>
                                        <div class="flex items-center text-gray-600">
                                            <i class="fas fa-snowflake mr-2"></i>
                                            <span class="text-sm">Climatisé</span>
                                        </div>
                                        <div class="flex items-center text-gray-600">
                                            <i class="fas fa-suitcase mr-2"></i>
                                            <span class="text-sm">Bagages</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Prix et action -->
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="flex items-baseline">
                                                <span class="text-2xl font-bold text-gray-900">{{ $destination->prix }}</span>
                                                <span class="text-gray-600 ml-1">FCFA</span>
                                            </div>
                                        </div>
                                        <button class="book-btn px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl transition transform hover:-translate-y-1" 
                                                data-destination="Abidjan → Yamoussoukro" data-price="8500">
                                            Réserver
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
                
                <!-- Load More -->
                <div class="text-center mb-8">
                    <button id="load-more" class="px-8 py-3 border-2 border-blue-600 text-blue-600 hover:bg-blue-50 font-medium rounded-xl transition">
                        <i class="fas fa-plus mr-2"></i>Charger plus de destinations
                    </button>
                </div>

            </div>
        </main>
    </div>

 

    <!-- Scripts JavaScript -->
    <script>
        // Menu Toggle for Mobile
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('active');
        });
        
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            this.classList.remove('active');
        });
        
        // Close sidebar when clicking a nav link on mobile
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                if (window.innerWidth < 1024) {
                    sidebar.classList.remove('open');
                    sidebarOverlay.classList.remove('active');
                    
                    // Set active state
                    document.querySelectorAll('.nav-item').forEach(i => {
                        i.classList.remove('active');
                    });
                    this.classList.add('active');
                }
            });
        });
        
        // Filter Chips
        document.querySelectorAll('.filter-chip').forEach(chip => {
            chip.addEventListener('click', function() {
                // Remove active from all chips
                document.querySelectorAll('.filter-chip').forEach(c => {
                    c.classList.remove('active');
                });
                
                // Add active to clicked chip
                this.classList.add('active');
                
                // Show loading animation
                this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Filtrage...';
                
                // Simulate filtering delay
                setTimeout(() => {
                    this.innerHTML = this.innerHTML.replace('fa-spinner fa-spin', this.getAttribute('data-icon') || 'fa-filter');
                    
                    // In a real app, this would filter the destinations
                    // For demo, just show a message
                    if (!this.classList.contains('active') || this.textContent.includes('Tous')) {
                        // Do nothing for "all"
                    } else {
                        showToast(`Filtre appliqué: ${this.textContent}`);
                    }
                }, 800);
            });
        });
        
        // Search functionality
        const searchInput = document.getElementById('search-destination');
        let searchTimeout;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            
            const searchTerm = this.value.toLowerCase().trim();
            
            if (searchTerm.length > 2) {
                // Show loading state
                const icon = this.previousElementSibling.querySelector('i');
                if (icon) {
                    icon.className = 'fas fa-spinner fa-spin text-gray-400 mr-3';
                }
                
                searchTimeout = setTimeout(() => {
                    // Simulate search
                    const destinationCards = document.querySelectorAll('.destination-card');
                    let foundCount = 0;
                    
                    destinationCards.forEach(card => {
                        const title = card.querySelector('h3').textContent.toLowerCase();
                        const description = card.querySelector('p.text-sm').textContent.toLowerCase();
                        
                        if (title.includes(searchTerm) || description.includes(searchTerm)) {
                            card.style.display = 'block';
                            card.classList.add('fade-in');
                            foundCount++;
                        } else {
                            card.style.display = 'none';
                        }
                    });
                    
                    // Reset icon
                    if (icon) {
                        icon.className = 'fas fa-search text-gray-400 mr-3';
                    }
                    
                    // Show message if no results
                    if (foundCount === 0) {
                        showToast(`Aucun résultat pour "${searchTerm}"`);
                    }
                }, 500);
            } else if (searchTerm.length === 0) {
                // Show all if search is cleared
                document.querySelectorAll('.destination-card').forEach(card => {
                    card.style.display = 'block';
                });
            }
        });
        
        // Book buttons
        document.querySelectorAll('.book-btn').forEach(button => {
            button.addEventListener('click', function() {
                const destination = this.getAttribute('data-destination');
                const price = this.getAttribute('data-price');
                
                openBookingModal(destination, price);
            });
        });
        
        // Load More button
        document.getElementById('load-more').addEventListener('click', function() {
            const button = this;
            const originalText = button.innerHTML;
            
            // Show loading state
            button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Chargement...';
            button.disabled = true;
            
            // Simulate API call delay
            setTimeout(() => {
                // In a real app, this would load more destinations
                showToast('Plus de destinations chargées (simulation)');
                
                // Reset button
                button.innerHTML = originalText;
                button.disabled = false;
            }, 1000);
        });
        
        // Booking Modal Functions
        const bookingModal = document.getElementById('booking-modal');
        const closeModalBtn = document.getElementById('close-modal');
        
        function openBookingModal(destination, price) {
            const modalContent = document.getElementById('modal-content');
            
            // Create modal content
            modalContent.innerHTML = `
                <div class="space-y-6">
                    <!-- Destination Info -->
                    <div class="bg-blue-50 rounded-xl p-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                                <i class="fas fa-map-marker-alt text-blue-600"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">${destination}</h4>
                                <p class="text-sm text-gray-600">Trajet direct • Bus VIP</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Price -->
                    <div class="text-center py-4">
                        <p class="text-gray-600 mb-2">Prix par personne</p>
                        <p class="text-4xl font-bold text-gray-900">${parseInt(price).toLocaleString()} <span class="text-lg">FCFA</span></p>
                        <p class="text-sm text-gray-600 mt-2">Taxes et frais inclus</p>
                    </div>
                    
                    <!-- Booking Steps -->
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                                <span class="font-bold text-blue-600">1</span>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">Sélection des sièges</p>
                                <p class="text-sm text-gray-600">Choisissez vos places préférées</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center mr-3">
                                <span class="font-bold text-gray-400">2</span>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-400">Informations passagers</p>
                                <p class="text-sm text-gray-400">Renseignez les détails des voyageurs</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center mr-3">
                                <span class="font-bold text-gray-400">3</span>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-400">Paiement</p>
                                <p class="text-sm text-gray-400">Sélectionnez votre moyen de paiement</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Actions -->
                    <div class="space-y-3 pt-4">
                        <button id="start-booking" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition">
                            <i class="fas fa-play-circle mr-2"></i>Commencer la réservation
                        </button>
                        <button class="w-full py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-xl transition">
                            <i class="fas fa-heart mr-2"></i>Ajouter aux favoris
                        </button>
                    </div>
                    
                    <!-- Info -->
                    <div class="text-center text-sm text-gray-600 pt-4 border-t border-gray-200">
                        <p><i class="fas fa-shield-alt text-green-500 mr-2"></i>Réservation sécurisée • Annulation gratuite jusqu'à 24h avant</p>
                    </div>
                </div>
            `;
            
            // Show modal
            bookingModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Add event listener to start booking button
            setTimeout(() => {
                document.getElementById('start-booking').addEventListener('click', function() {
                    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Redirection...';
                    this.disabled = true;
                    
                    setTimeout(() => {
                        closeBookingModal();
                        showToast(`Redirection vers le tunnel de réservation pour ${destination}`);
                        
                        // In a real app, this would redirect to booking flow
                        // window.location.href = `/book?destination=${encodeURIComponent(destination)}`;
                    }, 1000);
                });
            }, 100);
        }
        
        function closeBookingModal() {
            bookingModal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        
        closeModalBtn.addEventListener('click', closeBookingModal);
        
        // Close modal when clicking outside
        bookingModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeBookingModal();
            }
        });
        
        // Toast notification
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-4 right-4 bg-white rounded-xl shadow-2xl p-4 border border-gray-200 z-50 max-w-sm transform translate-x-full opacity-0 transition-all duration-300';
            toast.innerHTML = `
                <div class="flex items-start">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                        <i class="fas fa-check text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">BusConnect</p>
                        <p class="text-sm text-gray-700 mt-1">${message}</p>
                    </div>
                    <button class="text-gray-400 hover:text-gray-600 ml-2">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            document.body.appendChild(toast);
            
            // Animate in
            setTimeout(() => {
                toast.style.transform = 'translateX(0)';
                toast.style.opacity = '1';
            }, 10);
            
            // Close button
            toast.querySelector('button').addEventListener('click', function() {
                toast.style.transform = 'translateX(100%)';
                toast.style.opacity = '0';
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 300);
            });
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                if (document.body.contains(toast)) {
                    toast.style.transform = 'translateX(100%)';
                    toast.style.opacity = '0';
                    setTimeout(() => {
                        if (document.body.contains(toast)) {
                            document.body.removeChild(toast);
                        }
                    }, 300);
                }
            }, 5000);
        }
        
        // Destination card hover effects
        document.querySelectorAll('.destination-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                const img = this.querySelector('img');
                if (img) {
                    img.style.transition = 'transform 0.5s ease';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                const img = this.querySelector('img');
                if (img) {
                    img.style.transform = 'scale(1)';
                }
            });
        });
        
        // Contact Support button
        document.querySelector('button:contains("Contacter le support")').addEventListener('click', function() {
            this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Connexion...';
            
            setTimeout(() => {
                showToast('Redirection vers le support client...');
                this.innerHTML = '<i class="fas fa-headset mr-2"></i>Contacter le support';
            }, 800);
        });
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            console.log('%c🚍 Page Destinations du dashboard chargée', 'color: #3b82f6; font-size: 16px; font-weight: bold;');
            console.log('%cInterface utilisateur prête - Frontend uniquement', 'color: #10b981;');
            
            // Set data-icon attributes for filter chips
            document.querySelectorAll('.filter-chip').forEach((chip, index) => {
                const icons = ['fa-bus', 'fa-crown', 'fa-bolt', 'fa-percentage', 'fa-map-marker-alt'];
                chip.setAttribute('data-icon', icons[index] || 'fa-filter');
            });
        });
    </script>
</body>
</html>
@endsection