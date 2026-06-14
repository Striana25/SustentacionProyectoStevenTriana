<?php include 'layouts/header.php'; ?>
<div class="dashboard-container">
    <?php include 'layouts/sidebar.php'; ?>
    
    <div class="main-content">
        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div style="position: absolute; top: 20px; right: 20px; background: #10b981; color: white; padding: 12px 25px; border-radius: 4px; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.1); z-index: 1000;">
                ✅ <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>

        <div class="content-header" style="margin-bottom: 25px;">
            <h2>🏢 Gestión de Proveedores</h2>
            <p style="color: #64748b;">Administra las empresas aliadas y la información de contacto para el abastecimiento.</p>
        </div>

        <div style="display: flex; gap: 25px; flex-wrap: wrap;">
            
            <div style="flex: 1; min-width: 320px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); height: fit-content;">
                <h3 style="margin-bottom: 15px; color: #1e293b; font-size: 16px;">➕ Añadir Nuevo Proveedor</h3>
                
                <form action="index.php" method="POST">
                    <input type="hidden" name="c" value="proveedor">
                    <input type="hidden" name="a" value="guardar">

                    <div style="margin-bottom: 12px;">
                        <label style="display:block; margin-bottom: 4px; font-weight: 500; font-size: 14px;">Nombre de la Empresa</label>
                        <input type="text" name="nombre_proveedor" required style="width:100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 12px;">
                        <label style="display:block; margin-bottom: 4px; font-weight: 500; font-size: 14px;">Nombre del Contacto</label>
                        <input type="text" name="contacto_nombre" required style="width:100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 12px;">
                        <label style="display:block; margin-bottom: 4px; font-weight: 500; font-size: 14px;">Teléfono / Celular</label>
                        <input type="text" name="telefono" required style="width:100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 12px;">
                        <label style="display:block; margin-bottom: 4px; font-weight: 500; font-size: 14px;">Correo Electrónico</label>
                        <input type="email" name="email" required style="width:100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 12px;">
                        <label style="display:block; margin-bottom: 4px; font-weight: 500; font-size: 14px;">Dirección Física</label>
                        <input type="text" name="direccion" required style="width:100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label style="display:block; margin-bottom: 4px; font-weight: 500; font-size: 14px;">Notas Adicionales</label>
                        <textarea name="notas" rows="2" style="width:100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; resize: vertical;"></textarea>
                    </div>

                    <button type="submit" style="width:100%; background: #2563eb; color:white; padding: 10px; border:none; border-radius:4px; font-weight:bold; cursor:pointer;">
                        💾 Registrar Proveedor
                    </button>
                </form>
            </div>

            <div style="flex: 2; min-width: 500px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                <h3 style="margin-bottom: 15px; color: #1e293b; font-size: 16px;">📋 Proveedores Aliados</h3>
                
                <table style="width:100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                            <th style="padding: 10px; color: #64748b; font-size: 14px;">Empresa</th>
                            <th style="padding: 10px; color: #64748b; font-size: 14px;">Contacto</th>
                            <th style="padding: 10px; color: #64748b; font-size: 14px;">Teléfono</th>
                            <th style="padding: 10px; color: #64748b; font-size: 14px;">Email</th>
                            <th style="padding: 10px; color: #64748b; font-size: 14px;">Ciudad/Dir.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($proveedores) > 0): ?>
                            <?php foreach($proveedores as $prov): ?>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td style="padding: 10px; font-weight: bold; color: #1e293b; font-size: 14px;"><?php echo htmlspecialchars($prov['NombreProveedor']); ?></td>
                                    <td style="padding: 10px; font-size: 14px; color: #334155;">👤 <?php echo htmlspecialchars($prov['ContactoNombre']); ?></td>
                                    <td style="padding: 10px; font-size: 14px; color: #475569;"><?php echo htmlspecialchars($prov['Telefono']); ?></td>
                                    <td style="padding: 10px; font-size: 13px; color: #2563eb;"><?php echo htmlspecialchars($prov['Email']); ?></td>
                                    <td style="padding: 10px; font-size: 13px; color: #64748b;"><?php echo htmlspecialchars($prov['Direccion']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="padding: 20px; text-align: center; color: #94a3b8;">No hay proveedores registrados todavía.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
<?php include 'layouts/footer.php'; ?>