<?php
require_once __DIR__ . '/includes/layout.php';
require_permission('staff_read');

$conn = db_connect();
$mot = getv('mot');
$sql = "SELECT p.id_personnel, p.nom_pers, p.prenom_pers, p.salaire, p.date_entr,
               LISTAGG(f.type, ', ') WITHIN GROUP (ORDER BY f.type) AS fonctions
        FROM Personnels p
        LEFT JOIN Occupe o ON o.id_personnel = p.id_personnel
        LEFT JOIN Fonction f ON f.id_fonct = o.id_fonct
        WHERE 1=1";
$binds = [];
if ($mot !== '') {
    $sql .= " AND (UPPER(p.nom_pers) LIKE UPPER(:mot) OR UPPER(p.prenom_pers) LIKE UPPER(:mot) OR UPPER(p.id_personnel) LIKE UPPER(:mot))";
    $binds[':mot'] = '%' . $mot . '%';
}
$sql .= " GROUP BY p.id_personnel, p.nom_pers, p.prenom_pers, p.salaire, p.date_entr ORDER BY p.nom_pers";
$rows = db_query_all($conn, $sql, $binds);
db_close($conn);
render_header('Recherche personnels');
?>
<div class="card">
    <h2>Recherche personnels</h2>
    <form method="get" action="search_personnel.php">
        <div class="form-grid">
            <div>
                <label>Nom, prénom ou identifiant</label>
                <input type="text" name="mot" value="<?php echo e($mot); ?>">
            </div>
        </div>
        <p style="margin-top:16px;"><button type="submit">Rechercher</button></p>
    </form>
</div>
<div class="card">
    <table>
        <tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Date entrée</th><th>Salaire</th><th>Fonctions</th></tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?php echo e($row['ID_PERSONNEL']); ?></td>
                <td><?php echo e($row['NOM_PERS']); ?></td>
                <td><?php echo e($row['PRENOM_PERS']); ?></td>
                <td><?php echo e(current_date_fr($row['DATE_ENTR'])); ?></td>
                <td><?php echo e($row['SALAIRE']); ?></td>
                <td><?php echo e($row['FONCTIONS']); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="6">Aucun résultat.</td></tr><?php endif; ?>
    </table>
</div>
<?php render_footer(); ?>
