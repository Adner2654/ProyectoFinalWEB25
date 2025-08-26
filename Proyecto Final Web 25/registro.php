<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - ReporterRD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
        }
        
        .register-header {
            background-color: var(--primary);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .register-header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .register-header p {
            font-size: 14px;
            opacity: 0.8;
        }
        
        .register-form {
            padding: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .btn-primary {
            background-color: var(--secondary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-google {
            background-color: #db4437;
            color: white;
            margin-bottom: 10px;
        }
        
        .btn-office {
            background-color: #0078d7;
            color: white;
            margin-bottom: 15px;
        }
        
        .separator {
            text-align: center;
            margin: 15px 0;
            position: relative;
        }
        
        .separator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background-color: #ddd;
            z-index: 1;
        }
        
        .separator span {
            background-color: white;
            padding: 0 10px;
            position: relative;
            z-index: 2;
            color: #777;
        }
        
        .register-links {
            text-align: center;
            margin-top: 15px;
        }
        
        .register-links a {
            color: var(--secondary);
            text-decoration: none;
            font-size: 14px;
        }
        
        .register-links a:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            display: none;
        }
        
        .alert-error {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }
        
        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
        }
        
        .terms {
            font-size: 12px;
            color: #777;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1><i class="fas fa-map-marked-alt"></i> ReporterRD</h1>
            <p>Crea tu cuenta para comenzar a reportar incidencias</p>
        </div>
        
        <div class="register-form">
            <div id="alertBox" class="alert"></div>
            
            <button class="btn btn-google" onclick="registerWithGoogle()">
                <i class="fab fa-google"></i> Registrarse con Google
            </button>
            
            <button class="btn btn-office" onclick="registerWithOffice()">
                <i class="fab fa-microsoft"></i> Registrarse con Office 365
            </button>
            
            <div class="separator">
                <span>O regístrate con tu email</span>
            </div>
            
            <form id="registerForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        <input type="text" id="nombre" name="nombre" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="apellido">Apellido</label>
                        <input type="text" id="apellido" name="apellido" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirmar contraseña</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="telefono">Teléfono (opcional)</label>
                    <input type="tel" id="telefono" name="telefono">
                </div>
                
                <button type="submit" class="btn btn-primary">Crear Cuenta</button>
            </form>
            
            <div class="terms">
                Al registrarte, aceptas nuestros <a href="#">Términos de Servicio</a> y <a href="#">Política de Privacidad</a>.
            </div>
            
            <div class="register-links">
                <a href="login.html">¿Ya tienes cuenta? Inicia sesión</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const nombre = document.getElementById('nombre').value;
            const apellido = document.getElementById('apellido').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const alertBox = document.getElementById('alertBox');
            
            // Validaciones
            if (password !== confirmPassword) {
                alertBox.className = 'alert alert-error';
                alertBox.innerHTML = 'Las contraseñas no coinciden';
                alertBox.style.display = 'block';
                return;
            }
            
            if (password.length < 6) {
                alertBox.className = 'alert alert-error';
                alertBox.innerHTML = 'La contraseña debe tener al menos 6 caracteres';
                alertBox.style.display = 'block';
                return;
            }
            
            // Simular registro
            simularRegistro(nombre, apellido, email, password);
        });
        
        function simularRegistro(nombre, apellido, email, password) {
            const alertBox = document.getElementById('alertBox');
            
            // En una implementación real, esto se conectaría al backend
            // Simulamos una respuesta del servidor
            setTimeout(() => {
                // Datos de usuario de ejemplo
                const usuario = {
                    id: Math.floor(Math.random() * 1000) + 1,
                    nombre: `${nombre} ${apellido}`,
                    email: email,
                    rol: 'reportero',
                    fecha_registro: new Date().toISOString().split('T')[0]
                };
                
                // Guardar usuario en localStorage
                localStorage.setItem('usuario', JSON.stringify(usuario));
                
                alertBox.className = 'alert alert-success';
                alertBox.innerHTML = 'Cuenta creada exitosamente. Redirigiendo...';
                alertBox.style.display = 'block';
                
                // Redirigir a la página principal
                setTimeout(() => {
                    window.location.href = 'index.html';
                }, 1500);
            }, 1000);
        }
        
        function registerWithGoogle() {
            alert('Registro con Google (simulado)');
            // En una implementación real, esto redirigiría a la autenticación de Google
        }
        
        function registerWithOffice() {
            alert('Registro con Office 365 (simulado)');
            // En una implementación real, esto redirigiría a la autenticación de Office 365
        }
    </script>
</body>
</html>