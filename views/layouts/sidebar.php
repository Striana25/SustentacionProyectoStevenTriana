<div class="sidebar">
    <div class="sidebar-brand">InvenTech</div>
    <div class="user-info">
        <p class="user-name"><?php echo $_SESSION['user']['nombre']; ?></p>
        <span class="badge-role"><?php echo $_SESSION['user']['rol']; ?></span>
    </div>
    <ul class="sidebar-menu">
        <li><a href="index.php?c=dashboard&a=index">📊 Dashboard</a></li>
        <li><a href="index.php?c=producto&a=index">📦 Stock & Productos</a></li>
        <li><a href="index.php?c=movimiento&a=index">🔄 Registrar Movimiento</a></li>
        <?php if($_SESSION['user']['rol'] == 'Administrador'): ?>
            <li class="<?php echo ($_GET['c'] ?? '') == 'usuario' ? 'active' : ''; ?>"><a href="index.php?c=usuario&a=index">👤 Usuarios</a></li>
            <li><a href="index.php?c=proveedor&a=index">🏢 Proveedores</a></li>
            <li class="<?php echo ($_GET['c'] ?? '') == 'auditoria' ? 'active' : ''; ?>"><a href="index.php?c=auditoria&a=index">📜 Auditoría</a></li>
        <?php endif; ?>
        <li class="logout-item"><a href="index.php?c=auth&a=logout">🚪 Cerrar Sesión</a></li>
    </ul>
</div>