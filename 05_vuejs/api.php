<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function fail(int $status, string $message): never
{
    http_response_code($status);
    exit(json_encode(['error' => $message]));
}

$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'POST', 'PUT', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, DELETE');
    fail(405, 'Method not allowed');
}

if ($method === 'PUT' || $method === 'DELETE') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        fail(400, 'Invalid id');
    }
}

if ($method === 'POST' || $method === 'PUT') {
    if (explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0] !== 'application/json') {
        fail(415, 'Expected JSON');
    }
    $note = json_decode(file_get_contents('php://input'), true);
    if (!is_string($note['title'] ?? null) || !is_string($note['text'] ?? null)
        || trim($note['title']) === '' || mb_strlen($note['title']) > 120
        || trim($note['text']) === '' || mb_strlen($note['text']) > 10000
        || !in_array($note['category'] ?? null, ['Личное', 'Учёба', 'Работа'], true)
        || !in_array($note['priority'] ?? null, ['Обычный', 'Высокий'], true)
        || !is_bool($note['pinned'] ?? null)) {
        fail(422, 'Invalid note');
    }
    $fields = ['title', 'text', 'category', 'priority', 'pinned'];
    $data = json_encode(array_intersect_key($note, array_flip($fields)));
}

try {
    $db = new PDO('sqlite:/data/notes.sqlite');
    $db->exec('CREATE TABLE IF NOT EXISTS notes (id INTEGER PRIMARY KEY AUTOINCREMENT, data TEXT NOT NULL)');

    if ($method === 'POST') {
        $db->prepare('INSERT INTO notes (data) VALUES (?)')->execute([$data]);
    } elseif ($method === 'PUT') {
        $statement = $db->prepare('UPDATE notes SET data = ? WHERE id = ?');
        $statement->execute([$data, $id]);
    } elseif ($method === 'DELETE') {
        $statement = $db->prepare('DELETE FROM notes WHERE id = ?');
        $statement->execute([$id]);
    }
    if (isset($statement) && !$statement->rowCount()) {
        fail(404, 'Note not found');
    }

    $notes = [];
    foreach ($db->query('SELECT id, data FROM notes ORDER BY id DESC') as $row) {
        $notes[] = ['id' => $row['id']] + json_decode($row['data'], true);
    }
    echo json_encode($notes);
} catch (PDOException $error) {
    error_log($error->getMessage());
    fail(500, 'Database error');
}
