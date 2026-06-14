<?php include 'layouts/header.php'; ?>
<div class="dashboard-container">
    <?php include 'layouts/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="content-header">
            <h2>Gestión y Consulta de Inventario</h2>
            <?php if($_SESSION['user']['rol'] == 'Administrador'): ?>
                <!--<button class="btn btn-success">+ Nuevo Producto</button>-->
                <a href="index.php?c=producto&a=crear" class="btn btn-success">➕ Nuevo Producto</a>
            <?php endif; ?>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Producto</th>
                    <th>Precio Venta</th>
                    <th>Stock Actual</th>
                    <th>Estado / Alerta</th>
                    <?php if($_SESSION['user']['rol'] == 'Administrador'): ?><th>Acciones</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach($productos as $p): ?>
                <tr>
                    <td><strong><?php echo $p['SKU']; ?></strong></td>
                    <td><?php echo $p['NombreProducto']; ?></td>
                    <td>$<?php echo number_format($p['PrecioVenta'], 2); ?></td>
                    <td>
                        <?php if($p['StockActual'] < 5): ?>
                            <span class="badge-danger"><?php echo $p['StockActual']; ?></span>
                        <?php else: ?>
                            <?php echo $p['StockActual']; ?>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($p['StockActual'] <= $p['StockMinimo']): ?>
                            <span class="tag-low">BAJO INVENTARIO</span>
                        <?php else: ?>
                            <span class="tag-ok">Óptimo</span>
                        <?php endif; ?>
                    </td>
                    <?php if($_SESSION['user']['rol'] == 'Administrador'): ?>
                    <td>
                        <a href="index.php?c=producto&a=editar&id=<?php echo $p['ID_Producto']; ?>" class="btn btn-warning btn-sm" title="Editar">📝</a>
                        <a href="index.php?c=producto&a=eliminar&id=<?php echo $p['ID_Producto']; ?>" class="btn btn-danger btn-sm" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este producto?');">🗑️</a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if(isset($_GET['status'])): ?>
    <div id="toast" class="toast id-<?php echo $_GET['status']; ?>">
        <?php echo htmlspecialchars($_GET['msg']); ?>
    </div>
<?php endif; ?>

<?php include 'layouts/footer.php'; ?>