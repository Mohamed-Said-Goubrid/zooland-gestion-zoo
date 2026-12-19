<?php
// Données de démonstration de Zooland.
$catalog = json_decode(file_get_contents(__DIR__ . '/catalog.json'), true);
$requestFile = defined('ZOOLAND_BRIDGE')
    ? file_get_contents(__DIR__ . '/request.json')
    : file_get_contents('php://input');
$request = json_decode($requestFile ?: '{}', true) ?: [];

function result($data) {
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
}
function zooState($db, $catalog) {
    $rows = [];
    foreach ($catalog as $name => $resource) {
        $columns = array_column($resource['fields'], 'name');
        $rows[$name] = $db->query('SELECT ' . implode(', ', $columns) . ' FROM ' . $resource['table'])
            ->fetchAll(PDO::FETCH_ASSOC);
    }
    return ['ok' => true, 'catalog' => $catalog, 'rows' => $rows];
}
try {
    $dbFile = __DIR__ . '/zooland.sqlite';
    $new = !is_file($dbFile);
    $db = new PDO('sqlite:' . $dbFile);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    if ($new) {
        $db->exec(file_get_contents(__DIR__ . '/seed.sql'));
    }
    $db->exec('PRAGMA foreign_keys = ON');
    $action = $request['action'] ?? 'state';
    if ($action === 'state') {
        result(zooState($db, $catalog));
        return;
    }
    $resource = $catalog[$request['resource'] ?? ''] ?? null;
    if (!$resource || !empty($resource['readOnly'])) {
        result(['ok' => false, 'message' => 'Cette liste ne peut pas être modifiée.']);
        return;
    }
    $fields = $resource['fields'];
    $table = $resource['table'];
    $keys = $resource['key'];
    $oldKey = $request['key'] ?? null;
    $where = implode(' AND ', array_map(fn($k) => $k . ' IS ?', $keys));
    if ($action === 'delete' && is_array($oldKey)) {
        $params = array_map(fn($k) => $oldKey[$k] ?? null, $keys);
        $stmt = $db->prepare('DELETE FROM ' . $table . ' WHERE ' . $where);
        $stmt->execute($params);
    } elseif ($action === 'save') {
        $input = $request['values'] ?? [];
        $values = [];
        foreach ($fields as $field) {
            $name = $field['name'];
            if (isset($field['auto'])) {
                if ($oldKey === null) {
                    $prefix = $field['auto'];
                    $n = 1;
                    $exists = $db->prepare('SELECT 1 FROM ' . $table . ' WHERE ' . $name . ' = ?');
                    do {
                        $value = $prefix . str_pad((string)$n++, 3, '0', STR_PAD_LEFT);
                        $exists->execute([$value]);
                    } while ($exists->fetchColumn());
                    $values[$name] = $value;
                }
                continue;
            }
            $value = $input[$name] ?? null;
            if ($value === '') $value = null;
            if ($value === null && empty($field['optional'])) {
                result(['ok' => false, 'message' => 'Le champ « ' . $field['label'] . ' » est nécessaire.']);
                return;
            }
            if ($value !== null && $field['type'] === 'number' && !is_numeric($value)) {
                result(['ok' => false, 'message' => 'La valeur de « ' . $field['label'] . ' » doit être un nombre.']);
                return;
            }
            $values[$name] = $value;
        }
        if ($oldKey === null) {
            $names = array_keys($values);
            $sql = 'INSERT INTO ' . $table . ' (' . implode(', ', $names) . ') VALUES (' .
                implode(', ', array_fill(0, count($names), '?')) . ')';
            $db->prepare($sql)->execute(array_values($values));
        } else {
            $set = implode(', ', array_map(fn($k) => $k . ' = ?', array_keys($values)));
            $params = array_merge(array_values($values), array_map(fn($k) => $oldKey[$k] ?? null, $keys));
            $db->prepare('UPDATE ' . $table . ' SET ' . $set . ' WHERE ' . $where)->execute($params);
        }
    } else {
        result(['ok' => false, 'message' => 'Action inconnue.']);
        return;
    }
    result(zooState($db, $catalog));
} catch (PDOException $e) {
    result(['ok' => false, 'message' => 'La modification ne peut pas être enregistrée. Vérifie les éléments liés à cette fiche.']);
} catch (Throwable $e) {
    result(['ok' => false, 'message' => 'La base de démonstration n’a pas pu être ouverte.']);
}
