<?php
require_once __DIR__ . '/../src/Monster.php';

$monster = new Monster('Testmonster', 10, 10, 5, 2, 1);
$monster->takeDamage(4);

if ($monster->getHp() !== 6) {
    fwrite(STDERR, "Verwachte 6 HP na schade.\n");
    exit(1);
}

$monster->takeDamage(10);

if (!$monster->isDefeated() || $monster->getHp() !== 0) {
    fwrite(STDERR, "Monster moest verslagen zijn met 0 HP.\n");
    exit(1);
}

echo "Monster behavior OK\n";
