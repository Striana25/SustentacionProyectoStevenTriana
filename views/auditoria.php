<?php include 'layouts/header.php'; ?>
<div class="dashboard-container">
    <?php include 'layouts/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="content-header" style="margin-bottom: 20px;">
            <h2>📜 Historial de Auditoría y Movimientos</h2>
            <p style="color: #64748b;">Registro cronológico de entradas, salidas y modificaciones en el inventario.</p>
        </div>

        <div class="table-container" style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); overflow-x: auto;">
            <h3 style="margin-top:0; margin-bottom:15px; font-size:16px; color:#1e293b;">📋 Registro de Actividades</h3>
            
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 2px solid #e2e8f0; color: #475569; background: #f8fafc;">
                        <th style="padding: 12px 10px;">ID Mov.</th>
                        <th style="padding: 12px 10px;">Fecha / Hora</th>
                        <th style="padding: 12px 10px;">Usuario</th>
                        <th style="padding: 12px 10px;">Tipo Acción</th>
                        <th style="padding: 12px 10px; text-align: center;">Cantidad</th>
                        <th style="padding: 12px 10px;">Descripción / Concepto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($auditorias)): ?>
                        <?php foreach($auditorias as $audit): ?>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 10px;"><?php echo $audit['ID_Movimiento'] ?? $audit['id_movimiento']; ?></td>
                                <td style="padding: 12px 10px; color: #64748b;">
                                    <?php echo $audit['FechaMovimiento'] ?? $audit['fecha'] ?? $audit['Fecha'] ?? 'N/A'; ?>
                                </td>
                                <td style="padding: 12px 10px;">
                                    <strong><?php echo htmlspecialchars($audit['NombreUsuario'] ?? $audit['usuario'] ?? 'Sistema / Admin'); ?></strong>
                                </td>
                                <td style="padding: 12px 10px;">
                                    <?php 
                                    $tipo = strtolower($audit['TipoMovimiento'] ?? $audit['tipo'] ?? '');
                                    if(strpos($tipo, 'entrada') !== false || strpos($tipo, 'ingreso') !== false) {
                                        echo '<span style="padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; background: #dcfce7; color: #15803d;">📥 ENTRADA</span>';
                                    } else if(strpos($tipo, 'salida') !== false || strpos($tipo, 'egreso') !== false) {
                                        echo '<span style="padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; background: #fee2e2; color: #b91c1c;">📤 SALIDA</span>';
                                    } else {
                                        echo '<span style="padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; background: #f1f5f9; color: #475569;">⚙️ MODIFICACIÓN</span>';
                                    }
                                    ?>
                                </td>
                                <td style="padding: 12px 10px; font-weight: bold; text-align: center;">
                                    <?php echo $audit['Cantidad'] ?? $audit['cantidad'] ?? '0'; ?>
                                </td>
                                <td style="padding: 12px 10px; color: #475569;">
                                    <?php echo htmlspecialchars($audit['Notas'] ?? $audit['Motivo'] ?? 'Sin descripción'); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: #94a3b8;">No se han registrado movimientos de auditoría aún.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include 'layouts/footer.php'; ?>