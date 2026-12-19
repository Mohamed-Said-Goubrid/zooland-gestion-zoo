<?php
require_once __DIR__ . '/includes/layout.php';
$conn = db_connect();
$mot = getv('mot');
$zone = getv('zone');
$sql = "SELECT a.id_animal, a.nom_an, e.nom_usuel, z.type AS nom_zone, en.id_enclos,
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
if ($mot !== '') {
    $sql .= " AND (LOWER(a.nom_an) LIKE :mot OR LOWER(e.nom_usuel) LIKE :mot)";
    $binds[':mot'] = '%' . mb_strtolower($mot) . '%';
}
if ($zone !== '') {
    $sql .= " AND z.id_zone = :zone";
    $binds[':zone'] = $zone;
}
$sql .= " GROUP BY a.id_animal, a.nom_an, e.nom_usuel, z.type, en.id_enclos
          ORDER BY z.type, a.nom_an";
$rows = db_query_all($conn, $sql, $binds);
$zones = db_query_all($conn, "SELECT id_zone, type FROM zone ORDER BY type");
db_close($conn);
render_header('Animaux visiteurs');
?>
<div class="card">
    <h2>Consultation des animaux</h2>
    <form method="get" action="public_animals.php">
        <div class="form-grid">
            <div>
                <label>Mot-clé</label>
                <input type="text" name="mot" value="<?php echo e($mot); ?>" placeholder="Nom animal ou espèce">
            </div>
            <div>
                <label>Zone</label>
                <select name="zone">
                    <option value="">Toutes les zones</option>
                    <?php foreach ($zones as $z): ?>
                        <option value="<?php echo e($z['ID_ZONE']); ?>" <?php if ($zone === $z['ID_ZONE']) echo 'selected'; ?>><?php echo e($z['TYPE']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <p style="margin-top:16px;"><button type="submit">Rechercher</button></p>
    </form>
</div>
<div class="card">
    <table>
        <tr><th>ID animal</th><th>Nom</th><th>Espèce</th><th>Zone</th><th>Enclos</th><th>Particularités</th><th>Parrainé</th></tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?php echo e($row['ID_ANIMAL']); ?></td>
                <td><?php echo e($row['NOM_AN']); ?></td>
                <td><?php echo e($row['NOM_USUEL']); ?></td>
                <td><?php echo e($row['NOM_ZONE']); ?></td>
                <td><?php echo e($row['ID_ENCLOS']); ?></td>
                <td><?php echo e($row['PARTICULARITES']); ?></td>
                <td><?php echo e($row['PARRAINE']); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="7">Aucun animal trouvé.</td></tr><?php endif; ?>
    </table>
</div>
<?php render_footer(); ?>
