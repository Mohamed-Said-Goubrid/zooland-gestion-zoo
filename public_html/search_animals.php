<?php
require_once __DIR__ . '/includes/layout.php';
require_permission('animals_read');

$conn = db_connect();
$nom = getv('nom');
$espece = getv('espece');
$regime = getv('regime');
$enclos = getv('enclos');

$sql = "SELECT a.id_animal, a.nom_an, a.date_naiss, a.regime_alimen, a.poids,
               e.nom_usuel AS espece, a.id_enclos, a.id_personnel_occup,
               z.type AS nom_zone,
               CASE WHEN EXISTS (SELECT 1 FROM Parraine pr WHERE pr.id_animal = a.id_animal) THEN 'Oui' ELSE 'Non' END AS parraine,
               NVL(LISTAGG(pa.type_particular, ', ') WITHIN GROUP (ORDER BY pa.type_particular),
                   'Aucune particularité renseignée') AS particularites
        FROM Animal a
        JOIN Espece e ON e.id_esp = a.id_esp
        JOIN Enclos en ON en.id_enclos = a.id_enclos
        JOIN zone z ON z.id_zone = en.id_zone
        LEFT JOIN possede po ON po.id_enclos = en.id_enclos
        LEFT JOIN Particularites pa ON pa.id_particu = po.id_particu
        WHERE 1=1";
$binds = [];

if ($nom !== '') {
    $sql .= " AND UPPER(a.nom_an) LIKE UPPER(:nom)";
    $binds[':nom'] = '%' . $nom . '%';
}
if ($espece !== '') {
    $sql .= " AND UPPER(e.nom_usuel) LIKE UPPER(:espece)";
    $binds[':espece'] = '%' . $espece . '%';
}
if ($regime !== '') {
    $sql .= " AND UPPER(a.regime_alimen) LIKE UPPER(:regime)";
    $binds[':regime'] = '%' . $regime . '%';
}
if ($enclos !== '') {
    $sql .= " AND UPPER(a.id_enclos) LIKE UPPER(:enclos)";
    $binds[':enclos'] = '%' . $enclos . '%';
}
$sql .= " GROUP BY a.id_animal, a.nom_an, a.date_naiss, a.regime_alimen, a.poids,
                 e.nom_usuel, a.id_enclos, a.id_personnel_occup, z.type
          ORDER BY a.nom_an";

$rows = db_query_all($conn, $sql, $binds);
db_close($conn);

render_header('Recherche animaux');
?>
<div class="card">
    <h2>Moteur de recherche des animaux</h2>
    <form method="get" action="search_animals.php">
        <div class="form-grid">
            <div>
                <label>Nom</label>
                <input type="text" name="nom" value="<?php echo e($nom); ?>">
            </div>
            <div>
                <label>Espèce</label>
                <input type="text" name="espece" value="<?php echo e($espece); ?>">
            </div>
            <div>
                <label>Régime</label>
                <input type="text" name="regime" value="<?php echo e($regime); ?>">
            </div>
            <div>
                <label>Enclos</label>
                <input type="text" name="enclos" value="<?php echo e($enclos); ?>">
            </div>
        </div>
        <p class="actions" style="margin-top:16px;">
            <button type="submit">Rechercher</button>
            <?php if (!empty(current_user()['permissions']['animals_write'])): ?>
                <a class="btn ok" href="animal_form.php">Ajouter un animal</a>
            <?php endif; ?>
        </p>
    </form>
</div>

<div class="card">
    <h3>Résultats (<?php echo count($rows); ?>)</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th><th>Nom</th><th>Espèce</th><th>Régime</th><th>Poids</th><th>Zone</th><th>Enclos</th><th>Particularités</th><th>Parrainé</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?php echo e($row['ID_ANIMAL']); ?></td>
                <td><?php echo e($row['NOM_AN']); ?></td>
                <td><?php echo e($row['ESPECE']); ?></td>
                <td><?php echo e($row['REGIME_ALIMEN']); ?></td>
                <td><?php echo e($row['POIDS']); ?></td>
                <td><?php echo e($row['NOM_ZONE']); ?></td>
                <td><?php echo e($row['ID_ENCLOS']); ?></td>
                <td><?php echo e($row['PARTICULARITES']); ?></td>
                <td><?php echo e($row['PARRAINE']); ?></td>
                <td class="actions">
                    <a class="btn secondary" href="animal_detail.php?id=<?php echo urlencode($row['ID_ANIMAL']); ?>">Détail</a>
                    <?php if (!empty(current_user()['permissions']['animals_write'])): ?>
                        <a class="btn" href="animal_form.php?id=<?php echo urlencode($row['ID_ANIMAL']); ?>">Modifier</a>
                        <a class="btn danger" href="animal_delete.php?id=<?php echo urlencode($row['ID_ANIMAL']); ?>" onclick="return confirm('Supprimer cet animal ?');">Supprimer</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?>
            <tr><td colspan="10">Aucun résultat.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php render_footer(); ?>
