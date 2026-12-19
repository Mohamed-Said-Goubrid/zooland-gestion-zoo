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
    'id_soin' => '',
    'id_animal' => getv('id_animal'),
    'nature_soin' => '',
    'dose_js' => '',
    'date_soin' => date('Y-m-d'),
];
$errors = [];

if (is_post()) {
    $data['id_soin'] = post('id_soin');
    $data['id_animal'] = post('id_animal');
    $data['nature_soin'] = post('nature_soin');
    $data['dose_js'] = post('dose_js');
    $data['date_soin'] = post('date_soin');

    if (!valid_id($data['id_soin'])) $errors[] = "Identifiant de soin invalide.";
    if (!valid_id($data['id_animal'])) $errors[] = "Animal obligatoire.";
    if ($data['nature_soin'] === '') $errors[] = "Nature du soin obligatoire.";
    if ($data['dose_js'] === '') $errors[] = "Dose du soin obligatoire.";
    if ($data['date_soin'] === '') $errors[] = "Date du soin obligatoire.";

    if (!$errors) {
        $conn = db_connect();
        db_execute($conn, "INSERT INTO soin (id_soin, dose_js, nature_soin, date_soin, id_animal)
                           VALUES (:id_soin, :dose, :nature, TO_DATE(:date_soin, 'YYYY-MM-DD'), :id_animal)", [
            ':id_soin' => $data['id_soin'],
            ':dose' => $data['dose_js'],
            ':nature' => $data['nature_soin'],
            ':date_soin' => $data['date_soin'],
            ':id_animal' => $data['id_animal'],
        ]);
        db_close($conn);
        flash('success', 'Soin ajouté avec succès.');
        redirect('soins_par_animal.php?id_animal=' . urlencode($data['id_animal']));
    }
}

render_header('Ajouter un soin');
?>
<div class="card">
    <h2>Ajouter un soin</h2>
    <?php if ($errors): ?>
        <div class="flash error"><?php foreach ($errors as $e): ?><div><?php echo e($e); ?></div><?php endforeach; ?></div>
    <?php endif; ?>
    <form method="post" action="soin_form.php">
        <div class="form-grid">
            <div>
                <label>ID soin</label>
                <input type="text" name="id_soin" value="<?php echo e($data['id_soin']); ?>" required>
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
                <label>Nature du soin</label>
                <input type="text" name="nature_soin" value="<?php echo e($data['nature_soin']); ?>" required>
            </div>
            <div>
                <label>Dose</label>
                <input type="text" name="dose_js" value="<?php echo e($data['dose_js']); ?>" required>
            </div>
            <div>
                <label>Date du soin</label>
                <input type="date" name="date_soin" value="<?php echo e($data['date_soin']); ?>" required>
            </div>
        </div>
        <p class="actions" style="margin-top:16px;">
            <button type="submit">Enregistrer</button>
            <a class="btn secondary" href="soins_par_animal.php">Retour</a>
        </p>
    </form>
</div>
<?php render_footer(); ?>
