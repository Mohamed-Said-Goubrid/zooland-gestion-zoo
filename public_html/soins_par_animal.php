<?php
require_once __DIR__ . '/includes/layout.php';
require_permission('care_read');

$conn = db_connect();
$idAnimal = getv('id_animal');
$showActor = current_user_can('care_actor_read');

$careSql = "SELECT a.id_animal,
                   a.nom_an,
                   s.id_soin,
                   s.nature_soin,
                   s.dose_js,
                   s.date_soin,
                   a.id_personnel_occup AS id_soigneur_attitre,
                   NVL(r.id_personnel_remplacant, a.id_personnel_occup) AS id_soigneur_effectif,
                   p.nom_pers,
                   p.prenom_pers
            FROM Animal a
            JOIN soin s ON s.id_animal = a.id_animal
            LEFT JOIN remplacer_soigneur r
                   ON r.id_personnel_remplace = a.id_personnel_occup
                  AND r.date_rempl = s.date_soin
            LEFT JOIN Personnels p
                   ON p.id_personnel = NVL(r.id_personnel_remplacant, a.id_personnel_occup)
            WHERE 1=1";
$foodSql = "SELECT a.id_animal,
                   a.nom_an,
                   n.id_nourr,
                   n.dose_journ,
                   n.date_nour
            FROM Animal a
            JOIN Nourriture n ON n.id_animal = a.id_animal
            WHERE 1=1";
$binds = [];
if ($idAnimal !== '') {
    $careSql .= " AND a.id_animal = :id";
    $foodSql .= " AND a.id_animal = :id";
    $binds[':id'] = $idAnimal;
}
$careSql .= " ORDER BY a.id_animal, s.date_soin DESC";
$foodSql .= " ORDER BY a.id_animal, n.date_nour DESC";

$careRows = db_query_all($conn, $careSql, $binds);
$foodRows = db_query_all($conn, $foodSql, $binds);
db_close($conn);

render_header('Soins et nourriture');
?>
<div class="card">
    <h2>Soins et nourriture par animal</h2>
    <form method="get" action="soins_par_animal.php">
        <div class="form-grid">
            <div>
                <label>ID animal</label>
                <input type="text" name="id_animal" value="<?php echo e($idAnimal); ?>">
            </div>
        </div>
        <p class="actions" style="margin-top:16px;">
            <button type="submit">Filtrer</button>
            <?php if (current_user_can('care_write')): ?>
                <a class="btn secondary" href="soin_form.php<?php echo $idAnimal !== '' ? '?id_animal=' . urlencode($idAnimal) : ''; ?>">Ajouter un soin</a>
                <a class="btn secondary" href="nourriture_form.php<?php echo $idAnimal !== '' ? '?id_animal=' . urlencode($idAnimal) : ''; ?>">Ajouter une nourriture</a>
            <?php endif; ?>
        </p>
    </form>
    
</div>

<div class="grid">
    <div class="card">
        <h3>Soins</h3>
        <table>
            <tr>
                <th>Animal</th><th>Nom animal</th><th>ID soin</th><th>Nature</th><th>Dose</th><th>Date</th>
                <?php if ($showActor): ?>
                    <th>ID soigneur effectif</th><th>Nom</th><th>Prénom</th>
                <?php endif; ?>
            </tr>
            <?php foreach ($careRows as $row): ?>
                <tr>
                    <td><?php echo e($row['ID_ANIMAL']); ?></td>
                    <td><?php echo e($row['NOM_AN']); ?></td>
                    <td><?php echo e($row['ID_SOIN']); ?></td>
                    <td><?php echo e($row['NATURE_SOIN']); ?></td>
                    <td><?php echo e($row['DOSE_JS']); ?></td>
                    <td><?php echo e(current_date_fr($row['DATE_SOIN'])); ?></td>
                    <?php if ($showActor): ?>
                        <td><?php echo e($row['ID_SOIGNEUR_EFFECTIF']); ?></td>
                        <td><?php echo e($row['NOM_PERS']); ?></td>
                        <td><?php echo e($row['PRENOM_PERS']); ?></td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (!$careRows): ?><tr><td colspan="<?php echo $showActor ? '9' : '6'; ?>">Aucun soin enregistré.</td></tr><?php endif; ?>
        </table>
    </div>

    <div class="card">
        <h3>Nourriture</h3>
        <table>
            <tr><th>Animal</th><th>Nom animal</th><th>ID nourriture</th><th>Dose journalière</th><th>Date</th></tr>
            <?php foreach ($foodRows as $row): ?>
                <tr>
                    <td><?php echo e($row['ID_ANIMAL']); ?></td>
                    <td><?php echo e($row['NOM_AN']); ?></td>
                    <td><?php echo e($row['ID_NOURR']); ?></td>
                    <td><?php echo e($row['DOSE_JOURN']); ?></td>
                    <td><?php echo e(current_date_fr($row['DATE_NOUR'])); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$foodRows): ?><tr><td colspan="5">Aucune nourriture enregistrée.</td></tr><?php endif; ?>
        </table>
    </div>
</div>
<?php render_footer(); ?>
