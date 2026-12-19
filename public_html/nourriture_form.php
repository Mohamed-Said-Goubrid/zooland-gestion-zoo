<?php
require_once __DIR__ . '/includes/layout.php';
require_permission('care_write');

$conn = db_connect();
$animaux = db_query_all($conn, "SELECT a.id_animal, a.nom_an, e.nom_usuel
                                FROM Animal a
                                JOIN Espece e ON e.id_esp = a.id_esp
                                ORDER BY a.nom_an");
db_close($conn);

$data = [
    'id_nourr' => '',
    'id_animal' => getv('id_animal'),
    'dose_journ' => '',
    'date_nour' => date('Y-m-d'),
];
$errors = [];

if (is_post()) {
    $data['id_nourr'] = post('id_nourr');
    $data['id_animal'] = post('id_animal');
    $data['dose_journ'] = post('dose_journ');
    $data['date_nour'] = post('date_nour');

    if (!valid_id($data['id_nourr'])) $errors[] = "Identifiant de nourriture invalide.";
    if (!valid_id($data['id_animal'])) $errors[] = "Animal obligatoire.";
    if ($data['dose_journ'] === '') $errors[] = "Dose journalière obligatoire.";
    if ($data['date_nour'] === '') $errors[] = "Date de nourriture obligatoire.";

    if (!$errors) {
        $conn = db_connect();
        db_execute($conn, "INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal)
                           VALUES (:id_nourr, :dose, TO_DATE(:date_nour, 'YYYY-MM-DD'), :id_animal)", [
            ':id_nourr' => $data['id_nourr'],
            ':dose' => $data['dose_journ'],
            ':date_nour' => $data['date_nour'],
            ':id_animal' => $data['id_animal'],
        ]);
        db_close($conn);
        flash('success', 'Nourriture ajoutée avec succès.');
        redirect('soins_par_animal.php?id_animal=' . urlencode($data['id_animal']));
    }
}

render_header('Ajouter une nourriture');
?>
<div class="card">
    <h2>Ajouter une nourriture</h2>
    <?php if ($errors): ?>
        <div class="flash error"><?php foreach ($errors as $e): ?><div><?php echo e($e); ?></div><?php endforeach; ?></div>
    <?php endif; ?>
    <form method="post" action="nourriture_form.php">
        <div class="form-grid">
            <div>
                <label>ID nourriture</label>
                <input type="text" name="id_nourr" value="<?php echo e($data['id_nourr']); ?>" required>
            </div>
            <div>
                <label>Animal</label>
                <select name="id_animal" required>
                    <option value="">Choisir</option>
                    <?php foreach ($animaux as $a): ?>
                        <option value="<?php echo e($a['ID_ANIMAL']); ?>" <?php if ($data['id_animal'] === $a['ID_ANIMAL']) echo 'selected'; ?>>
                            <?php echo e($a['ID_ANIMAL'] . ' - ' . $a['NOM_AN'] . ' (' . $a['NOM_USUEL'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Dose journalière</label>
                <input type="text" name="dose_journ" value="<?php echo e($data['dose_journ']); ?>" required>
            </div>
            <div>
                <label>Date de nourriture</label>
                <input type="date" name="date_nour" value="<?php echo e($data['date_nour']); ?>" required>
            </div>
        </div>
        <p class="actions" style="margin-top:16px;">
            <button type="submit">Enregistrer</button>
            <a class="btn secondary" href="soins_par_animal.php">Retour</a>
        </p>
    </form>
</div>
<?php render_footer(); ?>
