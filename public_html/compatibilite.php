<?php
require_once __DIR__ . '/includes/layout.php';
require_permission('reports');
$conn = db_connect();
$aucune = db_query_all($conn, "SELECT e.id_esp, e.nom_usuel
                              FROM Espece e
                              WHERE NOT EXISTS (SELECT 1 FROM Cohabiter c WHERE c.id_esp = e.id_esp OR c.id_esp_1 = e.id_esp)
                              ORDER BY e.nom_usuel");
$toutes = db_query_all($conn, "SELECT e.id_esp, e.nom_usuel
                              FROM Espece e
                              WHERE (
                                  SELECT COUNT(DISTINCT CASE WHEN c.id_esp = e.id_esp THEN c.id_esp_1 ELSE c.id_esp END)
                                  FROM Cohabiter c
                                  WHERE c.id_esp = e.id_esp OR c.id_esp_1 = e.id_esp
                              ) = (SELECT COUNT(*) - 1 FROM Espece)
                              ORDER BY e.nom_usuel");
$relations = db_query_all($conn, "SELECT e1.nom_usuel AS espece1, e2.nom_usuel AS espece2
                                  FROM Cohabiter c
                                  JOIN Espece e1 ON e1.id_esp = c.id_esp
                                  JOIN Espece e2 ON e2.id_esp = c.id_esp_1
                                  ORDER BY e1.nom_usuel, e2.nom_usuel");
db_close($conn);
render_header('Compatibilité espèces');
?>
<div class="grid">
    <div class="card">
        <h2>Espèces ne supportant aucune autre</h2>
        <ul>
            <?php foreach ($aucune as $row): ?>
                <li><?php echo e($row['ID_ESP'] . ' - ' . $row['NOM_USUEL']); ?></li>
            <?php endforeach; ?>
            <?php if (!$aucune): ?><li>Aucune espèce trouvée.</li><?php endif; ?>
        </ul>
    </div>
    <div class="card">
        <h2>Espèces compatibles avec toutes</h2>
        <ul>
            <?php foreach ($toutes as $row): ?>
                <li><?php echo e($row['ID_ESP'] . ' - ' . $row['NOM_USUEL']); ?></li>
            <?php endforeach; ?>
            <?php if (!$toutes): ?><li>Aucune espèce trouvée.</li><?php endif; ?>
        </ul>
    </div>
</div>
<div class="card">
    <h3>Toutes les compatibilités enregistrées</h3>
    <table>
        <tr><th>Espèce 1</th><th>Espèce 2</th></tr>
        <?php foreach ($relations as $row): ?>
            <tr><td><?php echo e($row['ESPECE1']); ?></td><td><?php echo e($row['ESPECE2']); ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$relations): ?><tr><td colspan="2">Aucune relation.</td></tr><?php endif; ?>
    </table>
</div>
<?php render_footer(); ?>
