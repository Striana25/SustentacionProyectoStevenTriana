<?php include 'layouts/header.php'; ?>
<div class="dashboard-container">
    <?php include 'layouts/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="content-header">
            <h2>🔄 Registrar Movimiento de Inventario</h2>
        </div>

        <div class="form-container" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); max-width: 600px;">
            
            <form action="index.php" method="POST">
                
                <input type="hidden" name="c" value="movimiento">
                <input type="hidden" name="a" value="guardar">
                
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom: 5px; font-weight: bold;">Seleccionar Producto</label>
                    <select name="id_producto" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px;">
                        <option value="">-- Seleccione un producto --</option>
                        <?php foreach($productos as $p): ?>
                            <option value="<?php echo $p['ID_Producto']; ?>">
                                <?php echo $p['NombreProducto']; ?> (SKU: <?php echo $p['SKU']; ?>) - Stock Actual: <?php echo $p['StockActual']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom: 5px; font-weight: bold;">Tipo de Movimiento</label>
                    <select name="tipo_movimiento" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px;">
                        <option value="Entrada">📥 Entrada (Ingreso de unidades)</option>
                        <option value="Salida">📤 Salida (Egreso de unidades)</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom: 5px; font-weight: bold;">Cantidad</label>
                    <input type="number" name="cantidad" min="1" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom: 5px; font-weight: bold;">Motivo</label>
                    <select name="motivo" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px;">
                        <option value="Compra">Compra de mercancía</option>
                        <option value="Venta">Venta / Despacho</option>
                        <option value="Devolución">Devolución de proveedor/cliente</option>
                        <option value="Ajuste">Ajuste de inventario (Auditoría)</option>
                        <option value="Dañado">Producto defectuoso / Avería</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="display:block; margin-bottom: 5px; font-weight: bold;">Notas / Observaciones</label>
                    <textarea name="notas" rows="3" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;" placeholder="Detalles adicionales del movimiento..."></textarea>
                </div>

                <button type="submit" class="btn btn-success" style="width: 100%; padding: 12px; font-size: 16px;">
                    💾 Guardar y Actualizar Stock
                </button>
            </form>
        </div>
    </div>
</div>
<?php include 'layouts/footer.php'; ?>