<?php
require_once __DIR__ . '/src/game.php';
session_start();

if (!isset($_SESSION['game'])) {
    startGame();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    handleAction($_POST);
}

$game = $_SESSION['game'];
$player = $game['player'];
$opponent = $game['opponent'];
?>
<!doctype html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Monster Battle Academy</title>
<link rel="stylesheet" href="public/style.css">
</head>
<body>
<main class="game-shell">
  <header class="game-header"><div><span class="eyebrow">Monster Battle Academy</span><h1>Battle Arena</h1><p>Bouw deze game zelf verder met PHP!</p></div><div class="round-label">TRAINER BATTLE</div></header>
  <div class="arena">
    <section class="fighter opponent" aria-label="Tegenstander">
      <div class="health-card"><strong><?= htmlspecialchars($opponent->getName(), ENT_QUOTES, 'UTF-8') ?></strong><div class="health-track"><div class="health-fill" style="width:<?= max(0,min(100,(int)($opponent->getHp() / max(1,$opponent->getMaxHp()) * 100))) ?>%"></div></div><small><?= $opponent->getHp() ?> / <?= $opponent->getMaxHp() ?> HP</small></div>
      <div class="pokemon-sprites">
        <img class="monster-image" src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/<?= $opponent->getPokemonId() ?>.png" alt="<?= htmlspecialchars($opponent->getName(), ENT_QUOTES, 'UTF-8') ?>">
      </div>
    </section>
    <section class="fighter player" aria-label="Jouw monster">
      <div class="pokemon-sprites">
        <img class="monster-image" src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/back/<?= $player->getPokemonId() ?>.png" alt="<?= htmlspecialchars($player->getName(), ENT_QUOTES, 'UTF-8') ?>">
      </div>
      <div class="health-card"><strong><?= htmlspecialchars($player->getName(), ENT_QUOTES, 'UTF-8') ?></strong><div class="health-track"><div class="health-fill" style="width:<?= max(0,min(100,(int)($player->getHp() / max(1,$player->getMaxHp()) * 100))) ?>%"></div></div><small><?= $player->getHp() ?> / <?= $player->getMaxHp() ?> HP</small></div>
    </section>
  </div>
  <section class="team" aria-label="Jouw team">
    <?php foreach ($game['player_team'] as $index => $monster): ?>
      <?php $isActive = $index === $game['active_player']; ?>
      <div class="team-member<?= $isActive ? ' active' : '' ?><?= $monster->isDefeated() ? ' defeated' : '' ?>">
        <img src="https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/<?= $monster->getPokemonId() ?>.png" alt="">
        <div>
          <strong><?= htmlspecialchars($monster->getName(), ENT_QUOTES, 'UTF-8') ?></strong>
          <div class="health-track"><div class="health-fill" style="width:<?= (int)($monster->getHp() / $monster->getMaxHp() * 100) ?>%"></div></div>
          <small><?= $monster->getHp() ?> / <?= $monster->getMaxHp() ?> HP<?= $monster->isDefeated() ? ' · Verslagen' : ($isActive ? ' · Actief' : '') ?></small>
        </div>
      </div>
    <?php endforeach; ?>
  </section>
  <section class="controls"><div class="battle-log" aria-live="polite"><strong>BATTLE LOG</strong><p><?= htmlspecialchars((string)$game['message'], ENT_QUOTES, 'UTF-8') ?></p></div>
  <form class="actions" method="post"><button type="submit" name="action" value="attack" class="primary">⚡ Aanvallen</button><button type="submit" name="action" value="switch">↔ Wisselen</button><button type="submit" name="action" value="reset">↻ Opnieuw</button></form></section>
  <p class="hint">De battle gebruikt Monster-objecten voor HP, aanval en wissels.</p>
</main>
</body>
</html>