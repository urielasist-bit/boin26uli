<?php
session_start();
if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso · Panel de Administración</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #0f0f13;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }
        /* Fondo con gradiente y partículas sutiles */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 50% 30%, rgba(212, 175, 55, 0.08), transparent 70%);
            pointer-events: none;
        }
        body::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }
        
        .login-card {
            position: relative;
            z-index: 1;
            background: rgba(30, 30, 36, 0.85);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(212, 175, 55, 0.12);
            border-radius: 20px;
            padding: 2.5rem;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.6);
            transition: transform 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-4px);
        }
        
        .login-card .brand {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-card .brand .logo {
            font-size: 2.8rem;
            color: #d4af37;
            display: block;
            margin-bottom: 0.3rem;
            text-shadow: 0 0 40px rgba(212, 175, 55, 0.15);
        }
        .login-card .brand h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #f5f0eb;
            letter-spacing: -0.01em;
        }
        .login-card .brand p {
            font-size: 0.85rem;
            color: #8a8580;
            margin-top: 0.2rem;
        }
        
        .form-group {
            margin-bottom: 1.2rem;
            position: relative;
        }
        .form-group label {
            display: block;
            font-size: 0.7rem;
            font-weight: 500;
            color: #8a8580;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.3rem;
        }
        .input-group {
            position: relative;
        }
        .input-group .icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #5a554f;
            font-size: 0.9rem;
            transition: color 0.3s;
        }
        .input-group input {
            width: 100%;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(212, 175, 55, 0.08);
            color: #f5f0eb;
            border-radius: 10px;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            font-size: 0.9rem;
            transition: all 0.3s;
            font-family: inherit;
        }
        .input-group input:focus {
            outline: none;
            border-color: #d4af37;
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
            background: rgba(255, 255, 255, 0.06);
        }
        .input-group input::placeholder {
            color: #5a554f;
        }
        .input-group .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #5a554f;
            cursor: pointer;
            font-size: 1rem;
            padding: 4px;
            transition: color 0.3s;
        }
        .input-group .toggle-password:hover {
            color: #d4af37;
        }
        
        .btn-login {
            width: 100%;
            background: #d4af37;
            color: #0f0f13;
            border: 1px solid #d4af37;
            padding: 0.75rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s;
            font-family: inherit;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
        }
        .btn-login:hover {
            background: #e8c84a;
            border-color: #e8c84a;
            box-shadow: 0 4px 25px rgba(212, 175, 55, 0.2);
            transform: translateY(-2px);
        }
        .btn-login:active {
            transform: scale(0.98);
        }
        
        .error-message {
            background: rgba(231, 76, 60, 0.12);
            border: 1px solid rgba(231, 76, 60, 0.2);
            color: #e74c3c;
            padding: 0.7rem 1rem;
            border-radius: 10px;
            font-size: 0.8rem;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.65rem;
            color: #5a554f;
            border-top: 1px solid rgba(255,255,255,0.03);
            padding-top: 1.5rem;
        }
        .login-footer .gold {
            color: #d4af37;
        }
        
        @media (max-width: 480px) {
            .login-card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand">
            <span class="logo">◆</span>
            <h1>Panel de Administración</h1>
            <p>Invitación Boda · María &amp; José</p>
        </div>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>
        
        <form action="actions/login.php" method="POST">
            <div class="form-group">
                <label for="username">Usuario</label>
                <div class="input-group">
                    <i class="fas fa-user icon"></i>
                    <input type="text" id="username" name="username" placeholder="admin" required autofocus>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña</label>
                <div class="input-group">
                    <i class="fas fa-lock icon"></i>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                    <button type="button" class="toggle-password" id="togglePassword" aria-label="Mostrar contraseña">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <button type="submit" class="btn-login">
                <i class="fas fa-arrow-right-to-bracket"></i> Iniciar sesión
            </button>
        </form>
        
        <div class="login-footer">
            Usuario por defecto: <span class="gold">admin</span> · Contraseña: <span class="gold">admin123</span>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword')?.addEventListener('click', function() {
            const input = document.getElementById('password');
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye';
            }
        });
    </script>
</body>
</html>