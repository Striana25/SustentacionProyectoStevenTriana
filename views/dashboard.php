<?php include 'layouts/header.php'; ?>
<div class="dashboard-container">
    <?php include 'layouts/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="content-header">
            <h2>📊 Panel de Control General - InvenTech</h2>
            <p style="color: #64748b; margin-top: 5px;">Resumen e indicadores en tiempo real del estado de la bodega.</p>
        </div>

        <div class="kpi-container" style="display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap;">
            
            <div class="card" style="flex: 1; min-width: 220px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-left: 5px solid #3b82f6;">
                <span style="font-size: 14px; color: #64748b; font-weight: bold; text-transform: uppercase;">Items en Catálogo</span>
                <h3 style="font-size: 32px; margin: 10px 0 0 0; color: #1e293b;"><?php echo $totalProductos; ?></h3>
                <p style="font-size: 12px; color: #94a3b8; margin-top: 5px;">Productos registrados activos</p>
            </div>

            <div class="card" style="flex: 1; min-width: 220px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-left: 5px solid #10b981;">
                <span style="font-size: 14px; color: #64748b; font-weight: bold; text-transform: uppercase;">Stock Total Físico</span>
                <h3 style="font-size: 32px; margin: 10px 0 0 0; color: #1e293b;"><?php echo !empty($totalUnidades) ? $totalUnidades : 0; ?></h3>
                <p style="font-size: 12px; color: #94a3b8; margin-top: 5px;">Unidades totales en estanterías</p>
            </div>

            <div class="card" style="flex: 1; min-width: 220px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-left: 5px solid #ef4444; background-color: <?php echo $productosCriticos > 0 ? '#fef2f2' : 'white'; ?>;">
                <span style="font-size: 14px; color: #ef4444; font-weight: bold; text-transform: uppercase;">Alertas Críticas</span>
                <h3 style="font-size: 32px; margin: 10px 0 0 0; color: #b91c1c;"><?php echo $productosCriticos; ?></h3>
                <p style="font-size: 12px; color: #dc2626; font-weight: 500; margin-top: 5px;">
                    <?php echo $productosCriticos > 0 ? '⚠️ Requiere orden de compra urgente' : '✅ Todo el inventario bajo control'; ?>
                </p>
            </div>
        </div>

        <div class="recent-activity" style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
            <h3 style="margin-bottom: 15px; color: #1e293b; font-size: 18px; display: flex; align-items: center; gap: 8px;">
                ⏱️ Últimos Movimientos Procesados (Auditoría)
            </h3>
            
            <table class="table" style="width:100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 12px; color: #64748b;">Fecha/Hora</th>
                        <th style="padding: 12px; color: #64748b;">Producto</th>
                        <th style="padding: 12px; color: #64748b;">Tipo</th>
                        <th style="padding: 12px; color: #64748b;">Cant.</th>
                        <th style="padding: 12px; color: #64748b;">Motivo</th>
                        <th style="padding: 12px; color: #64748b;">Usuario</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($movimientosRecientes) > 0): ?>
                        <?php foreach($movimientosRecientes as $m): ?>
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px; font-size: 14px; color: #334155;"><?php echo $m['FechaMovimiento']; ?></td>
                                <td style="padding: 12px; font-size: 14px; font-weight: bold; color: #1e293b;"><?php echo $m['NombreProducto']; ?></td>
                                <td style="padding: 12px;">
                                    <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; background: <?php echo $m['TipoMovimiento'] === 'Entrada' ? '#dcfce7; color: #15803d;' : '#fee2e2; color: #b91c1c;'; ?>">
                                        <?php echo $m['TipoMovimiento'] === 'Entrada' ? '📥 Entrada' : '📤 Salida'; ?>
                                    </span>
                                </td>
                                <td style="padding: 12px; font-size: 14px; font-weight: bold;"><?php echo $m['Cantidad']; ?></td>
                                <td style="padding: 12px; font-size: 14px; color: #475569;"><?php echo $m['Motivo']; ?></td>
                                <td style="padding: 12px; font-size: 13px; color: #64748b;">👤 <?php echo $m['NombreUsuario']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="padding: 20px; text-align: center; color: #94a3b8;">No se registran movimientos en la bitácora aún.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include 'layouts/footer.php'; ?>