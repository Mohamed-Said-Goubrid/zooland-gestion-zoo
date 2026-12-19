<?php
require_once __DIR__ . '/includes/layout.php';
require_permission('ca_read');
$conn = db_connect();
$mode = getv('mode', 'mensuel');
$caMensuel = db_query_all($conn, "SELECT b.id_boutique, b.nom_boutique,
                                        TO_CHAR(c.date_, 'YYYY-MM') AS periode,
                                        SUM(c.montant) AS total
                                 FROM Boutique b
                                 JOIN Chiffre_affaire c ON c.id_boutique = b.id_boutique
                                 GROUP BY b.id_boutique, b.nom_boutique, TO_CHAR(c.date_, 'YYYY-MM')
                                 ORDER BY b.id_boutique, periode");
$caAnnuel = db_query_all($conn, "SELECT b.id_boutique, b.nom_boutique,
                                       TO_CHAR(c.date_, 'YYYY') AS periode,
                                       SUM(c.montant) AS total
                                FROM Boutique b
                                JOIN Chiffre_affaire c ON c.id_boutique = b.id_boutique
                                GROUP BY b.id_boutique, b.nom_boutique, TO_CHAR(c.date_, 'YYYY')
                                ORDER BY b.id_boutique, periode");
$boutiques = db_query_all($conn, "SELECT id_boutique, nom_boutique FROM Boutique ORDER BY nom_boutique");
db_close($conn);
$rows = ($mode === 'annuel') ? $caAnnuel : $caMensuel;
render_header('Chiffre d\'affaires');
?>
<div class="card">
    <h2>Chiffre d'affaires des boutiques</h2>
    <form method="get" action="boutique_ca.php">
        <div class="form-grid">
            <div>
                <label>Vue</label>
                <select name="mode">
                    <option value="mensuel" <?php echo $mode === 'mensuel' ? 'selected' : ''; ?>>Mensuel</option>
                    <option value="annuel" <?php echo $mode === 'annuel' ? 'selected' : ''; ?>>Annuel</option>
                </select>
            </div>
        </div>
        <p class="actions" style="margin-top:16px;">
            <button type="submit">Afficher</button>
            <?php if (!empty(current_user()['permissions']['ca_write'])): ?>
                <a class="btn ok" href="ca_form.php">Saisir un CA journalier</a>
            <?php endif; ?>
        </p>
    </form>
</div>
<div class="card">
    <table>
        <tr><th>ID boutique</th><th>Nom boutique</th><th>Période</th><th>Total</th></tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?php echo e($row['ID_BOUTIQUE']); ?></td>
                <td><?php echo e($row['NOM_BOUTIQUE']); ?></td>
                <td><?php echo e($row['PERIODE']); ?></td>
                <td><?php echo e($row['TOTAL']); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="4">Aucune donnée.</td></tr><?php endif; ?>
    </table>
</div>
<?php render_footer(); ?>
