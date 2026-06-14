<?php include 'layouts/header.php'; ?>
<div class="dashboard-container">
    <?php include 'layouts/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="content-header" style="margin-bottom: 20px;">
            <h2>👤 Gestión de Usuarios del Sistema</h2>
            <p style="color: #64748b;">Administra las credenciales, roles y permisos de acceso a InvenTech.</p>
        </div>

        <div style="display: flex; gap: 20px; align-items: flex-start;">
            
            <div class="form-container" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); flex: 1;">
                <h3 style="margin-top:0; margin-bottom:15px; font-size:16px; color:#1e293b;">➕ Añadir Nuevo Usuario</h3>
                
                <form action="index.php?c=usuario&a=guardar" method="POST">
                    
                    <div style="margin-bottom: 12px;">
                        <label style="display:block; margin-bottom: 4px; font-weight: bold; font-size: 13px;">Nombre de Usuario / Login</label>
                        <input type="text" name="NombreUsuario" required placeholder="Ej: steven.qa" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 12px;">
                        <label style="display:block; margin-bottom: 4px; font-weight: bold; font-size: 13px;">Contraseña</label>
                        <input type="password" name="Password" required placeholder="••••••••" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 12px;">
                        <label style="display:block; margin-bottom: 4px; font-weight: bold; font-size: 13px;">Rol Asignado</label>
                        <select name="Rol" required style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;">
                            <option value="Administrador">Administrador</option>
                            <option value="Operario">Operario</option>
                            <option value="Almacenista">Almacenista</option>
                        </select>
                    </div>

                    <button type="submit" style="width: 100%; background: #2563eb; color: white; padding: 10px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; margin-top: 10px;">💾 Registrar Usuario</button>
                </form>
            </div>

            <div class="table-container" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); flex: 2; overflow-x: auto;">
                <h3 style="margin-top:0; margin-bottom:15px; font-size:16px; color:#1e293b;">📋 Personal Registrado</h3>
                
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                    <thead>
                        <tr style="border-bottom: 2px solid #e2e8f0; color: #475569;">
                            <th style="padding: 10px 5px;">ID</th>
                            <th style="padding: 10px 5px;">Nombre</th>
                            <th style="padding: 10px 5px;">Rol</th>
                            <th style="padding: 10px 5px;">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($usuarios)): ?>
                            <?php foreach($usuarios as $u): ?>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td style="padding: 10px 5px;"><?php echo $u['ID_Usuario'] ?? $u['id_usuario']; ?></td>    
                                    <td style="padding: 10px 5px;"><strong><?php echo htmlspecialchars($u['nombre'] ?? $u['Nombre'] ?? $u['NombreUsuario']); ?></strong></td>
                                    <td style="padding: 10px 5px;"><span style="padding: 2px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; background: <?php echo (strtolower($u['Rol'] ?? $u['rol']) == 'administrador') ? '#dbeafe; color: #1e40af;' : '#fef3c7; color: #92400e;'; ?>"><?php echo $u['Rol'] ?? $u['rol']; ?></span></td>
                                    <td style="padding: 10px 5px;"><span style="color: #16a34a; font-weight: bold;">🟢 <?php echo $u['estado'] ?? $u['Estado'] ?? 'Activo'; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 20px; color: #94a3b8;">No hay usuarios registrados en el sistema.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php if(isset($_GET['status'])): ?>
    <div style="position: fixed; top: 20px; right: 20px; background: #10b981; color: white; padding: 15px 25px; border-radius: 6px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); font-weight: bold; z-index: 999;">
        <?php echo htmlspecialchars($_GET['msg']); ?>
    </div>
<?php endif; ?>

<?php include 'layouts/footer.php'; ?>