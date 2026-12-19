<?php
require_once __DIR__ . '/includes/layout.php';

require_login();

$id = $_GET['id'] ?? '';

if ($id === '') {
    flash('error', 'Identifiant manquant.');
    redirect('search_animals.php');
}

$conn = db_connect();

/* supprimer d'abord les lignes liées */
$req1 = oci_parse($conn, "DELETE FROM soin WHERE id_animal = :id");
oci_bind_by_name($req1, ":id", $id);
oci_execute($req1);

$req2 = oci_parse($conn, "DELETE FROM Nourriture WHERE id_animal = :id");
oci_bind_by_name($req2, ":id", $id);
oci_execute($req2);

$req3 = oci_parse($conn, "DELETE FROM Parent_de WHERE id_enfant = :id");
oci_bind_by_name($req3, ":id", $id);
oci_execute($req3);

$req4 = oci_parse($conn, "DELETE FROM Parent_de WHERE id_parent = :id");
oci_bind_by_name($req4, ":id", $id);
oci_execute($req4);

$req5 = oci_parse($conn, "DELETE FROM Parraine WHERE id_animal = :id");
oci_bind_by_name($req5, ":id", $id);
oci_execute($req5);

$req6 = oci_parse($conn, "DELETE FROM parent_externe WHERE id_enfant = :id");
oci_bind_by_name($req6, ":id", $id);
oci_execute($req6);

/* enfin supprimer l'animal */
$req7 = oci_parse($conn, "DELETE FROM Animal WHERE id_animal = :id");
oci_bind_by_name($req7, ":id", $id);
$r = oci_execute($req7);

if ($r && oci_num_rows($req7) > 0) {
    flash('success', "L'animal a bien été supprimé.");
} else {
    flash('error', "Suppression impossible.");
}

oci_free_statement($req1);
oci_free_statement($req2);
oci_free_statement($req3);
oci_free_statement($req4);
oci_free_statement($req5);
oci_free_statement($req6);
oci_free_statement($req7);
oci_close($conn);

redirect('search_animals.php');
?>
