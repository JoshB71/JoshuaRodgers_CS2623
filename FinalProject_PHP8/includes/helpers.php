<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) { session_start(); }
date_default_timezone_set('America/Chicago');
class TaskException extends RuntimeException {}
require_once __DIR__ . '/../features.php';
function h($value) { return task_escape($value); }
function secure_compare($expected, $given) {
    if (function_exists('hash_equals')) return hash_equals($expected, $given);
    if (!is_string($expected) || !is_string($given) || strlen($expected) !== strlen($given)) return false;
    $diff = 0;
    for ($i=0; $i<strlen($expected); $i++) $diff |= ord($expected[$i]) ^ ord($given[$i]);
    return $diff === 0;
}
function csrf_token() {
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(openssl_random_pseudo_bytes(24));
    }
    return $_SESSION['csrf'];
}
function check_csrf() {
    $given = filter_input(INPUT_POST, 'csrf', FILTER_UNSAFE_RAW);
    if (!is_string($given) || !secure_compare(csrf_token(), $given)) {
        http_response_code(403);
        die('Invalid request. Please refresh and try again.');
    }
}
function list_categories($pdo) {
    try {
        $stmt = $pdo->prepare('SELECT id, name FROM categories ORDER BY name ASC');
        $stmt->execute();
        $rows = $stmt->fetchAll();
        return $rows;
    } catch (PDOException $e) {
        error_log('Category lookup failed: ' . $e->getMessage());
        throw new TaskException('Unable to load categories.', 0, $e);
    }
}
function normalize_task_input() {
    $values = array(
      'title' => trim((string)filter_input(INPUT_POST,'title',FILTER_UNSAFE_RAW)),
      'description' => trim((string)filter_input(INPUT_POST,'description',FILTER_UNSAFE_RAW)),
      'category_id' => filter_input(INPUT_POST,'category_id',FILTER_VALIDATE_INT),
      'priority' => (string)filter_input(INPUT_POST,'priority',FILTER_UNSAFE_RAW),
      'status' => (string)filter_input(INPUT_POST,'status',FILTER_UNSAFE_RAW),
      'due_date' => trim((string)filter_input(INPUT_POST,'due_date',FILTER_UNSAFE_RAW))
    );
    $errors = array();
    if (strlen($values['title']) < 1 || strlen($values['title']) > 200) $errors[]='Title must be 1 to 200 characters.';
    if (!in_array($values['priority'], array('low','medium','high'), true)) $errors[]='Choose a valid priority.';
    if (!in_array($values['status'], array('pending','in_progress','done'), true)) $errors[]='Choose a valid status.';
    if ($values['category_id'] === false) $errors[]='Choose a valid category.';
    if ($values['due_date'] !== '') {
       $date = DateTime::createFromFormat('!Y-m-d', $values['due_date'], new DateTimeZone('America/Chicago'));
       if (!$date || $date->format('Y-m-d') !== $values['due_date']) $errors[]='Enter a valid due date.';
    }
    $values['category_id'] = $values['category_id'] ? (int)$values['category_id'] : null;
    $values['due_date'] = ($values['due_date'] !== '') ? $values['due_date'] : null;
    return array($values, $errors);
}
