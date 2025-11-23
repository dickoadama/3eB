<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', '3eB')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        html, body {
            height: 100%;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            display: flex;
            flex-direction: column;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        /* Décalage des éléments de l'en-tête vers la droite */
        .navbar-nav {
            margin-left: auto !important;
        }
        
        .hero-section {
            background: linear-gradient(rgba(44, 62, 80, 0.8), rgba(44, 62, 80, 0.9)), url('https://images.unsplash.com/photo-1469571486292-b03748668410?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 20px;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(to right, var(--secondary-color), var(--accent-color));
        }
        
        .event-card, .member-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
            margin-bottom: 25px;
        }
        
        .event-card:hover, .member-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }
        
        .event-date {
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: white;
            padding: 15px;
            text-align: center;
        }
        
        footer {
            background: var(--dark-color);
            color: white;
            padding: 30px 0;
            margin-top: auto;
        }
        
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        
        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        .chart-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .main-content {
            flex: 1 0 auto;
        }
        
        /* Style pour afficher la photo de l'utilisateur dans la navigation */
        .user-avatar-nav {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 8px;
        }
        
        /* Style pour la photo de profil */
        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        /* Chat flottant */
        .floating-chat {
            position: fixed;
            bottom: 80px;
            right: 20px;
            z-index: 1000;
            width: 350px;
            height: 400px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .floating-chat.open {
            transform: translateY(0);
        }
        
        .chat-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .chat-body {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            background: #f8f9fa;
        }
        
        .chat-footer {
            padding: 10px;
            background: white;
            border-top: 1px solid #eee;
        }
        
        .chat-toggle {
            position: fixed;
            bottom: 80px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            z-index: 1001;
            transition: transform 0.3s ease;
        }
        
        .chat-toggle:hover {
            transform: scale(1.1);
        }
        
        .message {
            margin-bottom: 15px;
            display: flex;
        }
        
        .message.user {
            justify-content: flex-end;
        }
        
        .message-content {
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 18px;
            font-size: 14px;
        }
        
        .message.bot .message-content {
            background: #e9ecef;
            border-bottom-left-radius: 5px;
        }
        
        .message.user .message-content {
            background: var(--secondary-color);
            color: white;
            border-bottom-right-radius: 5px;
        }
        
        .chat-input {
            display: flex;
            gap: 10px;
        }
        
        .chat-input input {
            flex: 1;
            border: 1px solid #ddd;
            border-radius: 20px;
            padding: 8px 15px;
            outline: none;
        }
        
        .chat-input button {
            background: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
        }
        
        .chat-input button:hover {
            background: #2980b9;
        }
        
        /* Style pour la zone de recherche */
        .search-form {
            display: flex;
            margin-left: 15px;
        }
        
        .search-input {
            border: none;
            border-radius: 20px 0 0 20px;
            padding: 5px 15px;
            width: 200px;
        }
        
        .search-button {
            background: #fff;
            border: none;
            border-radius: 0 20px 20px 0;
            padding: 5px 10px;
            color: var(--primary-color);
            cursor: pointer;
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-users me-2"></i>3eB
            </a>
            
            <!-- Zone de recherche -->
            <form class="search-form d-none d-lg-flex" action="{{ route('members.index') }}" method="GET">
                <input type="text" name="search" class="search-input" placeholder="Rechercher..." value="{{ request('search') }}">
                <button type="submit" class="search-button">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('home') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('members.index') }}">Membres</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('events.index') }}">Événements</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('activities.index') }}">Activités</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contributions.index') }}">Cotisations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('notifications.index') }}">Notifications</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('exports.index') }}">Export</a>
                    </li>
                    
                    <!-- Authentification links -->
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('profile.show') }}">
                                <img src="" alt="Avatar" class="user-avatar-nav" id="nav-avatar">
                                Profil
                            </a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">Déconnexion</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center animate-on-scroll">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Bienvenue à 3eB</h1>
            <p class="lead mb-5">Gestion simplifiée des membres, événements et activités</p>
            <a href="{{ route('members.create') }}" class="btn btn-light btn-lg me-3">
                <i class="fas fa-user-plus me-2"></i>Ajouter un membre
            </a>
            <a href="{{ route('events.create') }}" class="btn btn-outline-light btn-lg">
                <i class="fas fa-calendar-plus me-2"></i>Créer un événement
            </a>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container main-content">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Content -->
        @yield('content')
    </main>

    <!-- Chat flottant -->
    <div class="chat-toggle" id="chatToggle">
        <i class="fas fa-comments fa-lg"></i>
    </div>
    
    <div class="floating-chat" id="floatingChat">
        <div class="chat-header">
            <h5 class="mb-0">Assistance</h5>
            <button class="btn-close btn-close-white" id="closeChat"></button>
        </div>
        <div class="chat-body" id="chatBody">
            <div class="message bot">
                <div class="message-content">
                    Bonjour ! Comment puis-je vous aider aujourd'hui ?
                </div>
            </div>
        </div>
        <div class="chat-footer">
            <div class="chat-input">
                <input type="text" id="messageInput" placeholder="Tapez votre message...">
                <button id="sendMessage">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5">
        <div class="container text-center">
            <p>&copy; {{ date('Y') }} 3eB. Tous droits réservés.</p>
            <p>
                <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.1
            });

            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                observer.observe(el);
            });
            
            // Mettre à jour l'avatar dans la navigation après le chargement de la page
            updateNavAvatar();
            
            // Initialiser le chat flottant
            initFloatingChat();
        });
        
        // Fonction pour mettre à jour l'avatar dans la navigation
        function updateNavAvatar() {
            // Dans une vraie application, on chargerait l'avatar de l'utilisateur connecté
            const navAvatar = document.getElementById('nav-avatar');
            if (navAvatar) {
                // Vérifier si l'avatar personnalisé existe
                fetch('/storage/avatars/administrateur.png')
                    .then(response => {
                        if (response.ok) {
                            navAvatar.src = '/storage/avatars/administrateur.png';
                        } else {
                            navAvatar.src = '/storage/avatars/default.png';
                        }
                    })
                    .catch(error => {
                        // En cas d'erreur, utiliser l'avatar par défaut
                        navAvatar.src = '/storage/avatars/default.png';
                    });
            }
        }
        
        // Initialiser le chat flottant
        function initFloatingChat() {
            const chatToggle = document.getElementById('chatToggle');
            const floatingChat = document.getElementById('floatingChat');
            const closeChat = document.getElementById('closeChat');
            const sendMessage = document.getElementById('sendMessage');
            const messageInput = document.getElementById('messageInput');
            const chatBody = document.getElementById('chatBody');
            
            // Ouvrir/fermer le chat
            chatToggle.addEventListener('click', function() {
                floatingChat.classList.toggle('open');
            });
            
            // Fermer le chat
            closeChat.addEventListener('click', function() {
                floatingChat.classList.remove('open');
            });
            
            // Envoyer un message avec le bouton
            sendMessage.addEventListener('click', function() {
                sendMessageHandler();
            });
            
            // Envoyer un message avec la touche Entrée
            messageInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessageHandler();
                }
            });
            
            // Fonction pour gérer l'envoi de messages
            function sendMessageHandler() {
                const message = messageInput.value.trim();
                if (message) {
                    // Ajouter le message de l'utilisateur
                    addMessage(message, 'user');
                    messageInput.value = '';
                    
                    // Simuler une réponse du bot après un court délai
                    setTimeout(() => {
                        const responses = [
                            "Je comprends votre question. Pourriez-vous me donner plus de détails ?",
                            "Merci pour votre message. Un membre de notre équipe vous répondra bientôt.",
                            "J'ai bien noté votre demande. Nous y travaillons.",
                            "Pour plus d'informations, vous pouvez consulter notre documentation.",
                            "Votre message a été transmis à l'équipe support."
                        ];
                        const randomResponse = responses[Math.floor(Math.random() * responses.length)];
                        addMessage(randomResponse, 'bot');
                    }, 1000);
                }
            }
            
            // Fonction pour ajouter un message au chat
            function addMessage(content, sender) {
                const messageDiv = document.createElement('div');
                messageDiv.classList.add('message', sender);
                
                const messageContent = document.createElement('div');
                messageContent.classList.add('message-content');
                messageContent.textContent = content;
                
                messageDiv.appendChild(messageContent);
                chatBody.appendChild(messageDiv);
                
                // Faire défiler vers le bas
                chatBody.scrollTop = chatBody.scrollHeight;
            }
        }
    </script>
    
    @yield('scripts')
</body>
</html>