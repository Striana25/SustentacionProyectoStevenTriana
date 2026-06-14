<?php include 'layouts/header.php'; ?>
<div class="dashboard-container">
    <?php include 'layouts/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="content-header" style="margin-bottom: 20px;">
            <h2>📝 Editar Producto: <?php echo htmlspecialchars($producto['NombreProducto']); ?></h2>
            <p style="color: #64748b;">Modifica los campos necesarios para actualizar el catálogo.</p>
        </div>

        <div class="form-container" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); max-width: 700px;">
            <form action="index.php" method="POST">
                <input type="hidden" name="c" value="producto">
                <input type="hidden" name="a" value="actualizar">
                <input type="hidden" name="id_producto" value="<?php echo $producto['ID_Producto']; ?>">

                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <div style="flex: 2;">
                        <label style="display:block; margin-bottom: 5px; font-weight: bold; font-size: 14px;">Nombre del Producto</label>
                        <input type="text" name="nombre_producto" value="<?php echo htmlspecialchars($producto['NombreProducto']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display:block; margin-bottom: 5px; font-weight: bold; font-size: 14px;">Código / SKU</label>
                        <input type="text" name="sku" value="<?php echo htmlspecialchars($producto['SKU']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                    </div>
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom: 5px; font-weight: bold; font-size: 14px;">Descripción</label>
                    <textarea name="descripcion" rows="2" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;"><?php echo htmlspecialchars($producto['Descripcion']); ?></textarea>
                </div>

                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <div style="flex: 1;">
                        <label style="display:block; margin-bottom: 5px; font-weight: bold; font-size: 14px;">Precio Compra ($)</label>
                        <input type="number" step="0.01" name="precio_compra" value="<?php echo $producto['PrecioCompra']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display:block; margin-bottom: 5px; font-weight: bold; font-size: 14px;">Precio Venta ($)</label>
                        <input type="number" step="0.01" name="precio_venta" value="<?php echo $producto['PrecioVenta']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                    </div>
                    <div style="flex: 1;">
                        <label style="display:block; margin-bottom: 5px; font-weight: bold; font-size: 14px;">Unidad de Medida</label>
                        <select name="unidad_medida" style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px;">
                            <option value="Unidades" <?php echo ($producto['UnidadMedida'] == 'Unidades') ? 'selected' : ''; ?>>Unidades</option>
                            <option value="Cajas" <?php echo ($producto['UnidadMedida'] == 'Cajas') ? 'selected' : ''; ?>>Cajas</option>
                            <option value="Metros" <?php echo ($producto['UnidadMedida'] == 'Metros') ? 'selected' : ''; ?>>Metros</option>
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 15px; max-width: 50%;">
                    <label style="display:block; margin-bottom: 5px; font-weight: bold; font-size: 14px;">Stock Mínimo (Alerta)</label>
                    <input type="number" name="stock_minimo" value="<?php echo $producto['StockMinimo']; ?>" min="1" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display:block; margin-bottom: 5px; font-weight: bold; font-size: 14px;">Proveedor Aliado</label>
                    <select name="id_proveedor" required style="width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 4px;">
                        <?php foreach($proveedores as $prov): ?>
                            <option value="<?php echo $prov['ID_Proveedor']; ?>" <?php echo ($producto['ID_Proveedor'] == $prov['ID_Proveedor']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($prov['NombreProveedor']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: flex; gap: 10px;">
                    <a href="index.php?c=producto&a=index" style="flex: 1; text-align: center; background: #94a3b8; color: white; padding: 12px; border-radius: 4px; text-decoration: none; font-weight: bold;">Cancelar</a>
                    <button type="submit" style="flex: 2; background: #f59e0b; color: white; padding: 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 15px;">🔄 Actualizar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include 'layouts/footer.php'; ?>