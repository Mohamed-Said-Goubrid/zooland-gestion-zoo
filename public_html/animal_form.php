<?php
require_once __DIR__ . '/includes/layout.php';
require_permission('animals_write');

$id = getv('id');
$isEdit = $id !== '';
$animal = [
    'ID_ANIMAL' => '', 'NOM_AN' => '', 'DATE_NAISS' => '', 'REGIME_ALIMEN' => '',
    'POIDS' => '', 'ID_PERSONNEL_OCCUP' => '', 'ID_ENCLOS' => '', 'ID_ESP' => ''
];

$conn = db_connect();
$especes = db_query_all($conn, "SELECT id_esp, nom_usuel FROM Espece ORDER BY nom_usuel");
$personnels = db_query_all($conn, "SELECT id_personnel, nom_pers, prenom_pers FROM Personnels ORDER BY nom_pers");
$enclosList = db_query_all($conn, "SELECT id_enclos FROM Enclos ORDER BY id_enclos");

if ($isEdit) {
    if (!valid_id($id)) {
        db_close($conn);
        flash('error', 'Identifiant invalide.');
        redirect('search_animals.php');
    }
    $found = db_query_one($conn, "SELECT * FROM Animal WHERE id_animal = :id", [':id' => $id]);
    if (!$found) {
        db_close($conn);
        flash('error', 'Animal introuvable.');
        redirect('search_animals.php');
    }
    $animal = $found;
}

if (is_post()) {
    $idAnimal = strtoupper(post('id_animal'));
    $nom = post('nom_an');
    $dateNaiss = post('date_naiss');
    $regime = post('regime_alimen');
    $poids = post('poids');
    $personnel = post('id_personnel_occup');
    $enclos = post('id_enclos');
    $esp = post('id_esp');

    if (!valid_id($idAnimal) || !valid_name($nom) || !valid_name($regime) || !is_numeric($poids) || !valid_id($personnel) || !valid_id($enclos) || !valid_id($esp)) {
        db_close($conn);
        flash('error', 'Vérifiez les champs saisis.');
        redirect($isEdit ? 'animal_form.php?id=' . urlencode($id) : 'animal_form.php');
    }

    if ($isEdit) {
        db_execute($conn, "UPDATE Animal
                          SET nom_an = :nom,
                              date_naiss = TO_DATE(:date_naiss, 'YYYY-MM-DD'),
                              regime_alimen = :regime,
                              poids = :poids,
                              id_personnel_occup = :personnel,
                              id_enclos = :enclos,
                              id_esp = :esp
                          WHERE id_animal = :id", [
            ':nom' => $nom,
            ':date_naiss' => $dateNaiss,
            ':regime' => $regime,
            ':poids' => $poids,
            ':personnel' => $personnel,
            ':enclos' => $enclos,
            ':esp' => $esp,
            ':id' => $id,
        ]);
        db_close($conn);
        flash('success', 'Animal modifié.');
    } else {
        db_execute($conn, "INSERT INTO Animal(id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp)
                          VALUES(:id, :nom, TO_DATE(:date_naiss, 'YYYY-MM-DD'), :regime, :poids, :personnel, :enclos, :esp)", [
            ':id' => $idAnimal,
            ':nom' => $nom,
            ':date_naiss' => $dateNaiss,
            ':regime' => $regime,
            ':poids' => $poids,
            ':personnel' => $personnel,
            ':enclos' => $enclos,
            ':esp' => $esp,
        ]);
        db_close($conn);
        flash('success', 'Animal ajouté.');
    }
    redirect('search_animals.php');
}

render_header($isEdit ? 'Modifier animal' : 'Ajouter animal');
?>
<div class="card">
    <h2><?php echo $isEdit ? 'Modifier un animal' : 'Ajouter un animal'; ?></h2>
    <form method="post" action="<?php echo e($isEdit ? 'animal_form.php?id=' . $id : 'animal_form.php'); ?>">
        <div class="form-grid">
            <div>
                <label>ID animal</label>
                <input type="text" name="id_animal" value="<?php echo e($animal['ID_ANIMAL']); ?>" <?php echo $isEdit ? 'readonly' : ''; ?> required>
            </div>
            <div>
                <label>Nom</label>
                <input type="text" name="nom_an" value="<?php echo e($animal['NOM_AN']); ?>" required>
            </div>
            <div>
                <label>Date de naissance</label>
                <input type="date" name="date_naiss" value="<?php echo e($animal['DATE_NAISS'] ? date('Y-m-d', strtotime($animal['DATE_NAISS'])) : ''); ?>" required>
            </div>
            <div>
                <label>Régime alimentaire</label>
                <input type="text" name="regime_alimen" value="<?php echo e($animal['REGIME_ALIMEN']); ?>" required>
            </div>
            <div>
                <label>Poids</label>
                <input type="number" step="0.01" name="poids" value="<?php echo e($animal['POIDS']); ?>" required>
            </div>
            <div>
                <label>Espèce</label>
                <select name="id_esp" required>
                    <option value="">Choisir</option>
                    <?php foreach ($especes as $esp): ?>
                        <option value="<?php echo e($esp['ID_ESP']); ?>" <?php echo ($animal['ID_ESP'] === $esp['ID_ESP']) ? 'selected' : ''; ?>>
                            <?php echo e($esp['NOM_USUEL']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Soigneur attitré</label>
                <select name="id_personnel_occup" required>
                    <option value="">Choisir</option>
                    <?php foreach ($personnels as $p): ?>
                        <option value="<?php echo e($p['ID_PERSONNEL']); ?>" <?php echo ($animal['ID_PERSONNEL_OCCUP'] === $p['ID_PERSONNEL']) ? 'selected' : ''; ?>>
                            <?php echo e($p['ID_PERSONNEL'] . ' - ' . $p['PRENOM_PERS'] . ' ' . $p['NOM_PERS']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Enclos</label>
                <select name="id_enclos" required>
                    <option value="">Choisir</option>
                    <?php foreach ($enclosList as $enc): ?>
                        <option value="<?php echo e($enc['ID_ENCLOS']); ?>" <?php echo ($animal['ID_ENCLOS'] === $enc['ID_ENCLOS']) ? 'selected' : ''; ?>>
                            <?php echo e($enc['ID_ENCLOS']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <p class="actions" style="margin-top:16px;">
            <button type="submit">Enregistrer</button>
            <a class="btn secondary" href="search_animals.php">Retour</a>
        </p>
    </form>
</div>
<?php render_footer(); ?>
