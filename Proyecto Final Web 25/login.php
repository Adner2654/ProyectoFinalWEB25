<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - ReporterRD</title>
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
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            overflow: hidden;
        }
        
        .login-header {
            background-color: var(--primary);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .login-header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .login-header p {
            font-size: 14px;
            opacity: 0.8;
        }
        
        .login-form {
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
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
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
        
        .login-links {
            text-align: center;
            margin-top: 15px;
        }
        
        .login-links a {
            color: var(--secondary);
            text-decoration: none;
            font-size: 14px;
        }
        
        .login-links a:hover {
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
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-map-marked-alt"></i> ReporterRD</h1>
            <p>Inicia sesión en tu cuenta</p>
        </div>
        
        <div class="login-form">
            <div id="alertBox" class="alert"></div>
            
            <button class="btn btn-google" onclick="loginWithGoogle()">
                <i class="fab fa-google"></i> Iniciar con Google
            </button>
            
            <button class="btn btn-office" onclick="loginWithOffice()">
                <i class="fab fa-microsoft"></i> Iniciar con Office 365
            </button>
            
            <div class="separator">
                <span>O inicia con tu email</span>
            </div>
            
            <form id="loginForm">
                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
            </form>
            
            <div class="login-links">
                <a href="registro.html">¿No tienes cuenta? Regístrate</a><br>
                <a href="recuperar.html">¿Olvidaste tu contraseña?</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const alertBox = document.getElementById('alertBox');
            
            // Validar campos
            if (!email || !password) {
                alertBox.className = 'alert alert-error';
                alertBox.innerHTML = 'Por favor, completa todos los campos';
                alertBox.style.display = 'block';
                return;
            }
            
            // Simular inicio de sesión
            simularLogin(email, password);
        });
        
        function simularLogin(email, password) {
            const alertBox = document.getElementById('alertBox');
            
            // En una implementación real, esto se conectaría al backend
            // Simulamos una respuesta del servidor
            setTimeout(() => {
                // Datos de usuario de ejemplo
                const usuario = {
                    id: 1,
                    nombre: 'Juan Pérez',
                    email: email,
                    rol: 'reportero',
                    fecha_registro: '2023-01-15'
                };
                
                // Guardar usuario en localStorage
                localStorage.setItem('usuario', JSON.stringify(usuario));
                
                alertBox.className = 'alert alert-success';
                alertBox.innerHTML = 'Inicio de sesión exitoso. Redirigiendo...';
                alertBox.style.display = 'block';
                
                // Redirigir a la página principal
                setTimeout(() => {
                    window.location.href = 'index.html';
                }, 1500);
            }, 1000);
        }
        
        function loginWithGoogle() {
            alert('Inicio de sesión con Google (simulado)');
            // En una implementación real, esto redirigiría a la autenticación de Google
        }
        
        function loginWithOffice() {
            alert('Inicio de sesión con Office 365 (simulado)');
            // En una implementación real, esto redirigiría a la autenticación de Office 365
        }
    </script>
</body>
</html>