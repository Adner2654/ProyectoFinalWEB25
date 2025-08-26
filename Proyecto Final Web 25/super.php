        .charts {
            grid-template-columns: 1fr;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        table {
            min-width: 600px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-content">
            <div class="logo">
                <i class="fas fa-map-marked-alt"></i>
                <h1>ReporterRD - Panel de Validación</h1>
            </div>
            <div class="user-menu">
                <div class="user-info">
                    <div class="user-name">María Rodríguez</div>
                    <div class="user-role">Validador</div>
                </div>
                <button class="btn btn-outline" onclick="cerrarSesion()">Cerrar Sesión</button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Dashboard -->
            <div class="dashboard">
                <div class="dashboard-card">
                    <i class="fas fa-exclamation-circle" style="color: var(--warning);"></i>
                    <h3 id="pending-count">0</h3>
                    <p>Reportes Pendientes</p>
                </div>
                <div class="dashboard-card">
                    <i class="fas fa-check-circle" style="color: var(--success);"></i>
                    <h3 id="validated-count">0</h3>
                    <p>Reportes Validados</p>
                </div>
                <div class="dashboard-card">
                    <i class="fas fa-times-circle" style="color: var(--danger);"></i>
                    <h3 id="rejected-count">0</h3>
                    <p>Reportes Rechazados</p>
                </div>
                <div class="dashboard-card">
                    <i class="fas fa-chart-line" style="color: var(--secondary);"></i>
                    <h3 id="total-count">0</h3>
                    <p>Total de Reportes</p>
                </div>
            </div>

            <!-- Tabs -->
            <div class="tabs">
                <div class="tab active" data-tab="reports">Reportes Pendientes</div>
                <div class="tab" data-tab="corrections">Correcciones Pendientes</div>
                <div class="tab" data-tab="stats">Estadísticas</div>
                <div class="tab" data-tab="catalog">Catálogos</div>
            </div>

            <!-- Tab Content: Reports -->
            <div class="tab-content active" id="reports-tab">
                <div class="table-container">
                    <table id="reports-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Fecha</th>
                                <th>Ubicación</th>
                                <th>Tipos</th>
                                <th>Reportado por</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Los reportes se cargarán dinámicamente -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Content: Corrections -->
            <div class="tab-content" id="corrections-tab">
                <div class="table-container">
                    <table id="corrections-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Incidencia</th>
                                <th>Campo</th>
                                <th>Valor Actual</th>
                                <th>Valor Sugerido</th>
                                <th>Sugerido por</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Las correcciones se cargarán dinámicamente -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab Content: Statistics -->
            <div class="tab-content" id="stats-tab">
                <div class="charts">
                    <div class="chart-container">
                        <div class="chart-title">Incidencias por Tipo</div>
                        <div class="chart" id="chart-types">
                            <canvas id="types-chart"></canvas>
                        </div>
                    </div>
                    <div class="chart-container">
                        <div class="chart-title">Incidencias por Provincia</div>
                        <div class="chart" id="chart-provinces">
                            <canvas id="provinces-chart"></canvas>
                        </div>
                    </div>
                </div>
                
                <div class="charts">
                    <div class="chart-container">
                        <div class="chart-title">Tendencia Mensual</div>
                        <div class="chart" id="chart-trend">
                            <canvas id="trend-chart"></canvas>
                        </div>
                    </div>
                    <div class="chart-container">
                        <div class="chart-title">Estadísticas de Daños</div>
                        <div class="chart" id="chart-damages">
                            <canvas id="damages-chart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Content: Catalog -->
            <div class="tab-content" id="catalog-tab">
                <div class="tabs">
                    <div class="tab active" data-subtab="provinces">Provincias</div>
                    <div class="tab" data-subtab="municipalities">Municipios</div>
                    <div class="tab" data-subtab="types">Tipos de Incidencia</div>
                </div>

                <!-- Provincias -->
                <div class="subtab-content active" id="provinces-subtab">
                    <div style="padding: 15px; display: flex; justify-content: space-between; align-items: center;">
                        <h3>Provincias</h3>
                        <button class="btn btn-primary" onclick="showAddProvinceForm()">Agregar Provincia</button>
                    </div>
                    <div class="table-container">
                        <table id="provinces-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Municipios</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Las provincias se cargarán dinámicamente -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Municipios -->
                <div class="subtab-content" id="municipalities-subtab">
                    <div style="padding: 15px; display: flex; justify-content: space-between; align-items: center;">
                        <h3>Municipios</h3>
                        <button class="btn btn-primary" onclick="showAddMunicipalityForm()">Agregar Municipio</button>
                    </div>
                    <div class="table-container">
                        <table id="municipalities-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Provincia</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Los municipios se cargarán dinámicamente -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tipos de Incidencia -->
                <div class="subtab-content" id="types-subtab">
                    <div style="padding: 15px; display: flex; justify-content: space-between; align-items: center;">
                        <h3>Tipos de Incidencia</h3>
                        <button class="btn btn-primary" onclick="showAddTypeForm()">Agregar Tipo</button>
                    </div>
                    <div class="table-container">
                        <table id="types-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Icono</th>
                                    <th>Color</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Los tipos se cargarán dinámicamente -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal para detalles de incidencia -->
    <div class="modal" id="incident-modal">
        <div class="modal-content" style="max-width: 1000px;">
            <div class="modal-header">
                <h3>Detalles de la Incidencia</h3>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body" id="incident-details">
                <!-- Los detalles se cargarán dinámicamente -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline close-modal">Cerrar</button>
                <button class="btn btn-success" id="validate-btn">Validar</button>
                <button class="btn btn-danger" id="reject-btn">Rechazar</button>
            </div>
        </div>
    </div>

    <!-- Modal para formularios de catálogo -->
    <div class="modal" id="catalog-modal">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3 id="catalog-modal-title">Agregar Elemento</h3>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body" id="catalog-form">
                <!-- El formulario se cargará dinámicamente -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline close-modal">Cancelar</button>
                <button class="btn btn-primary" id="save-catalog-btn">Guardar</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // ===== CONFIGURACIÓN INICIAL =====
        document.addEventListener('DOMContentLoaded', function() {
            verificarAutenticacion();
            cargarEstadisticas();
            cargarReportesPendientes();
            configurarEventListeners();
        });

        // ===== FUNCIONES DE AUTENTICACIÓN =====
        function verificarAutenticacion() {
            const usuario = JSON.parse(localStorage.getItem('usuario') || 'null');
            
            if (!usuario || (usuario.rol !== 'admin' && usuario.rol !== 'validador')) {
                alert('No tienes permisos para acceder a esta página');
                window.location.href = 'index.html';
                return;
            }
            
            document.getElementById('user-name').textContent = usuario.nombre;
            document.getElementById('user-role').textContent = usuario.rol;
        }

        function cerrarSesion() {
            localStorage.removeItem('usuario');
            window.location.href = 'index.html';
        }

        // ===== FUNCIONES DE CARGA DE DATOS =====
        function cargarEstadisticas() {
            fetch('obtener_estadisticas.php')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('pending-count').textContent = data.pendientes || 0;
                    document.getElementById('validated-count').textContent = data.validados || 0;
                    document.getElementById('rejected-count').textContent = data.rechazados || 0;
                    document.getElementById('total-count').textContent = data.totales || 0;
                })
                .catch(error => {
                    console.error('Error al cargar estadísticas:', error);
                });
        }

        function cargarReportesPendientes() {
            fetch('obtener_reportes_pendientes.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.querySelector('#reports-table tbody');
                    tbody.innerHTML = '';
                    
                    if (data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="8" style="text-align: center;">No hay reportes pendientes</td></tr>';
                        return;
                    }
                    
                    data.forEach(reporte => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>#${reporte.id}</td>
                            <td>${reporte.titulo}</td>
                            <td>${new Date(reporte.fecha).toLocaleDateString()}</td>
                            <td>${reporte.provincia}</td>
                            <td>${reporte.tipos}</td>
                            <td>${reporte.usuario_nombre}</td>
                            <td><span class="badge badge-pending">Pendiente</span></td>
                            <td class="actions">
                                <button class="btn btn-primary btn-sm" onclick="verDetallesReporte(${reporte.id})">Ver</button>
                                <button class="btn btn-success btn-sm" onclick="validarReporte(${reporte.id})">Validar</button>
                                <button class="btn btn-danger btn-sm" onclick="rechazarReporte(${reporte.id})">Rechazar</button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });
                })
                .catch(error => {
                    console.error('Error al cargar reportes:', error);
                });
        }

        function cargarCorreccionesPendientes() {
            fetch('obtener_correcciones_pendientes.php')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.querySelector('#corrections-table tbody');
                    tbody.innerHTML = '';
                    
                    if (data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="8" style="text-align: center;">No hay correcciones pendientes</td></tr>';
                        return;
                    }
                    
                    data.forEach(correccion => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>#${correccion.id}</td>
                            <td>#${correccion.incidencia_id} - ${correccion.titulo_incidencia}</td>
                            <td>${correccion.campo}</td>
                            <td>${correccion.valor_actual}</td>
                            <td>${correccion.valor_nuevo}</td>
                            <td>${correccion.usuario_nombre}</td>
                            <td><span class="badge badge-pending">Pendiente</span></td>
                            <td class="actions">
                                <button class="btn btn-primary btn-sm" onclick="verDetallesCorreccion(${correccion.id})">Ver</button>
                                <button class="btn btn-success btn-sm" onclick="aprobarCorreccion(${correccion.id})">Aprobar</button>
                                <button class="btn btn-danger btn-sm" onclick="rechazarCorreccion(${correccion.id})">Rechazar</button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });
                })
                .catch(error => {
                    console.error('Error al cargar correcciones:', error);
                });
        }

        // ===== FUNCIONES DE GESTIÓN DE REPORTES =====
        function verDetallesReporte(id) {
            fetch(`obtener_incidencia.php?id=${id}`)
                .then(response => response.json())
                .then(incidencia => {
                    const modalBody = document.getElementById('incident-details');
                    modalBody.innerHTML = `
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div>
                                <h4>Información Básica</h4>
                                <p><strong>Título:</strong> ${incidencia.titulo}</p>
                                <p><strong>Fecha:</strong> ${new Date(incidencia.fecha).toLocaleString()}</p>
                                <p><strong>Ubicación:</strong> ${incidencia.provincia}, ${incidencia.municipio}</p>
                                <p><strong>Tipos:</strong> ${incidencia.tipos}</p>
                            </div>
                            <div>
                                <h4>Estadísticas</h4>
                                <p><strong>Muertos:</strong> ${incidencia.muertos}</p>
                                <p><strong>Heridos:</strong> ${incidencia.heridos}</p>
                                <p><strong>Pérdidas:</strong> RD$ ${incidencia.perdidas}</p>
                                <p><strong>Reportado por:</strong> ${incidencia.usuario_nombre}</p>
                            </div>
                        </div>
                        <div style="margin-top: 20px;">
                            <h4>Descripción</h4>
                            <p>${incidencia.descripcion}</p>
                        </div>
                        ${incidencia.foto ? `
                        <div style="margin-top: 20px;">
                            <h4>Foto</h4>
                            <img src="${incidencia.foto}" style="max-width: 100%; height: auto; border-radius: 8px;">
                        </div>
                        ` : ''}
                    `;
                    
                    // Configurar botones de acción
                    document.getElementById('validate-btn').onclick = () => validarReporte(incidencia.id);
                    document.getElementById('reject-btn').onclick = () => rechazarReporte(incidencia.id);
                    
                    // Mostrar modal
                    document.getElementById('incident-modal').style.display = 'block';
                })
                .catch(error => {
                    console.error('Error al cargar detalles:', error);
                    alert('Error al cargar los detalles de la incidencia');
                });
        }

        function validarReporte(id) {
            if (confirm('¿Estás seguro de que deseas validar este reporte?')) {
                fetch('validar_reporte.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        id: id,
                        accion: 'validar'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Reporte validado correctamente');
                        document.getElementById('incident-modal').style.display = 'none';
                        cargarReportesPendientes();
                        cargarEstadisticas();
                    } else {
                        alert('Error al validar el reporte: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al validar el reporte');
                });
            }
        }

        function rechazarReporte(id) {
            const motivo = prompt('Ingrese el motivo del rechazo:');
            if (motivo === null) return;
            
            if (!motivo.trim()) {
                alert('Debe ingresar un motivo para rechazar el reporte');
                return;
            }
            
            fetch('validar_reporte.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id: id,
                    accion: 'rechazar',
                    motivo: motivo
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Reporte rechazado correctamente');
                    document.getElementById('incident-modal').style.display = 'none';
                    cargarReportesPendientes();
                    cargarEstadisticas();
                } else {
                    alert('Error al rechazar el reporte: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al rechazar el reporte');
            });
        }

        // ===== FUNCIONES DE GESTIÓN DE CORRECCIONES =====
        function verDetallesCorreccion(id) {
            // Implementar vista de detalles de corrección
            alert('Funcionalidad de ver detalles de corrección en desarrollo');
        }

        function aprobarCorreccion(id) {
            if (confirm('¿Estás seguro de que deseas aprobar esta corrección?')) {
                fetch('gestionar_correccion.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        id: id,
                        accion: 'aprobar'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Corrección aprobada correctamente');
                        cargarCorreccionesPendientes();
                    } else {
                        alert('Error al aprobar la corrección: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al aprobar la corrección');
                });
            }
        }

        function rechazarCorreccion(id) {
            const motivo = prompt('Ingrese el motivo del rechazo:');
            if (motivo === null) return;
            
            fetch('gestionar_correccion.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id: id,
                    accion: 'rechazar',
                    motivo: motivo
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Corrección rechazada correctamente');
                    cargarCorreccionesPendientes();
                } else {
                    alert('Error al rechazar la corrección: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al rechazar la corrección');
            });
        }

        // ===== FUNCIONES DE GESTIÓN DE CATÁLOGOS =====
        function showAddProvinceForm() {
            document.getElementById('catalog-modal-title').textContent = 'Agregar Provincia';
            document.getElementById('catalog-form').innerHTML = `
                <div class="form-group">
                    <label for="province-name">Nombre de la provincia</label>
                    <input type="text" id="province-name" class="form-control" required>
                </div>
            `;
            
            document.getElementById('save-catalog-btn').onclick = () => guardarProvincia();
            document.getElementById('catalog-modal').style.display = 'block';
        }

        function guardarProvincia() {
            const nombre = document.getElementById('province-name').value;
            
            if (!nombre.trim()) {
                alert('El nombre de la provincia es requerido');
                return;
            }
            
            fetch('gestionar_catalogo.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    tipo: 'provincia',
                    accion: 'crear',
                    nombre: nombre
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Provincia agregada correctamente');
                    document.getElementById('catalog-modal').style.display = 'none';
                    cargarCatalogoProvincias();
                } else {
                    alert('Error al agregar la provincia: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al agregar la provincia');
            });
        }

        function cargarCatalogoProvincias() {
            fetch('obtener_catalogo.php?tipo=provincias')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.querySelector('#provinces-table tbody');
                    tbody.innerHTML = '';
                    
                    data.forEach(provincia => {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${provincia.id}</td>
                            <td>${provincia.nombre}</td>
                            <td>${provincia.municipios_count || 0}</td>
                            <td><span class="badge ${provincia.activo ? 'badge-validated' : 'badge-rejected'}">${provincia.activo ? 'Activo' : 'Inactivo'}</span></td>
                            <td class="actions">
                                <button class="btn btn-primary btn-sm" onclick="editarProvincia(${provincia.id})">Editar</button>
                                <button class="btn btn-danger btn-sm" onclick="${provincia.activo ? 'desactivarProvincia' : 'activarProvincia'}(${provincia.id})">${provincia.activo ? 'Desactivar' : 'Activar'}</button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });
                })
                .catch(error => {
                    console.error('Error al cargar provincias:', error);
                });
        }

        // ===== CONFIGURACIÓN DE EVENT LISTENERS =====
        function configurarEventListeners() {
            // Tabs principales
            document.querySelectorAll('.tab').forEach(tab => {
                tab.addEventListener('click', () => {
                    const tabName = tab.getAttribute('data-tab');
                    
                    // Desactivar todas las pestañas
                    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
                    
                    // Activar la pestaña seleccionada
                    tab.classList.add('active');
                    document.getElementById(`${tabName}-tab`).classList.add('active');
                    
                    // Cargar contenido según la pestaña
                    switch(tabName) {
                        case 'reports':
                            cargarReportesPendientes();
                            break;
                        case 'corrections':
                            cargarCorreccionesPendientes();
                            break;
                        case 'stats':
                            cargarEstadisticasAvanzadas();
                            break;
                        case 'catalog':
                            cargarCatalogoProvincias();
                            break;
                    }
                });
            });
            
            // Tabs secundarios (catálogos)
            document.querySelectorAll('[data-subtab]').forEach(tab => {
                tab.addEventListener('click', () => {
                    const subtabName = tab.getAttribute('data-subtab');
                    
                    // Desactivar todos los subtabs
                    document.querySelectorAll('[data-subtab]').forEach(t => t.classList.remove('active'));
                    document.querySelectorAll('.subtab-content').forEach(c => c.classList.remove('active'));
                    
                    // Activar el subtab seleccionado
                    tab.classList.add('active');
                    document.getElementById(`${subtabName}-subtab`).classList.add('active');
                    
                    // Cargar contenido según el subtab
                    switch(subtabName) {
                        case 'provinces':
                            cargarCatalogoProvincias();
                            break;
                        case 'municipalities':
                            cargarCatalogoMunicipios();
                            break;
                        case 'types':
                            cargarCatalogoTipos();
                            break;
                    }
                });
            });
            
            // Cerrar modales
            document.querySelectorAll('.close-modal').forEach(button => {
                button.addEventListener('click', () => {
                    document.querySelectorAll('.modal').forEach(modal => {
                        modal.style.display = 'none';
                    });
                });
            });
        }

        // ===== FUNCIONES AUXILIARES =====
        function cargarEstadisticasAvanzadas() {
            // Implementar carga de estadísticas avanzadas y gráficos
            console.log('Cargando estadísticas avanzadas...');
        }

        function cargarCatalogoMunicipios() {
            // Implementar carga de municipios
            console.log('Cargando municipios...');
        }

        function cargarCatalogoTipos() {
            // Implementar carga de tipos de incidencia
            console.log('Cargando tipos de incidencia...');
        }
    </script>
</body>
</html>