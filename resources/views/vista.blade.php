<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ReciclaPet')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js']) <!-- Tailwind o tu CSS -->

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        agua: {
                            light: '#A8E6CF',
                            DEFAULT: '#6ECEB2',
                            medium: '#47B89B',
                            dark: '#2A9D8F',
                        },
                        celeste: {
                            light: '#CAF0F8',
                            DEFAULT: '#90E0EF',
                            medium: '#48CAE4',
                            dark: '#00B4D8',
                        },
                        pet: {
                            light: '#D4F1F9',
                            DEFAULT: '#A5DEE5',
                            dark: '#7DB9DE',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap');

        body {
            font-family: 'Nunito', sans-serif;
            background: linear-gradient(135deg, #CAF0F8 0%, #A8E6CF 100%);
            min-height: 100vh;
        }

        .submenu {
            display: none;
            transition: all 0.3s ease;
        }

        .menu-item:hover .submenu {
            display: block;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .profile-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            z-index: 50;
        }

        .profile-container:hover .profile-dropdown {
            display: block;
        }

        .dashboard-container {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
        }

        .sidebar {
            background: linear-gradient(to bottom, #2A9D8F 0%, #1D7874 100%);
            transition: all 0.3s ease;
        }

        .content-area {
            background: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
        }

        .menu-toggle {
            display: none;
        }

        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 40;
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 50;
                height: 100vh;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .menu-toggle {
                display: block;
            }

            .overlay.active {
                display: block;
            }

            .content-area.full-width {
                width: 100%;
            }
        }

        .wave-divider {
            position: relative;
            height: 20px;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-agua-light">
    <!-- Overlay para móviles -->
    <div class="overlay" id="overlay"></div>


    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 shadow-md text-white" id="sidebar">
            <div class="p-5 border-b border-agua-dark flex justify-between items-center">
                <h1 class="text-xl font-bold flex items-center">
                    <i class="fas fa-recycle mr-2"></i> EcoRecicla PET
                </h1>
                <button id="close-sidebar" class="text-agua-light lg:hidden">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <nav class="mt-5">
                <a href="#" class="flex items-center px-5 py-3 bg-agua-dark border-r-4 border-celeste-medium">
                    <i class="fas fa-home mr-3"></i>
                    Dashboard
                </a>

                <div class="menu-item relative">
                    <a href="#" class="flex items-center justify-between px-5 py-3 hover:bg-agua-dark">
                        <div class="flex items-center">
                            <i class="fas fa-users mr-3"></i>
                            Usuarios
                        </div>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </a>
                    <div class="submenu bg-agua-medium pl-10">
                        <a href="#" class="block px-5 py-2 text-sm hover:bg-agua-dark">Todos los usuarios</a>
                        <a href="#" class="block px-5 py-2 text-sm hover:bg-agua-dark">Niños registrados</a>
                        <a href="#" class="block px-5 py-2 text-sm hover:bg-agua-dark">Padres/tutores</a>
                    </div>
                </div>

                <div class="menu-item relative">
                    <a href="#" class="flex items-center justify-between px-5 py-3 hover:bg-agua-dark">
                        <div class="flex items-center">
                            <i class="fas fa-wine-bottle mr-3"></i>
                            Botellas PET
                        </div>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </a>
                    <div class="submenu bg-agua-medium pl-10">
                        <a href="#" class="block px-5 py-2 text-sm hover:bg-agua-dark">Registro de botellas</a>
                        <a href="#" class="block px-5 py-2 text-sm hover:bg-agua-dark">Historial</a>
                        <a href="#" class="block px-5 py-2 text-sm hover:bg-agua-dark">Estadísticas por tipo</a>
                    </div>
                </div>

                <div class="menu-item relative">
                    <a href="#" class="flex items-center justify-between px-5 py-3 hover:bg-agua-dark">
                        <div class="flex items-center">
                            <i class="fas fa-trophy mr-3"></i>
                            Recompensas
                        </div>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </a>
                    <div class="submenu bg-agua-medium pl-10">
                        <a href="#" class="block px-5 py-2 text-sm hover:bg-agua-dark">Catálogo</a>
                        <a href="#" class="block px-5 py-2 text-sm hover:bg-agua-dark">Canjeos</a>
                        <a href="#" class="block px-5 py-2 text-sm hover:bg-agua-dark">Sistema de puntos</a>
                    </div>
                </div>

                <div class="menu-item relative">
                    <a href="#" class="flex items-center justify-between px-5 py-3 hover:bg-agua-dark">
                        <div class="flex items-center">
                            <i class="fas fa-chart-bar mr-3"></i>
                            Estadísticas
                        </div>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </a>
                    <div class="submenu bg-agua-medium pl-10">
                        <a href="#" class="block px-5 py-2 text-sm hover:bg-agua-dark">Generales</a>
                        <a href="#" class="block px-5 py-2 text-sm hover:bg-agua-dark">Por usuario</a>
                        <a href="#" class="block px-5 py-2 text-sm hover:bg-agua-dark">Por escuela</a>
                    </div>
                </div>

                <a href="#" class="flex items-center px-5 py-3 hover:bg-agua-dark">
                    <i class="fas fa-cog mr-3"></i>
                    Configuración
                </a>
            </nav>

            <div class="absolute bottom-0 w-64 p-5 border-t border-agua-dark">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-celeste-medium flex items-center justify-center text-agua-dark">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">Admin EcoRecicla</p>
                        <p class="text-xs text-agua-light">Últ. acceso: Hoy</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto content-area" id="content-area">
            <!-- Header -->
            <header class="flex justify-between items-center p-5 bg-white bg-opacity-90 shadow-sm">
                <div class="flex items-center">
                    <button id="toggle-sidebar" class="menu-toggle mr-4 text-agua-dark">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div>
                        <h2 class="text-2xl font-bold text-agua-dark">Dashboard</h2>
                        <p class="text-sm text-agua-medium">Bienvenido al panel de administración de EcoRecicla PET</p>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="relative mr-4 hidden md:block">
                        <input type="text" placeholder="Buscar..." class="pl-10 pr-4 py-2 rounded-lg border border-agua-light focus:outline-none focus:ring-2 focus:ring-celeste-medium focus:border-transparent">
                        <i class="fas fa-search absolute left-3 top-3 text-agua-medium"></i>
                    </div>

                    <div class="profile-container relative">
                        <button class="flex items-center space-x-2">
                            <div class="w-10 h-10 rounded-full bg-celeste-medium flex items-center justify-center text-white">
                                <i class="fas fa-user"></i>
                            </div>
                            <span class="text-agua-dark hidden md:block">{{\Auth::user()->name}}</span>
                            <i class="fas fa-chevron-down text-xs text-agua-medium hidden md:block"></i>
                        </button>

                        <div class="profile-dropdown bg-white rounded-lg shadow-lg py-2 w-48 mt-2 border border-agua-light">
                            <a href="#" class="block px-4 py-2 text-agua-dark hover:bg-agua-light">
                                <i class="fas fa-user-circle mr-2"></i> Mi perfil
                            </a>
                            <a href="#" class="block px-4 py-2 text-agua-dark hover:bg-agua-light">
                                <i class="fas fa-cog mr-2"></i> Configuración
                            </a>
                            <a href="#" class="block px-4 py-2 text-agua-dark hover:bg-agua-light">
                                <i class="fas fa-bell mr-2"></i> Notificaciones
                            </a>
                            <div class="border-t border-agua-light my-2"></div>
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block px-4 py-2 text-agua-dark hover:bg-agua-light">
                                <i class="fas fa-sign-out-alt mr-2"></i> Cerrar sesión
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                {{ csrf_field() }}
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            @yield('content')
        </div>
    </div>

    <script>
        // Toggle para menús desplegables
        document.querySelectorAll('.menu-item > a').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const submenu = this.nextElementSibling;

                // Cerrar otros menús abiertos
                document.querySelectorAll('.submenu').forEach(menu => {
                    if (menu !== submenu) {
                        menu.style.display = 'none';
                    }
                });

                // Alternar el menú actual
                if (submenu.style.display === 'block') {
                    submenu.style.display = 'none';
                } else {
                    submenu.style.display = 'block';
                }
            });
        });

        // Cerrar menús al hacer clic fuera de ellos
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.menu-item')) {
                document.querySelectorAll('.submenu').forEach(menu => {
                    menu.style.display = 'none';
                });
            }
        });

        // Animación para las tarjetas de estadísticas
        document.querySelectorAll('.stats-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.classList.add('transform', 'transition', 'duration-300', 'scale-105');
            });

            card.addEventListener('mouseleave', () => {
                card.classList.remove('transform', 'transition', 'duration-300', 'scale-105');
            });
        });

        // Toggle sidebar en móviles
        const sidebar = document.getElementById('sidebar');
        const contentArea = document.getElementById('content-area');
        const toggleButton = document.getElementById('toggle-sidebar');
        const closeButton = document.getElementById('close-sidebar');
        const overlay = document.getElementById('overlay');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            contentArea.classList.toggle('full-width');
        }

        toggleButton.addEventListener('click', toggleSidebar);
        closeButton.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);

        // Ocultar/mostrar sidebar en desktop
        let sidebarVisible = true;

        function toggleDesktopSidebar() {
            if (window.innerWidth >= 1024) {
                sidebarVisible = !sidebarVisible;
                if (sidebarVisible) {
                    sidebar.style.transform = 'translateX(0)';
                    contentArea.style.marginLeft = '0';
                } else {
                    sidebar.style.transform = 'translateX(-100%)';
                    contentArea.style.marginLeft = '0';
                }
            }
        }

        // Agregar botón de toggle para desktop
        const desktopToggleButton = document.createElement('button');
        desktopToggleButton.innerHTML = '<i class="fas fa-bars"></i>';
        desktopToggleButton.className = 'hidden lg:block fixed top-20 left-0 z-50 bg-agua-dark text-white p-2 rounded-r-lg shadow-md';
        desktopToggleButton.style.transition = 'left 0.3s ease';
        desktopToggleButton.id = 'desktop-toggle';
        document.body.appendChild(desktopToggleButton);

        desktopToggleButton.addEventListener('click', toggleDesktopSidebar);

        // Ajustar posición del botón cuando se abre/cierra el sidebar
        function updateToggleButtonPosition() {
            if (window.innerWidth >= 1024) {
                if (sidebarVisible) {
                    desktopToggleButton.style.left = '256px';
                } else {
                    desktopToggleButton.style.left = '0';
                }
            } else {
                desktopToggleButton.style.left = '0';
            }
        }

        // Inicializar
        updateToggleButtonPosition();
        window.addEventListener('resize', updateToggleButtonPosition);
    </script>
</body>
</html>
