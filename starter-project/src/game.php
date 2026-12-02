<?php
require_once __DIR__ . '/Monster.php';

function startGame(): void
{
    $playerTeam = [
        new Monster('Charmander', 100, 100, 15, 5, 4),
        new Monster('Squirtle', 92, 92, 13, 8, 7),
        new Monster('Bulbasaur', 105, 105, 12, 7, 1)
    ];

    $_SESSION['game'] = [
        'player_team' => $playerTeam,
        'active_player' => 0,
        'player' => $playerTeam[0],
        'opponent' => new Monster('Pikachu', 100, 100, 12, 4, 25),
        'message' => 'Een wild Pikachu verschijnt!',
        'winner' => null
    ];
}

function handleAction(array $formData): void
{
    $action = isset($formData['action']) ? (string)$formData['action'] : '';

    if ($action === 'reset') {
        resetGame();
        return;
    }

    if (!isset($_SESSION['game'])) {
        startGame();
    }

    $game = &$_SESSION['game'];
    normalizeGameState($game);

    if ($game['winner'] !== null) {
        $game['message'] = 'Het gevecht is voorbij. Kies "Opnieuw" om opnieuw te spelen.';
        return;
    }

    if ($action === 'switch') {
        $team = $game['player_team'];
        $current = (int)$game['active_player'];
        $next = null;

        for ($step = 1; $step <= count($team); $step++) {
            $candidate = ($current + $step) % count($team);
            if (!$team[$candidate]->isDefeated()) {
                $next = $candidate;
                break;
            }
        }

        if ($next !== null && $next !== $current) {
            $game['active_player'] = $next;
            $game['player'] = $team[$next];
            $game['message'] = $team[$next]->getName() . ' komt het gevecht in.';
        } else {
            $game['message'] = 'Er is geen ander levensvatbaar monster om te wisselen.';
        }
        return;
    }

    if ($action !== 'attack') {
        $game['message'] = 'Kies een geldige actie.';
        return;
    }

    $damageToOpponent = calculateDamage($game['player'], $game['opponent']);
    $game['opponent']->takeDamage($damageToOpponent);
    $game['message'] = $game['player']->getName() . ' valt aan en doet ' . $damageToOpponent . ' schade.';

    if ($game['opponent']->isDefeated()) {
        $game['winner'] = 'player';
        $game['message'] .= ' ' . $game['opponent']->getName() . ' is verslagen!';
        return;
    }

    $damageToPlayer = calculateDamage($game['opponent'], $game['player']);
    $game['player']->takeDamage($damageToPlayer);

    $game['player_team'][$game['active_player']] = $game['player'];
    $game['message'] .= ' ' . $game['opponent']->getName() . ' slaat terug en doet ' . $damageToPlayer . ' schade.';

    if ($game['player']->isDefeated()) {
        $next = null;
        foreach ($game['player_team'] as $index => $monster) {
            if (!$monster->isDefeated()) {
                $next = $index;
                break;
            }
        }

        if ($next !== null) {
            $game['active_player'] = $next;
            $game['player'] = $game['player_team'][$next];
            $game['message'] .= ' ' . $game['player']->getName() . ' neemt het over.';
        } else {
            $game['winner'] = 'opponent';
            $game['message'] .= ' Al jouw monsters zijn verslagen!';
        }
    }
}

function calculateDamage(Monster $attacker, Monster $defender): int
{
    $attack = $attacker->getAttack();
    $defense = $defender->getDefense();
    $variation = random_int(80, 120) / 100;

    return max(1, (int)round(($attack * $variation) - ($defense / 2)));
}

function normalizeGameState(array &$game): void
{
    if (!isset($game['player'], $game['opponent']) ||
        !$game['player'] instanceof Monster ||
        !$game['opponent'] instanceof Monster
    ) {
        startGame();
        $game = $_SESSION['game'];
        return;
    }

    if (!isset($game['player_team']) || !is_array($game['player_team']) || $game['player_team'] === []) {
        $game['player_team'] = [$game['player']];
        $game['active_player'] = 0;
    }

    foreach ($game['player_team'] as $index => $monster) {
        if (!$monster instanceof Monster) {
            startGame();
            $game = $_SESSION['game'];
            return;
        }
    }

    if (!isset($game['active_player']) || !isset($game['player_team'][$game['active_player']])) {
        $game['active_player'] = 0;
    }

    $game['player_team'][$game['active_player']] = $game['player'];
    $game['winner'] = $game['winner'] ?? null;
    $game['message'] = $game['message'] ?? 'Een wild monster verschijnt!';
}

function resetGame(): void
{
    startGame();
}
