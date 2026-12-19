<?php
require_once __DIR__ . '/includes/layout.php';
require_permission('ca_write');
$conn = db_connect();
$boutiques = db_query_all($conn, "SELECT id_boutique, nom_boutique FROM Boutique ORDER BY nom_boutique");

if (is_post()) {
    $idBoutique = post('id_boutique');
    $date = post('date_');
    $montant = post('montant');

    if (!valid_id($idBoutique) || !valid_amount($montant) || $date === '') {
        db_close($conn);
        flash('error', 'Veuillez corriger le formulaire.');
        redirect('ca_form.php');
    }

    db_execute($conn, "MERGE INTO Chiffre_affaire c
                      USING (SELECT :id_boutique AS id_boutique, TO_DATE(:date_, 'YYYY-MM-DD') AS date_, :montant AS montant FROM dual) src
                      ON (c.id_boutique = src.id_boutique AND c.date_ = src.date_)
                      WHEN MATCHED THEN UPDATE SET c.montant = src.montant
                      WHEN NOT MATCHED THEN INSERT (id_boutique, date_, montant)
                      VALUES (src.id_boutique, src.date_, src.montant)", [
        ':id_boutique' => $idBoutique,
        ':date_' => $date,
        ':montant' => $montant,
    ]);
    db_close($conn);
    flash('success', 'Chiffre d\'affaires enregistré.');
    redirect('boutique_ca.php');
}
render_header('Saisie CA');
?>
<div class="card">
    <h2>Saisir ou modifier un chiffre d'affaires journalier</h2>
    <form method="post" action="ca_form.php">
        <div class="form-grid">
            <div>
                <label>Boutique</label>
                <select name="id_boutique" required>
                    <option value="">Choisir</option>
                    <?php foreach ($boutiques as $b): ?>
                        <option value="<?php echo e($b['ID_BOUTIQUE']); ?>"><?php echo e($b['NOM_BOUTIQUE'] . ' (' . $b['ID_BOUTIQUE'] . ')'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Date</label>
                <input type="date" name="date_" required>
            </div>
            <div>
                <label>Montant</label>
                <input type="number" step="0.01" name="montant" required>
            </div>
        </div>
        <p class="actions" style="margin-top:16px;">
            <button type="submit">Enregistrer</button>
            <a class="btn secondary" href="boutique_ca.php">Retour</a>
        </p>
    </form>
</div>
<?php render_footer(); ?>
