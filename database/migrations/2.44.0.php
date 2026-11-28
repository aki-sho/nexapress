<?php

use app\Core\Database;

return function (\PDO $pdo): void {
    $posts = Database::table('posts');
    $column = $pdo->query("SHOW COLUMNS FROM {$posts} WHERE Field = 'link_target_override'");
    if ($column->fetchColumn() === false) {
        $pdo->exec("ALTER TABLE {$posts} ADD COLUMN link_target_override VARCHAR(6) NOT NULL DEFAULT ''");
    }
    if (!$pdo->inTransaction()) {
        $pdo->beginTransaction();
    }
};
