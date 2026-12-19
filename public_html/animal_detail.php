<?php
require_once __DIR__ . '/includes/layout.php';
require_permission('animals_read');

$id = getv('id');
if (!valid_id($id)) {
    flash('error', 'Identifiant animal invalide.');
    redirect('search_animals.php');
}

$conn = db_connect();

$animal = db_query_one($conn, "SELECT a.id_animal, a.nom_an, a.date_naiss, a.regime_alimen, a.poids,
                                      a.id_personnel_occup, a.id_enclos,
                                      e.nom_usuel, e.nom_latin, e.menace,
                                      en.id_zone, z.type AS nom_zone,
                                      NVL(LISTAGG(pa.type_particular, ', ') WITHIN GROUP (ORDER BY pa.type_particular),
                                          'Aucune particularité renseignée') AS particularites_zone
                               FROM Animal a
                               JOIN Espece e ON e.id_esp = a.id_esp
                               JOIN Enclos en ON en.id_enclos = a.id_enclos
                               JOIN zone z ON z.id_zone = en.id_zone
                               LEFT JOIN possede po ON po.id_enclos = en.id_enclos
                               LEFT JOIN Particularites pa ON pa.id_particu = po.id_particu
                               WHERE a.id_animal = :id
                               GROUP BY a.id_animal, a.nom_an, a.date_naiss, a.regime_alimen, a.poids,
                                        a.id_personnel_occup, a.id_enclos, e.nom_usuel, e.nom_latin, e.menace,
                                        en.id_zone, z.type", [':id' => $id]);

if (!$animal) {
    db_close($conn);
    flash('error', 'Animal introuvable.');
    redirect('search_animals.php');
}

$soins = db_query_all($conn, "SELECT id_soin, dose_js, nature_soin, date_soin
                              FROM soin
                              WHERE id_animal = :id
                              ORDER BY date_soin DESC", [':id' => $id]);

$nourritures = db_query_all($conn, "SELECT id_nourr, dose_journ, date_nour
                                    FROM Nourriture
                                    WHERE id_animal = :id
                                    ORDER BY date_nour DESC", [':id' => $id]);

$parentsInternes = db_query_all($conn, "SELECT p.genre_parent,
                                               a.id_animal AS id_parent,
                                               a.nom_an,
                                               e.nom_usuel,
                                               a.date_naiss
                                        FROM Parent_de p
                                        JOIN Animal a ON a.id_animal = p.id_parent
                                        JOIN Espece e ON e.id_esp = a.id_esp
                                        WHERE p.id_enfant = :id
                                        ORDER BY p.genre_parent", [':id' => $id]);

$parentsExternes = db_query_all($conn, "SELECT pe.genre_parent,
                                               ae.id_anim_externe,
                                               ae.zoo,
                                               ae.pays
                                        FROM parent_externe pe
                                        JOIN animal_externe ae ON ae.id_anim_externe = pe.id_parent
                                        WHERE pe.id_enfant = :id
                                        ORDER BY pe.genre_parent", [':id' => $id]);

$parrainages = db_query_all($conn, "SELECT v.nom_visiteur, v.prenom_visiteur,
                                           n.type_niv, p.date_par, p.montant_par
                                    FROM Parraine p
                                    JOIN Visiteurs v ON v.id_visiteur = p.id_visiteur
                                    JOIN Niveau_contribution n ON n.id_niv = p.id_niv
                                    WHERE p.id_animal = :id
                                    ORDER BY p.date_par DESC NULLS LAST", [':id' => $id]);

$parrainageCount = count($parrainages);
db_close($conn);

render_header('Détail animal');
?>
<div class="card">
    <h2><?php echo e($animal['NOM_AN']); ?> (<?php echo e($animal['ID_ANIMAL']); ?>)</h2>
    <div class="grid">
        <div>
            <p><strong>Espèce :</strong> <?php echo e($animal['NOM_USUEL']); ?> (<?php echo e($animal['NOM_LATIN']); ?>)</p>
            <p><strong>Menacée :</strong> <?php echo e($animal['MENACE']); ?></p>
            <p><strong>Date naissance :</strong> <?php echo e(current_date_fr($animal['DATE_NAISS'])); ?></p>
            <p><strong>Poids :</strong> <?php echo e($animal['POIDS']); ?></p>
            <p><strong>Régime :</strong> <?php echo e($animal['REGIME_ALIMEN']); ?></p>
        </div>
        <div>
            <p><strong>Enclos :</strong> <?php echo e($animal['ID_ENCLOS']); ?></p>
            <p><strong>Zone :</strong> <?php echo e($animal['NOM_ZONE']); ?></p>
            <p><strong>Particularités de la zone / enclos :</strong> <?php echo e($animal['PARTICULARITES_ZONE']); ?></p>
            <p><strong>Soigneur attitré :</strong> <?php echo e($animal['ID_PERSONNEL_OCCUP']); ?></p>
            <p><strong>Parrainage :</strong>
                <?php if ($parrainageCount > 0): ?>
                    <span class="badge chief">parrainé</span>
                <?php else: ?>
                    <span class="badge">non parrainé</span>
                <?php endif; ?>
            </p>
        </div>
    </div>
</div>

<div class="grid">
    <div class="card">
        <h3>Parents internes</h3>
        <table>
            <tr><th>Lien</th><th>ID parent</th><th>Nom</th><th>Espèce</th><th>Date naissance</th><th>Action</th></tr>
            <?php foreach ($parentsInternes as $p): ?>
                <tr>
                    <td><?php echo e($p['GENRE_PARENT']); ?></td>
                    <td><?php echo e($p['ID_PARENT']); ?></td>
                    <td><?php echo e($p['NOM_AN']); ?></td>
                    <td><?php echo e($p['NOM_USUEL']); ?></td>
                    <td><?php echo e(current_date_fr($p['DATE_NAISS'])); ?></td>
                    <td><a class="btn secondary" href="animal_detail.php?id=<?php echo urlencode($p['ID_PARENT']); ?>">Voir détail</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$parentsInternes): ?><tr><td colspan="6">Aucun parent interne connu.</td></tr><?php endif; ?>
        </table>
    </div>

    <div class="card">
        <h3>Parents externes</h3>
        <table>
            <tr><th>Lien</th><th>ID parent externe</th><th>Zoo</th><th>Pays</th></tr>
            <?php foreach ($parentsExternes as $p): ?>
                <tr>
                    <td><?php echo e($p['GENRE_PARENT']); ?></td>
                    <td><?php echo e($p['ID_ANIM_EXTERNE']); ?></td>
                    <td><?php echo e($p['ZOO']); ?></td>
                    <td><?php echo e($p['PAYS']); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$parentsExternes): ?><tr><td colspan="4">Aucun parent externe connu.</td></tr><?php endif; ?>
        </table>
    </div>
</div>

<div class="grid">
    <div class="card">
        <h3>Soins</h3>
        <table>
            <tr><th>ID</th><th>Nature</th><th>Dose</th><th>Date</th></tr>
            <?php foreach ($soins as $s): ?>
                <tr>
                    <td><?php echo e($s['ID_SOIN']); ?></td>
                    <td><?php echo e($s['NATURE_SOIN']); ?></td>
                    <td><?php echo e($s['DOSE_JS']); ?></td>
                    <td><?php echo e(current_date_fr($s['DATE_SOIN'])); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$soins): ?><tr><td colspan="4">Aucun soin.</td></tr><?php endif; ?>
        </table>
        <?php if (current_user_can('care_write')): ?>
            <p class="actions" style="margin-top:16px;"><a class="btn secondary" href="soin_form.php?id_animal=<?php echo urlencode($animal['ID_ANIMAL']); ?>">Ajouter un soin</a></p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3>Nourriture</h3>
        <table>
            <tr><th>ID</th><th>Dose journalière</th><th>Date</th></tr>
            <?php foreach ($nourritures as $n): ?>
                <tr>
                    <td><?php echo e($n['ID_NOURR']); ?></td>
                    <td><?php echo e($n['DOSE_JOURN']); ?></td>
                    <td><?php echo e(current_date_fr($n['DATE_NOUR'])); ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$nourritures): ?><tr><td colspan="3">Aucune donnée.</td></tr><?php endif; ?>
        </table>
        <?php if (current_user_can('care_write')): ?>
            <p class="actions" style="margin-top:16px;"><a class="btn secondary" href="nourriture_form.php?id_animal=<?php echo urlencode($animal['ID_ANIMAL']); ?>">Ajouter une nourriture</a></p>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <h3>Parrainages</h3>
    <table>
        <tr><th>Visiteur</th><th>Niveau</th><th>Date</th><th>Montant</th></tr>
        <?php foreach ($parrainages as $p): ?>
            <tr>
                <td><?php echo e($p['PRENOM_VISITEUR'] . ' ' . $p['NOM_VISITEUR']); ?></td>
                <td><?php echo e($p['TYPE_NIV']); ?></td>
                <td><?php echo e(current_date_fr($p['DATE_PAR'])); ?></td>
                <td><?php echo e($p['MONTANT_PAR']); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$parrainages): ?><tr><td colspan="4">Aucun parrainage pour cet animal.</td></tr><?php endif; ?>
    </table>
</div>
<?php render_footer(); ?>
