<?php
declare(strict_types=1);
// PHP 8-only features, used by active application pages.
function task_priority_class(string $priority): string {
    return match ($priority) {
        'high' => 'high',
        'medium' => 'medium',
        default => 'low',
    };
}
function task_contains(string $title, string $keyword): bool { return str_contains($title, $keyword); }
function task_escape($value): string { return htmlspecialchars(string:(string)$value, flags:ENT_QUOTES, encoding:'UTF-8'); }
function task_category_names(array $rows): array { return array_map(fn($row) => $row['name'], $rows); }
function task_stmt_rows(?PDOStatement $stmt): int { return $stmt?->rowCount() ?? 0; }
