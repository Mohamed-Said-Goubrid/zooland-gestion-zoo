<?php
require_once __DIR__ . '/includes/layout.php';
require_permission('repairs_write');

$conn = db_connect();
$enclos = db_query_all($conn, "SELECT e.id_enclos, z.type AS nom_zone
                               FROM Enclos e
                               JOIN zone z ON z.id_zone = e.id_zone
                               ORDER BY e.id_enclos");
$organismes = db_query_all($conn, "SELECT id_organisme, adresse FROM Organisme_externe ORDER BY id_organisme");
$personnels = db_query_all($conn, "SELECT id_personnel, nom_pers, prenom_pers FROM Personnels ORDER BY nom_pers, prenom_pers");
db_close($conn);

$data = [
    'id_repara' => '',
    'date_reparat' => date('Y-m-d'),
    'nature_reparat' => '',
    'id_organisme' => '',
    'id_enclos' => '',
    'id_personnel' => '',
];
$errors = [];

if (is_post()) {
    $data['id_repara'] = post('id_repara');
    $data['date_reparat'] = post('date_reparat');
    $data['nature_reparat'] = post('nature_reparat');
    $data['id_organisme'] = post('id_organisme');
    $data['id_enclos'] = post('id_enclos');
    $data['id_personnel'] = post('id_personnel');

    if (!valid_id($data['id_repara'])) $errors[] = "Identifiant de réparation invalide.";
    if ($data['date_reparat'] === '') $errors[] = "Date obligatoire.";
    if ($data['nature_reparat'] === '') $errors[] = "Nature de réparation obligatoire.";
    if (!valid_id($data['id_organisme'])) $errors[] = "Organisme obligatoire.";
    if (!valid_id($data['id_enclos'])) $errors[] = "Enclos obligatoire.";

    if (!$errors) {
        $conn = db_connect();
        db_execute($conn, "INSERT INTO Reparation (id_repara, date_reparat, nature_reparat, id_organisme, id_enclos, id_personnel)
                           VALUES (:id_repara, TO_DATE(:date_reparat, 'YYYY-MM-DD'), :nature_reparat, :id_organisme, :id_enclos, :id_personnel)", [
            ':id_repara' => $data['id_repara'],
            ':date_reparat' => $data['date_reparat'],
            ':nature_reparat' => $data['nature_reparat'],
            ':id_organisme' => $data['id_organisme'],
            ':id_enclos' => $data['id_enclos'],
            ':id_personnel' => $data['id_personnel'] !== '' ? $data['id_personnel'] : null,
        ]);
        db_close($conn);
        flash('success', 'Réparation ajoutée avec succès.');
        redirect('reparations.php');
    }
}

render_header('Ajouter une réparation');
?>
<div class="card">
    <h2>Ajouter une réparation</h2>
    <?php if ($errors): ?>
        <div class="flash error"><?php foreach ($errors as $e): ?><div><?php echo e($e); ?></div><?php endforeach; ?></div>
    <?php endif; ?>
    <form method="post" action="reparations_form.php">
        <div class="form-grid">
            <div>
                <label>ID réparation</label>
                <input type="text" name="id_repara" value="<?php echo e($data['id_repara']); ?>" required>
            </div>
            <div>
                <label>Date</label>
                <input type="date" name="date_reparat" value="<?php echo e($data['date_reparat']); ?>" required>
            </div>
            <div>
                <label>Nature de la réparation</label>
                <input type="text" name="nature_reparat" value="<?php echo e($data['nature_reparat']); ?>" required>
            </div>
            <div>
                <label>Organisme externe</label>
                <select name="id_organisme" required>
                    <option value="">Choisir</option>
                    <?php foreach ($organismes as $o): ?>
                        <option value="<?php echo e($o['ID_ORGANISME']); ?>" <?php if ($data['id_organisme'] === $o['ID_ORGANISME']) echo 'selected'; ?>>
                            <?php echo e($o['ID_ORGANISME'] . ' - ' . $o['ADRESSE']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Enclos</label>
                <select name="id_enclos" required>
                    <option value="">Choisir</option>
                    <?php foreach ($enclos as $e): ?>
                        <option value="<?php echo e($e['ID_ENCLOS']); ?>" <?php if ($data['id_enclos'] === $e['ID_ENCLOS']) echo 'selected'; ?>>
                            <?php echo e($e['ID_ENCLOS'] . ' - ' . $e['NOM_ZONE']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Personnel du zoo (facultatif)</label>
                <select name="id_personnel">
                    <option value="">Aucun</option>
                    <?php foreach ($personnels as $p): ?>
                        <option value="<?php echo e($p['ID_PERSONNEL']); ?>" <?php if ($data['id_personnel'] === $p['ID_PERSONNEL']) echo 'selected'; ?>>
                            <?php echo e($p['ID_PERSONNEL'] . ' - ' . $p['NOM_PERS'] . ' ' . $p['PRENOM_PERS']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <p class="actions" style="margin-top:16px;">
            <button type="submit">Enregistrer</button>
            <a class="btn secondary" href="reparations.php">Retour</a>
        </p>
    </form>
</div>
<?php render_footer(); ?>
