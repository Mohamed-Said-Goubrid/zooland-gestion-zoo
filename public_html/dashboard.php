<?php
require_once __DIR__ . '/includes/layout.php';
require_login();

$user = current_user();
$perm = $user['permissions'];
$conn = db_connect();

$zones = db_query_all(
    $conn,
    "SELECT
        z.type AS nom_zone,

        (SELECT COUNT(*)
         FROM Enclos e
         WHERE e.id_zone = z.id_zone) AS nb_enclos,

        (SELECT COUNT(*)
         FROM Animal a
         JOIN Enclos e ON a.id_enclos = e.id_enclos
         WHERE e.id_zone = z.id_zone) AS nb_animaux,

        NVL((
            SELECT LISTAGG(t.type_particular, ', ')
                   WITHIN GROUP (ORDER BY t.type_particular)
            FROM (
                SELECT DISTINCT p.type_particular
                FROM Enclos e
                JOIN possede po
                  ON po.id_enclos = e.id_enclos
                JOIN Particularites p
                  ON p.id_particu = po.id_particu
                WHERE e.id_zone = z.id_zone
            ) t
        ), 'Aucune particularité renseignée') AS particularites

     FROM zone z
     ORDER BY z.type"
);

$nbZoneRow = db_query_one($conn, "SELECT COUNT(*) AS NB FROM zone");
$nbAnimalRow = db_query_one($conn, "SELECT COUNT(*) AS NB FROM Animal");
$nbParrainRow = db_query_one($conn, "SELECT COUNT(DISTINCT id_animal) AS NB FROM Parraine");
$dbFoodRow = db_query_one($conn, "SELECT COUNT(*) AS NB FROM Nourriture");
$dbCareRow = db_query_one($conn, "SELECT COUNT(*) AS NB FROM soin");

db_close($conn);

render_header('Mon espace');
?>

<div class="card">
    <h2>Bienvenue <?php echo e($user['prenom']); ?></h2>
    <p>Rôles actifs :</p>
    <div>
        <?php foreach ($user['roles'] as $role): ?>
            <span class="badge"><?php echo e($role); ?></span>
        <?php endforeach; ?>

        <?php if (!empty($user['is_chief'])): ?>
            <span class="badge chief">soigneur chef détecté</span>
        <?php endif; ?>
    </div>
</div>

<div class="stats-row">
    <div class="card stat">
        <strong><?php echo e($nbZoneRow['NB'] ?? 0); ?></strong>
        <span>zones</span>
    </div>

    <div class="card stat">
        <strong><?php echo e($nbAnimalRow['NB'] ?? 0); ?></strong>
        <span>animaux</span>
    </div>

    <div class="card stat">
        <strong><?php echo e($nbParrainRow['NB'] ?? 0); ?></strong>
        <span>animaux parrainés</span>
    </div>

    <div class="card stat">
        <strong><?php echo e($dbCareRow['NB'] ?? 0); ?></strong>
        <span>soins enregistrés</span>
    </div>

    <div class="card stat">
        <strong><?php echo e($dbFoodRow['NB'] ?? 0); ?></strong>
        <span>nourrissages enregistrés</span>
    </div>
</div>

<div class="grid">
    <?php if ($perm['animals_read']): ?>
    <div class="card module-animals">
        <h3>Animaux</h3>
        <p>Consultation des animaux, de leurs parents et des particularités de leur zone.</p>
        <a class="btn" href="search_animals.php">Ouvrir</a>
        <?php if ($perm['animals_write']): ?>
            <p><a class="btn secondary" href="animal_form.php">Ajouter un animal</a></p>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($perm['care_read']): ?>
    <div class="card module-care">
        <h3>Soins et nourriture</h3>
        <p>Consulter les soins et les nourritures par animal.</p>
        <div class="actions">
            <a class="btn" href="soins_par_animal.php">Ouvrir</a>
            <?php if ($perm['care_write']): ?>
                <a class="btn secondary" href="soin_form.php">Ajouter un soin</a>
                <a class="btn secondary" href="nourriture_form.php">Ajouter une nourriture</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($perm['staff_read']): ?>
    <div class="card module-staff">
        <h3>Personnels</h3>
        <p>Recherche des personnels et des fonctions.</p>
        <a class="btn" href="search_personnel.php">Ouvrir</a>
    </div>
    <?php endif; ?>

    <?php if ($perm['ca_read']): ?>
    <div class="card module-shops">
        <h3>Boutiques et chiffre d'affaires</h3>
        <p>Consultation du CA journalier, mensuel et annuel.</p>
        <a class="btn" href="boutique_ca.php">Ouvrir</a>
        <?php if ($perm['ca_write']): ?>
            <p><a class="btn secondary" href="ca_form.php">Saisir un CA</a></p>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php if ($perm['reports']): ?>
    <div class="card module-reports">
        <h3>Requêtes avancées</h3>
        <p>Historique des emplois et compatibilité des espèces.</p>
        <div class="actions">
            <a class="btn" href="historique_emplois.php">Historique</a>
            <a class="btn secondary" href="compatibilite.php">Compatibilité</a>
        </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($perm['repairs_read'])): ?>
    <div class="card module-repairs">
        <h3>Réparations</h3>
        <p>Consulter les réparations effectuées sur les enclos, avec leur nature, la date et les intervenants.</p>
        <div class="actions">
            <a class="btn" href="reparations.php">Ouvrir</a>
            <?php if (!empty($perm['repairs_write'])): ?>
                <a class="btn secondary" href="reparations_form.php">Ajouter une réparation</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div></div>

<div class="card zoo-summary-card">
    <h3>Vue d'ensemble du zoo</h3>
    <table>
        <tr>
            <th>Zone</th>
            <th>Nombre d'enclos</th>
            <th>Nombre d'animaux</th>
            <th>Particularités</th>
        </tr>
        <?php foreach ($zones as $zone): ?>
            <tr>
                <td><?php echo e($zone['NOM_ZONE']); ?></td>
                <td><?php echo e($zone['NB_ENCLOS']); ?></td>
                <td><?php echo e($zone['NB_ANIMAUX']); ?></td>
                <td><?php echo e($zone['PARTICULARITES']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php render_footer(); ?>
