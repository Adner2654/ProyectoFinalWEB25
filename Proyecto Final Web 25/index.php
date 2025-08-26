<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReporterRD - Sistema de Reporte de Incidencias</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdnjs.cloud.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        /* Header Styles */
        header {
            background-color: var(--primary);
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo i {
            font-size: 24px;
            color: var(--accent);
        }
        
        .logo h1 {
            font-size: 24px;
            font-weight: 700;
        }
        
        nav ul {
            display: flex;
            list-style: none;
            gap: 20px;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        
        nav a:hover, nav a.active {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .auth-buttons {
            display: flex;
            gap: 10px;
        }
        
        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
            display: none;
        }
        
        .user-info {
            text-align: right;
        }
        
        .user-name {
            font-weight: 500;
            color: white;
        }
        
        .user-role {
            font-size: 0.8rem;
            opacity: 0.8;
            color: white;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: var(--secondary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-outline {
            background-color: transparent;
            border: 1px solid white;
            color: white;
        }
        
        .btn-outline:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }
        
        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 30px;
        }
        
        /* Main Content */
        .main-content {
            padding: 40px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 30px;
            color: var(--dark);
        }
        
        .section-title h2 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .section-title p {
            color: #7f8c8d;
        }
        
        /* Map Section */
        .map-section {
            margin-bottom: 40px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        #map {
            height: 500px;
            width: 100%;
        }
        
        /* Filters Section */
        .filters {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .filter-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .filter-group {
            flex: 1;
            min-width: 200px;
        }
        
        .filter-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .filter-group select, .filter-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .filter-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        /* Report Form */
        .report-form {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 40px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        /* Incidents List */
        .incidents-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .incident-card {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .incident-card:hover {
            transform: translateY(-5px);
        }
        
        .incident-image {
            height: 180px;
            background-color: #ddd;
            background-size: cover;
            background-position: center;
        }
        
        .incident-content {
            padding: 20px;
        }
        
        .incident-type {
            display: inline-block;
            background-color: var(--secondary);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-bottom: 10px;
        }
        
        .incident-title {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--dark);
        }
        
        .incident-details {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: #7f8c8d;
        }
        
        .incident-details i {
            margin-right: 5px;
        }
        
        .incident-actions {
            display: flex;
            justify-content: space-between;
        }
        
        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 40px 0 20px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer-section h3 {
            font-size: 1.2rem;
            margin-bottom: 15px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-section h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 2px;
            background-color: var(--secondary);
        }
        
        .footer-section p {
            margin-bottom: 10px;
        }
        
        .footer-section ul {
            list-style: none;
        }
        
        .footer-section ul li {
            margin-bottom: 8px;
        }
        
        .footer-section a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-section a:hover {
            color: var(--secondary);
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: background-color 0.3s;
        }
        
        .social-icons a:hover {
            background-color: var(--secondary);
        }
        
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            color: #aaa;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1100;
            overflow-y: auto;
        }
        
        .modal-content {
            background-color: white;
            width: 90%;
            max-width: 800px;
            margin: 40px auto;
            border-radius: 8px;
            position: relative;
            animation: modalFadeIn 0.3s;
        }
        
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h3 {
            color: var(--dark);
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #999;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            nav ul {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero h2 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .filter-row {
                flex-direction: column;
            }
            
            .incidents-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-content">
            <div class="logo">
                <i class="fas fa-map-marked-alt"></i>
                <h1>ReporterRD</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="#" class="active">Inicio</a></li>
                    <li><a href="#" onclick="scrollToSection('map-section')">Mapa</a></li>
                    <li><a href="#" onclick="scrollToSection('report-form')">Reportar</a></li>
                    <li><a href="#" onclick="scrollToSection('incidents-list')">Incidencias</a></li>
                    <li><a href="super.html" id="admin-link" style="display: none;">Panel Admin</a></li>
                </ul>
            </nav>
            <div class="auth-buttons" id="auth-buttons">
                <button class="btn btn-outline" onclick="window.location.href='login.html'">Iniciar Sesión</button>
                <button class="btn btn-primary" onclick="window.location.href='registro.html'">Registrarse</button>
            </div>
            <div class="user-menu" id="user-menu">
                <div class="user-info">
                    <div class="user-name" id="user-name">Usuario</div>
                    <div class="user-role" id="user-role">Reportero</div>
                </div>
                <button class="btn btn-outline" onclick="cerrarSesion()">Cerrar Sesión</button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h2>Reporta y visualiza incidencias en tiempo real</h2>
            <p>ReporterRD es una plataforma que permite reportar, visualizar y gestionar incidencias ocurridas en República Dominicana para mantener informada a la comunidad.</p>
            <button class="btn btn-primary" id="hero-report-btn">Reportar una incidencia</button>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Map Section -->
            <section class="map-section" id="map-section">
                <div class="section-title">
                    <h2>Incidencias en Tiempo Real</h2>
                    <p>Visualiza las incidencias reportadas en las últimas 24 horas</p>
                </div>
                <div id="map"></div>
            </section>

            <!-- Filters Section -->
            <section class="filters">
                <h3>Filtrar Incidencias</h3>
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="province">Provincia</label>
                        <select id="province">
                            <option value="">Todas las provincias</option>
                            <option value="1">Distrito Nacional</option>
                            <option value="2">Santo Domingo</option>
                            <option value="3">Santiago</option>
                            <option value="4">La Vega</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="type">Tipo de Incidencia</label>
                        <select id="type">
                            <option value="">Todos los tipos</option>
                            <option value="accidente">Accidente</option>
                            <option value="pelea">Pelea</option>
                            <option value="robo">Robo</option>
                            <option value="desastre">Desastre Natural</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="date-from">Desde</label>
                        <input type="date" id="date-from">
                    </div>
                    <div class="filter-group">
                        <label for="date-to">Hasta</label>
                        <input type="date" id="date-to">
                    </div>
                </div>
                <div class="filter-row">
                    <div class="filter-group">
                        <label for="search">Buscar por título</label>
                        <input type="text" id="search" placeholder="Escribe para buscar...">
                    </div>
                    <div class="filter-actions">
                        <button class="btn btn-outline" id="clear-filters">Limpiar</button>
                        <button class="btn btn-primary" id="apply-filters">Aplicar Filtros</button>
                    </div>
                </div>
            </section>

            <!-- Report Form -->
            <section class="report-form" id="report-form">
                <div class="section-title">
                    <h2>Reportar una Incidencia</h2>
                    <p>Comparte información sobre incidentes para mantener informada a la comunidad</p>
                </div>
                <form id="incidence-form" action="guardar_incidencia.php" method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="title">Título de la incidencia *</label>
                            <input type="text" id="title" name="title" required>
                        </div>
                        <div class="form-group">
                            <label for="date">Fecha de ocurrencia *</label>
                            <input type="datetime-local" id="date" name="date" required>
                        </div>
                        <div class="form-group">
                            <label for="types">Tipo de incidencia *</label>
                            <select id="types" name="types[]" multiple required>
                                <option value="accidente">Accidente</option>
                                <option value="pelea">Pelea</option>
                                <option value="robo">Robo</option>
                                <option value="desastre">Desastre Natural</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="province-form">Provincia *</label>
                            <select id="province-form" name="province" required>
                                <option value="">Selecciona una provincia</option>
                                <option value="1">Distrito Nacional</option>
                                <option value="2">Santo Domingo</option>
                                <option value="3">Santiago</option>
                                <option value="4">La Vega</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="municipality">Municipio *</label>
                            <select id="municipality" name="municipality" required>
                                <option value="">Selecciona un municipio</option>
                                <option value="1">Santo Domingo Este</option>
                                <option value="2">Santo Domingo Norte</option>
                                <option value="3">Santo Domingo Oeste</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="neighborhood">Barrio</label>
                            <input type="text" id="neighborhood" name="neighborhood">
                        </div>
                        <div class="form-group">
                            <label for="deaths">Número de muertos</label>
                            <input type="number" id="deaths" name="deaths" min="0">
                        </div>
                        <div class="form-group">
                            <label for="injured">Número de heridos</label>
                            <input type="number" id="injured" name="injured" min="0">
                        </div>
                        <div class="form-group">
                            <label for="losses">Pérdidas estimadas (RD$)</label>
                            <input type="number" id="losses" name="losses" min="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description">Descripción *</label>
                        <textarea id="description" name="description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="social-media">Enlace a redes sociales</label>
                        <input type="url" id="social-media" name="social_media">
                    </div>
                    <div class="form-group">
                        <label for="photo">Foto del hecho</label>
                        <input type="file" id="photo" name="photo" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label for="coordinates">Coordenadas (latitud, longitud)</label>
                        <input type="text" id="coordinates" name="coordinates" placeholder="Ej: 18.4861, -69.9312">
                        <small>O haz clic en el mapa para seleccionar la ubicación</small>
                    </div>
                    <div class="form-actions">
                        <button type="reset" class="btn btn-outline">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Enviar Reporte</button>
                    </div>
                </form>
            </section>

            <!-- Incidents List -->
            <section id="incidents-list">
                <div class="section-title">
                    <h2>Incidencias Recientes</h2>
                    <p>Listado de las incidencias reportadas recientemente</p>
                </div>
                <div class="incidents-list" id="incidents-container">
                    <!-- Las incidencias se cargarán dinámicamente desde la base de datos -->
                </div>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Acerca de ReporterRD</h3>
                    <p>Plataforma de reporte de incidencias para mantener informada a la comunidad dominicana sobre eventos relevantes en tiempo real.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h3>Enlaces Rápidos</h3>
                    <ul>
                        <li><a href="#">Inicio</a></li>
                        <li><a href="#">Mapa de Incidencias</a></li>
                        <li><a href="#">Reportar Incidencia</a></li>
                        <li><a href="#">Incidencias Recientes</a></li>
                        <li><a href="#">Estadísticas</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Recursos</h3>
                    <ul>
                        <li><a href="#">Centro de Ayuda</a></li>
                        <li><a href="#">Preguntas Frecuentes</a></li>
                        <li><a href="#">Política de Privacidad</a></li>
                        <li><a href="#">Términos de Servicio</a></li>
                        <li><a href="#">Contacto</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contacto</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Av. John F. Kennedy, Santo Domingo</p>
                    <p><i class="fas fa-phone"></i> (809) 555-1234</p>
                    <p><i class="fas fa-envelope"></i> info@reporterrd.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 ReporterRD - Todos los derechos reservados</p>
            </div>
        </div>
    </footer>

    <!-- Incident Modal -->
    <div class="modal" id="incident-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Detalles de la Incidencia</h3>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Los detalles de la incidencia se cargarán dinámicamente -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline close-modal">Cerrar</button>
                <button class="btn btn-primary" id="view-on-map">Ver en mapa</button>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        // ===== CONFIGURACIÓN INICIAL =====
        // Verificar estado de autenticación al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            verificarEstadoAutenticacion();
            cargarIncidencias();
            configurarEventListeners();
            inicializarMapa();
        });

        // ===== VARIABLES GLOBALES =====
        let mapa;
        let marcadores = [];
        let incidenciaActual = null;

        // ===== FUNCIONES DE AUTENTICACIÓN =====
        function verificarEstadoAutenticacion() {
            // Verificar si hay un usuario logueado en localStorage
            const usuario = JSON.parse(localStorage.getItem('usuario') || 'null');
            
            if (usuario) {
                // Mostrar información del usuario y ocultar botones de login
                document.getElementById('auth-buttons').style.display = 'none';
                document.getElementById('user-menu').style.display = 'flex';
                document.getElementById('user-name').textContent = usuario.nombre;
                document.getElementById('user-role').textContent = usuario.rol;
                
                // Mostrar enlace al panel de administración si es admin/validador
                if (usuario.rol === 'admin' || usuario.rol === 'validador') {
                    document.getElementById('admin-link').style.display = 'block';
                }
                
                // Habilitar el formulario de reporte
                document.querySelectorAll('#incidence-form input, #incidence-form select, #incidence-form textarea')
                    .forEach(element => {
                        element.disabled = false;
                    });
            } else {
                // Deshabilitar el formulario de reporte
                document.querySelectorAll('#incidence-form input, #incidence-form select, #incidence-form textarea')
                    .forEach(element => {
                        element.disabled = true;
                    });
            }
        }

        function cerrarSesion() {
            localStorage.removeItem('usuario');
            window.location.reload();
        }

        // ===== FUNCIONALIDAD DEL MAPA =====
        function inicializarMapa() {
            mapa = L.map('map').setView([18.4861, -69.9312], 13);
            
            // Add tile layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(mapa);

            // Evento para capturar coordenadas al hacer clic en el mapa
            mapa.on('click', function(e) {
                document.getElementById('coordinates').value = e.latlng.lat.toFixed(6) + ', ' + e.latlng.lng.toFixed(6);
            });
        }

        // ===== FUNCIONES DE CARGA DE DATOS =====
        function cargarIncidencias() {
            fetch('obtener_incidencias.php')
                .then(response => response.json())
                .then(data => {
                    // Limpiar el mapa
                    limpiarMapa();
                    
                    // Limpiar la lista de incidencias
                    const incidentsContainer = document.getElementById('incidents-container');
                    incidentsContainer.innerHTML = '';
                    
                    if (data.length === 0) {
                        incidentsContainer.innerHTML = '<p>No hay incidencias para mostrar.</p>';
                        return;
                    }
                    
                    // Procesar cada incidencia
                    data.forEach(incidencia => {
                        // Agregar marcador al mapa
                        agregarMarcador(incidencia);
                        
                        // Agregar tarjeta a la lista
                        agregarTarjetaIncidencia(incidencia);
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('incidents-container').innerHTML = '<p>Error al cargar las incidencias.</p>';
                });
        }

        function limpiarMapa() {
            // Eliminar todos los marcadores del mapa
            marcadores.forEach(marcador => {
                mapa.removeLayer(marcador);
            });
            marcadores = [];
        }

        function agregarMarcador(incidencia) {
            const customIcon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style="background-color: ${obtenerColorPorTipo(incidencia.tipos)}; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white;"></div>`,
                iconSize: [24, 24],
                iconAnchor: [12, 12]
            });
            
            const [lat, lng] = incidencia.coordenadas.split(',').map(coord => parseFloat(coord.trim()));
            
            const marcador = L.marker([lat, lng], {icon: customIcon})
                .addTo(mapa)
                .bindPopup(`<b>${incidencia.titulo}</b><br>${incidencia.descripcion.substring(0, 100)}...`)
                .on('click', function() {
                    verDetalles(incidencia.id);
                });
            
            marcadores.push(marcador);
        }

        function agregarTarjetaIncidencia(incidencia) {
            const incidentsContainer = document.getElementById('incidents-container');
            const [lat, lng] = incidencia.coordenadas.split(',').map(coord => parseFloat(coord.trim()));
            
            const incidentCard = document.createElement('div');
            incidentCard.className = 'incident-card';
            incidentCard.innerHTML = `
                <div class="incident-image" style="background-image: url('${incidencia.foto || 'https://picsum.photos/400/200?random=1'}')"></div>
                <div class="incident-content">
                    <span class="incident-type">${incidencia.tipos.split(',')[0]}</span>
                    <h3 class="incident-title">${incidencia.titulo}</h3>
                    <div class="incident-details">
                        <div><i class="fas fa-map-marker-alt"></i> ${incidencia.provincia}</div>
                        <div><i class="fas fa-calendar-alt"></i> ${new Date(incidencia.fecha).toLocaleDateString()}</div>
                    </div>
                    <p>${incidencia.descripcion.substring(0, 100)}...</p>
                    <div class="incident-details">
                        <div><i class="fas fa-skull"></i> ${incidencia.muertos} muertos</div>
                        <div><i class="fas fa-user-injured"></i> ${incidencia.heridos} heridos</div>
                    </div>
                    <div class="incident-actions">
                        <button class="btn btn-outline" onclick="verDetalles(${incidencia.id})">Ver detalles</button>
                        <button class="btn btn-primary" onclick="verEnMapa(${lat}, ${lng})">Ver en mapa</button>
                    </div>
                </div>
            `;
            
            incidentsContainer.appendChild(incidentCard);
        }

        // ===== FUNCIONES AUXILIARES =====
        function obtenerColorPorTipo(tipo) {
            const tipos = tipo.split(',');
            const primerTipo = tipos[0].trim().toLowerCase();
            
            const colores = {
                'accidente': 'red',
                'robo': 'blue',
                'desastre': 'green',
                'pelea': 'orange',
                'incendio': '#ff6b6b',
                'inundación': '#3498db',
                'protesta': '#e67e22',
                'servicios': '#f1c40f'
            };
            
            return colores[primerTipo] || 'gray';
        }

        function scrollToSection(sectionId) {
            document.getElementById(sectionId).scrollIntoView({ behavior: 'smooth' });
        }

        function verEnMapa(lat, lng) {
            mapa.setView([lat, lng], 15);
            scrollToSection('map-section');
        }

        // ===== MODAL DE DETALLES =====
        function verDetalles(id) {
            fetch(`obtener_incidencia.php?id=${id}`)
                .then(response => response.json())
                .then(incidencia => {
                    incidenciaActual = incidencia;
                    const modalBody = document.querySelector('.modal-body');
                    
                    const [lat, lng] = incidencia.coordenadas.split(',').map(coord => parseFloat(coord.trim()));
                    
                    modalBody.innerHTML = `
                        <div class="incident-image" style="background-image: url('${incidencia.foto || 'https://picsum.photos/800/400?random=1'}'); height: 300px; margin-bottom: 20px;"></div>
                        <span class="incident-type">${incidencia.tipos.split(',')[0]}</span>
                        <h2 class="incident-title">${incidencia.titulo}</h2>
                        <div class="incident-details">
                            <div><i class="fas fa-map-marker-alt"></i> ${incidencia.provincia}, ${incidencia.municipio}</div>
                            <div><i class="fas fa-calendar-alt"></i> ${new Date(incidencia.fecha).toLocaleString()}</div>
                        </div>
                        <div class="incident-details">
                            <div><i class="fas fa-skull"></i> ${incidencia.muertos} muertos</div>
                            <div><i class="fas fa-user-injured"></i> ${incidencia.heridos} heridos</div>
                            <div><i class="fas fa-money-bill-wave"></i> RD$ ${incidencia.perdidas} pérdidas</div>
                        </div>
                        <p>${incidencia.descripcion}</p>
                        
                        <h4 style="margin: 20px 0 10px;">Comentarios</h4>
                        <div id="comentarios">
                            <!-- Los comentarios se cargarán aquí -->
                        </div>
                        
                        <h4 style="margin: 20px 0 10px;">Añadir comentario</h4>
                        <textarea id="nuevo-comentario" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; min-height: 100px; margin-bottom: 10px;" placeholder="Escribe tu comentario aquí..."></textarea>
                        <button class="btn btn-primary" onclick="agregarComentario(${incidencia.id})">Publicar comentario</button>
                        
                        <h4 style="margin: 20px 0 10px;">Sugerir corrección</h4>
                        <p style="margin-bottom: 10px;">Si encuentras algún error en esta información, por favor sugiere una corrección:</p>
                        <button class="btn btn-outline" onclick="mostrarFormularioCorreccion(${incidencia.id})">Sugerir corrección</button>
                    `;
                    
                    // Configurar botón de ver en mapa
                    document.getElementById('view-on-map').onclick = function() {
                        verEnMapa(lat, lng);
                        document.getElementById('incident-modal').style.display = 'none';
                    };
                    
                    // Cargar comentarios
                    cargarComentarios(id);
                    
                    // Mostrar modal
                    document.getElementById('incident-modal').style.display = 'block';
                    document.body.style.overflow = 'hidden';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al cargar los detalles de la incidencia');
                });
        }

        function cargarComentarios(incidenciaId) {
            fetch(`obtener_comentarios.php?incidencia_id=${incidenciaId}`)
                .then(response => response.json())
                .then(comentarios => {
                    const comentariosContainer = document.getElementById('comentarios');
                    comentariosContainer.innerHTML = '';
                    
                    if (comentarios.length === 0) {
                        comentariosContainer.innerHTML = '<p>No hay comentarios aún. Sé el primero en comentar.</p>';
                        return;
                    }
                    
                    comentarios.forEach(comentario => {
                        const comentarioDiv = document.createElement('div');
                        comentarioDiv.style.background = '#f9f9f9';
                        comentarioDiv.style.padding = '15px';
                        comentarioDiv.style.borderRadius = '8px';
                        comentarioDiv.style.marginBottom = '15px';
                        
                        comentarioDiv.innerHTML = `
                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                <strong>${comentario.usuario_nombre}</strong>
                                <span style="color: #7f8c8d; font-size: 0.9rem;">${new Date(comentario.fecha).toLocaleString()}</span>
                            </div>
                            <p>${comentario.comentario}</p>
                        `;
                        
                        comentariosContainer.appendChild(comentarioDiv);
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('comentarios').innerHTML = '<p>Error al cargar los comentarios.</p>';
                });
        }

        function agregarComentario(incidenciaId) {
            const comentario = document.getElementById('nuevo-comentario').value;
            const usuario = JSON.parse(localStorage.getItem('usuario') || 'null');
            
            if (!usuario) {
                alert('Debes iniciar sesión para comentar');
                window.location.href = 'login.html';
                return;
            }
            
            if (!comentario.trim()) {
                alert('Por favor, escribe un comentario');
                return;
            }
            
            const formData = new FormData();
            formData.append('incidencia_id', incidenciaId);
            formData.append('usuario_id', usuario.id);
            formData.append('comentario', comentario);
            
            fetch('guardar_comentario.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('nuevo-comentario').value = '';
                    cargarComentarios(incidenciaId);
                    alert('Comentario publicado correctamente');
                } else {
                    alert('Error al publicar el comentario: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al publicar el comentario');
            });
        }

        function mostrarFormularioCorreccion(incidenciaId) {
            const usuario = JSON.parse(localStorage.getItem('usuario') || 'null');
            
            if (!usuario) {
                alert('Debes iniciar sesión para sugerir correcciones');
                window.location.href = 'login.html';
                return;
            }
            
            // Crear formulario de corrección
            const formulario = `
                <div style="background: #f9f9f9; padding: 15px; border-radius: 8px; margin-top: 15px;">
                    <h4>Sugerir corrección</h4>
                    <div style="margin-bottom: 10px;">
                        <label>Campo a corregir:</label>
                        <select id="campo-correccion" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                            <option value="muertos">Número de muertos</option>
                            <option value="heridos">Número de heridos</option>
                            <option value="perdidas">Pérdidas estimadas</option>
                            <option value="provincia">Provincia</option>
                            <option value="municipio">Municipio</option>
                            <option value="barrio">Barrio</option>
                            <option value="coordenadas">Coordenadas</option>
                        </select>
                    </div>
                    <div style="margin-bottom: 10px;">
                        <label>Valor actual:</label>
                        <input type="text" id="valor-actual" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" readonly>
                    </div>
                    <div style="margin-bottom: 10px;">
                        <label>Nuevo valor sugerido:</label>
                        <input type="text" id="valor-nuevo" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>
                    <div style="display: flex; gap: 10px;">
                        <button class="btn btn-primary" onclick="enviarCorreccion(${incidenciaId})">Enviar corrección</button>
                        <button class="btn btn-outline" onclick="this.parentElement.parentElement.style.display='none'">Cancelar</button>
                    </div>
                </div>
            `;
            
            // Insertar formulario en el modal
            const modalBody = document.querySelector('.modal-body');
            const existingForm = modalBody.querySelector('#formulario-correccion');
            if (existingForm) {
                existingForm.remove();
            }
            
            const div = document.createElement('div');
            div.id = 'formulario-correccion';
            div.innerHTML = formulario;
            modalBody.appendChild(div);
            
            // Configurar evento para cambiar el valor actual según el campo seleccionado
            document.getElementById('campo-correccion').addEventListener('change', function() {
                const campo = this.value;
                let valorActual = '';
                
                switch(campo) {
                    case 'muertos':
                        valorActual = incidenciaActual.muertos;
                        break;
                    case 'heridos':
                        valorActual = incidenciaActual.heridos;
                        break;
                    case 'perdidas':
                        valorActual = incidenciaActual.perdidas;
                        break;
                    case 'provincia':
                        valorActual = incidenciaActual.provincia;
                        break;
                    case 'municipio':
                        valorActual = incidenciaActual.municipio;
                        break;
                    case 'barrio':
                        valorActual = incidenciaActual.barrio || 'No especificado';
                        break;
                    case 'coordenadas':
                        valorActual = incidenciaActual.coordenadas;
                        break;
                }
                
                document.getElementById('valor-actual').value = valorActual;
            });
            
            // Disparar el evento change para cargar el valor inicial
            document.getElementById('campo-correccion').dispatchEvent(new Event('change'));
        }

        function enviarCorreccion(incidenciaId) {
            const campo = document.getElementById('campo-correccion').value;
            const valorActual = document.getElementById('valor-actual').value;
            const valorNuevo = document.getElementById('valor-nuevo').value;
            const usuario = JSON.parse(localStorage.getItem('usuario') || 'null');
            
            if (!valorNuevo.trim()) {
                alert('Por favor, ingresa un valor para la corrección');
                return;
            }
            
            const formData = new FormData();
            formData.append('incidencia_id', incidenciaId);
            formData.append('usuario_id', usuario.id);
            formData.append('campo', campo);
            formData.append('valor_actual', valorActual);
            formData.append('valor_nuevo', valorNuevo);
            
            fetch('guardar_correccion.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Corrección sugerida correctamente. Será revisada por un validador.');
                    document.getElementById('formulario-correccion').style.display = 'none';
                } else {
                    alert('Error al sugerir corrección: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al sugerir corrección');
            });
        }

        // ===== CONFIGURACIÓN DE EVENT LISTENERS =====
        function configurarEventListeners() {
            // Cerrar modal
            document.querySelectorAll('.close-modal').forEach(button => {
                button.addEventListener('click', () => {
                    document.getElementById('incident-modal').style.display = 'none';
                    document.body.style.overflow = 'auto';
                });
            });
            
            // Cerrar modal al hacer clic fuera
            window.addEventListener('click', (event) => {
                if (event.target === document.getElementById('incident-modal')) {
                    document.getElementById('incident-modal').style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
            
            // Botón de reportar incidencia en el hero
            document.getElementById('hero-report-btn').addEventListener('click', function() {
                const usuario = JSON.parse(localStorage.getItem('usuario') || 'null');
                
                if (!usuario) {
                    alert('Debes iniciar sesión para reportar una incidencia');
                    window.location.href = 'login.html';
                    return;
                }
                
                scrollToSection('report-form');
            });
            
            // Envío del formulario de reporte
            document.getElementById('incidence-form').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const usuario = JSON.parse(localStorage.getItem('usuario') || 'null');
                
                if (!usuario) {
                    alert('Debes iniciar sesión para reportar una incidencia');
                    window.location.href = 'login.html';
                    return;
                }
                
                // Mostrar confirmación
                if (confirm('¿Estás seguro de que deseas enviar este reporte?')) {
                    this.submit();
                }
            });
            
            // Filtros de búsqueda
            document.getElementById('apply-filters').addEventListener('click', function() {
                aplicarFiltros();
            });
            
            document.getElementById('clear-filters').addEventListener('click', function() {
                limpiarFiltros();
            });
        }

        function aplicarFiltros() {
            const provincia = document.getElementById('province').value;
            const tipo = document.getElementById('type').value;
            const fechaDesde = document.getElementById('date-from').value;
            const fechaHasta = document.getElementById('date-to').value;
            const search = document.getElementById('search').value;
            
            // Construir URL con parámetros de filtro
            let url = 'obtener_incidencias.php?';
            if (provincia) url += `provincia=${provincia}&`;
            if (tipo) url += `tipo=${tipo}&`;
            if (fechaDesde) url += `fecha_desde=${fechaDesde}&`;
            if (fechaHasta) url += `fecha_hasta=${fechaHasta}&`;
            if (search) url += `busqueda=${encodeURIComponent(search)}&`;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    // Limpiar el mapa
                    limpiarMapa();
                    
                    // Limpiar la lista de incidencias
                    const incidentsContainer = document.getElementById('incidents-container');
                    incidentsContainer.innerHTML = '';
                    
                    if (data.length === 0) {
                        incidentsContainer.innerHTML = '<p>No se encontraron incidencias con los filtros aplicados.</p>';
                        return;
                    }
                    
                    // Procesar cada incidencia
                    data.forEach(incidencia => {
                        // Agregar marcador al mapa
                        agregarMarcador(incidencia);
                        
                        // Agregar tarjeta a la lista
                        agregarTarjetaIncidencia(incidencia);
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al aplicar los filtros');
                });
        }

        function limpiarFiltros() {
            document.getElementById('province').value = '';
            document.getElementById('type').value = '';
            document.getElementById('date-from').value = '';
            document.getElementById('date-to').value = '';
            document.getElementById('search').value = '';
            
            // Recargar incidencias sin filtros
            cargarIncidencias();
        }
    </script>
</body>
</html>