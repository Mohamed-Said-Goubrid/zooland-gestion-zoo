<?php
require_once __DIR__ . '/includes/layout.php';

require_login();
$user = current_user();
$perm = $user['permissions'];

if (empty($perm['repairs_read'])) {
    flash('error', 'Accès refusé.');
    redirect('dashboard.php');
}

$conn = db_connect();

$reparations = db_query_all(
    $conn,
    "SELECT
        r.id_repara,
        TO_CHAR(r.date_reparat, 'DD/MM/YYYY') AS date_reparat,
        r.nature_reparat,
        e.id_enclos,
        z.type AS nom_zone,
        o.id_organisme,
        o.adresse,
        p.nom_pers,
        p.prenom_pers
     FROM Reparation r
     JOIN Enclos e
       ON r.id_enclos = e.id_enclos
     JOIN zone z
       ON e.id_zone = z.id_zone
     LEFT JOIN Organisme_externe o
       ON r.id_organisme = o.id_organisme
     LEFT JOIN Personnels p
       ON r.id_personnel = p.id_personnel
     ORDER BY r.date_reparat DESC"
);

db_close($conn);

render_header('Réparations');
?>


<div class="card">
    <h2>Réparations des enclos</h2>
    <p class="small">Cette page affiche les réparations, leur nature, l’enclos concerné, la zone et l’intervenant.</p>
    <?php if (!empty($perm['repairs_write'])): ?>
        <p class="actions" style="margin-top:16px;">
            <a class="btn" href="reparations_form.php">Ajouter une réparation</a>
        </p>
    <?php endif; ?>
</div>

<div class="card">
    <table>
        <tr>
            <th>ID réparation</th>
            <th>Date</th>
            <th>Nature</th>
            <th>Enclos</th>
            <th>Zone</th>
            <th>Organisme externe</th>
            <th>Personnel du zoo</th>
        </tr>

        <?php foreach ($reparations as $r): ?>
            <tr>
                <td><?php echo e($r['ID_REPARA']); ?></td>
                <td><?php echo e($r['DATE_REPARAT']); ?></td>
                <td><?php echo e($r['NATURE_REPARAT']); ?></td>
                <td><?php echo e($r['ID_ENCLOS']); ?></td>
                <td><?php echo e($r['NOM_ZONE']); ?></td>
                <td>
                    <?php
                    if (!empty($r['ID_ORGANISME'])) {
                        echo e($r['ID_ORGANISME'] . ' - ' . $r['ADRESSE']);
                    } else {
                        echo 'Aucun';
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if (!empty($r['NOM_PERS'])) {
                        echo e($r['NOM_PERS'] . ' ' . $r['PRENOM_PERS']);
                    } else {
                        echo 'Aucun';
                    }
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php render_footer(); ?>
