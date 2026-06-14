<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>InvenTech - Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-body">
    <div class="login-card">
        <h2>InvenTech Login</h2>
        <form action="index.php?c=auth&a=procesar" method="POST">
            <div class="form-group">
                <label>Usuario</label>
                <input type="text" name="usuario" required placeholder="Ingrese usuario">
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" required placeholder="Ingrese contraseña">
            </div>
            <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
        </form>

        <div class="test-users">
            <h4>💡 Usuarios de Prueba (Haz clic para copiar):</h4>
            <p onclick="fill('admin', 'admin123')"><strong>Admin:</strong> admin / admin123 (Acceso Total)</p>
            <p onclick="fill('almacen', 'almacen123')"><strong>Almacenista:</strong> almacen / almacen123 (Operativo)</p>
        </div>
    </div>
    <script>
        function fill(u, p) {
            document.getElementsByName('usuario')[0].value = u;
            document.getElementsByName('password')[0].value = p;
        }
    </script>
</body>
</html>