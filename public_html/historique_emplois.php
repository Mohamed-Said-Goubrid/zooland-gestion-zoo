<?php
require_once __DIR__ . '/includes/layout.php';
require_permission('reports');
$conn = db_connect();
$rows = db_query_all($conn, "SELECT p.id_personnel, p.nom_pers, p.prenom_pers, f.type AS fonction,
                                     o.date_debut, o.date_fin
                              FROM Personnels p
                              JOIN Occupe o ON p.id_personnel = o.id_personnel
                              JOIN Fonction f ON f.id_fonct = o.id_fonct
                              ORDER BY p.id_personnel, o.date_debut");
db_close($conn);
render_header('Historique des emplois');
?>
<div class="card">
    <h2>Historique des emplois</h2>
    <table>
        <tr><th>Personnel</th><th>Nom</th><th>Prénom</th><th>Fonction</th><th>Date début</th><th>Date fin</th></tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?php echo e($row['ID_PERSONNEL']); ?></td>
                <td><?php echo e($row['NOM_PERS']); ?></td>
                <td><?php echo e($row['PRENOM_PERS']); ?></td>
                <td><?php echo e($row['FONCTION']); ?></td>
                <td><?php echo e(current_date_fr($row['DATE_DEBUT'])); ?></td>
                <td><?php echo e(current_date_fr($row['DATE_FIN'])); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="6">Aucune donnée.</td></tr><?php endif; ?>
    </table>
</div>
<?php render_footer(); ?>
