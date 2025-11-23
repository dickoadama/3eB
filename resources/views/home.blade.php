<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3eB Association - Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .hero-section {
            background: linear-gradient(rgba(44, 62, 80, 0.8), rgba(44, 62, 80, 0.9)), url('https://images.unsplash.com/photo-1503376780353-7e6692767b70?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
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
            margin-top: 50px;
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
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-users me-2"></i>3eB Association
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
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
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center animate-on-scroll">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Bienvenue à l'Association 3eB</h1>
            <p class="lead mb-5">Gestion simplifiée des membres, événements et activités de votre association</p>
            <a href="{{ route('members.create') }}" class="btn btn-light btn-lg me-3">
                <i class="fas fa-user-plus me-2"></i>Ajouter un membre
            </a>
            <a href="{{ route('events.create') }}" class="btn btn-outline-light btn-lg">
                <i class="fas fa-calendar-plus me-2"></i>Créer un événement
            </a>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="container mb-5 animate-on-scroll">
        <h2 class="section-title">Statistiques</h2>
        <div class="row">
            <div class="col-md-3">
                <div class="stat-card p-4 text-center">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>{{ $membersCount }}</h3>
                    <p class="text-muted">Membres</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card p-4 text-center">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>{{ $eventsCount }}</h3>
                    <p class="text-muted">Événements</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card p-4 text-center">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h3>{{ $activitiesCount }}</h3>
                    <p class="text-muted">Activités</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card p-4 text-center">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-euro-sign"></i>
                    </div>
                    <h3>{{ number_format($contributionsSum, 2, ',', ' ') }} €</h3>
                    <p class="text-muted">Cotisations</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Advanced Stats Section -->
    <section class="container mb-5 animate-on-scroll">
        <h2 class="section-title">Statistiques Avancées</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="stat-card p-4 text-center">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h3>{{ $activeMembersCount }}</h3>
                    <p class="text-muted">Membres actifs</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card p-4 text-center">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>{{ $pendingContributions }}</h3>
                    <p class="text-muted">Cotisations en attente</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card p-4 text-center">
                    <div class="stat-icon mb-3">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>{{ $completedActivities }}</h3>
                    <p class="text-muted">Activités terminées</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Chart Section -->
    <section class="container mb-5 animate-on-scroll">
        <h2 class="section-title">Évolution des membres</h2>
        <div class="chart-container">
            <canvas id="membersChart"></canvas>
        </div>
    </section>

    <!-- Recent Members & Upcoming Events -->
    <section class="container mb-5">
        <div class="row">
            <div class="col-md-6 animate-on-scroll">
                <h2 class="section-title">Nouveaux membres</h2>
                @foreach($recentMembers as $member)
                <div class="member-card">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>{{ $member->first_name }} {{ $member->last_name }}</h5>
                            <span class="badge bg-primary">Nouveau</span>
                        </div>
                        <p class="text-muted mb-2">{{ $member->email }}</p>
                        <small class="text-muted">
                            <i class="far fa-calendar-plus me-1"></i>
                            Inscrit le {{ $member->membership_date->format('d/m/Y') }}
                        </small>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="col-md-6 animate-on-scroll">
                <h2 class="section-title">Événements à venir</h2>
                @foreach($upcomingEvents as $event)
                <div class="event-card">
                    <div class="event-date">
                        <div class="fs-4 fw-bold">{{ $event->start_date->format('d') }}</div>
                        <div>{{ $event->start_date->format('M Y') }}</div>
                    </div>
                    <div class="p-4">
                        <h5>{{ $event->name }}</h5>
                        <p class="text-muted">{{ Str::limit($event->description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-primary">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $event->location }}
                            </span>
                            <span class="badge bg-secondary">
                                {{ $event->price > 0 ? $event->price . ' €' : 'Gratuit' }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="mt-5">
        <div class="container text-center">
            <p>&copy; {{ date('Y') }} 3eB Association. Tous droits réservés.</p>
            <p>
                <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white"><i class="fab fa-linkedin-in"></i></a>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
            
            // Chart.js
            const ctx = document.getElementById('membersChart').getContext('2d');
            
            // Convertir les données PHP en tableaux JavaScript
            const monthsData = [];
            const countsData = [];
            
            @foreach($membersByMonth as $data)
                monthsData.push("{{ $data->month }}");
                countsData.push({{ $data->count }});
            @endforeach
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: monthsData,
                    datasets: [{
                        label: 'Nombre de membres',
                        data: countsData,
                        borderColor: '#3498db',
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>