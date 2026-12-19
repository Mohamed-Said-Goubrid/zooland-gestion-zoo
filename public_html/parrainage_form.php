<?php
require_once __DIR__ . '/includes/layout.php';

$conn = db_connect();
$animals = db_query_all($conn, "SELECT a.id_animal, a.nom_an, e.nom_usuel FROM Animal a JOIN Espece e ON e.id_esp = a.id_esp ORDER BY a.nom_an");
$levels = db_query_all($conn, "SELECT id_niv, type_niv FROM Niveau_contribution ORDER BY type_niv");

if (is_post()) {
    $nom = post('nom_visiteur');
    $prenom = post('prenom_visiteur');
    $contact = post('contact');
    $animal = post('id_animal');
    $niv = post('id_niv');
    $montant = post('montant');

    if (!valid_name($nom) || !valid_name($prenom) || $contact === '' || !valid_id($animal) || !valid_id($niv) || !valid_amount($montant)) {
        flash('error', 'Veuillez vérifier les données du formulaire de parrainage.');
    } else {
        $seq = db_query_one($conn, "SELECT NVL(MAX(TO_NUMBER(SUBSTR(id_visiteur,4))),0)+1 AS NEXT_ID FROM Visiteurs");
        $next = str_pad((string)($seq['NEXT_ID'] ?? 1), 3, '0', STR_PAD_LEFT);
        $idVisiteur = 'VIS' . $next;

        db_execute(
            $conn,
            "INSERT INTO Visiteurs (id_visiteur, nom_visiteur, prenom_visiteur, contact_)
             VALUES (:id, :nom, :prenom, :contact)",
            [':id' => $idVisiteur, ':nom' => $nom, ':prenom' => $prenom, ':contact' => $contact]
        );

        db_execute(
            $conn,
            "INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par)
             VALUES (:animal, :visiteur, :niv, TRUNC(SYSDATE), :montant)",
            [':animal' => $animal, ':visiteur' => $idVisiteur, ':niv' => $niv, ':montant' => $montant]
        );

        flash('success', 'Votre réservation de parrainage a été enregistrée avec succès.');
        db_close($conn);
        redirect('parrainage_form.php');
    }
}

db_close($conn);
render_header('Réserver un parrainage');
?>

<div class="parrainage-page">
    <div class="parrainage-panel card">
        <h2>Réservation d'un parrainage</h2>
        <p class="parrainage-intro">
            Choisissez un animal, un niveau de contribution et saisissez vos coordonnées
            pour réserver votre parrainage.
        </p>

        <form method="post" action="parrainage_form.php">
            <div class="form-grid">
                <div>
                    <label for="nom_visiteur">Nom</label>
                    <input type="text" name="nom_visiteur" id="nom_visiteur" required>
                </div>

                <div>
                    <label for="prenom_visiteur">Prénom</label>
                    <input type="text" name="prenom_visiteur" id="prenom_visiteur" required>
                </div>

                <div>
                    <label for="contact">Contact</label>
                    <input type="text" name="contact" id="contact" required placeholder="mail ou téléphone">
                </div>

                <div>
                    <label for="id_animal">Animal</label>
                    <select name="id_animal" id="id_animal" required>
                        <option value="">Choisir</option>
                        <?php foreach ($animals as $a): ?>
                            <option value="<?php echo e($a['ID_ANIMAL']); ?>">
                                <?php echo e($a['NOM_AN'] . ' - ' . $a['NOM_USUEL']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="id_niv">Niveau</label>
                    <select name="id_niv" id="id_niv" required>
                        <option value="">Choisir</option>
                        <?php foreach ($levels as $n): ?>
                            <option value="<?php echo e($n['ID_NIV']); ?>">
                                <?php echo e($n['TYPE_NIV']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="montant">Montant</label>
                    <input type="text" name="montant" id="montant" required placeholder="ex : 50.00">
                </div>
            </div>

            <p style="margin-top:16px;">
                <button type="submit">Réserver</button>
            </p>
        </form>
    </div>
</div>

<?php render_footer(); ?>
