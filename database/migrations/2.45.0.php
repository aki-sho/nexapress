<?php

use app\Core\Database;

return function (\PDO $pdo): void {
    $pages = Database::table('pages');
    $column = $pdo->query("SHOW COLUMNS FROM {$pages} WHERE Field = 'link_target_override'");
    if ($column->fetchColumn() === false) {
        $pdo->exec("ALTER TABLE {$pages} ADD COLUMN link_target_override VARCHAR(6) NOT NULL DEFAULT ''");
    }
    if (!$pdo->inTransaction()) {
        $pdo->beginTransaction();
    }
};
