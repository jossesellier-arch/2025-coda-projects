<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jeu Pierre, Feuille, Ciseaux</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 40px;
        }
        .choices, .result {
            margin: 20px 0;
            font-size: 1.2rem;
        }
        button {
            margin: 10px;
            padding: 10px 20px;
            font-size: 1rem;
            cursor: pointer;
        }
    </style>
</head>
<body>

<?php
$player = $_GET['player'] ?? null;

$games = intval($_GET['games'] ?? 0);
$wins = intval($_GET['wins'] ?? 0);
$losses = intval($_GET['losses'] ?? 0);
$ties = intval($_GET['ties'] ?? 0);

$choices = ['pierre', 'feuille', 'ciseaux'];
$phpChoice = $choices[array_rand($choices)];

$result = '';

if ($player === null) {
    $displayPlayer = 'Veuillez faire un choix.';
    $displayPhp = '-';
    $result = '-';
} else {
    $displayPlayer = ucfirst($player);
    $displayPhp = ucfirst($phpChoice);
    $games++;

    if ($player === $phpChoice) {
        $result = 'Égalité';
        $ties++;
    } elseif (
            ($player === 'pierre' && $phpChoice === 'ciseaux') ||
            ($player === 'feuille' && $phpChoice === 'pierre') ||
            ($player === 'ciseaux' && $phpChoice === 'feuille')
    ) {
        $result = 'Gagné !';
        $wins++;
    } else {
        $result = 'Perdu !';
        $losses++;
    }
}
?>

<h1>Jeu Pierre, Feuille, Ciseaux</h1>

<div class="choices">
    <p>Votre choix : <span id="playerChoice"><?= $displayPlayer ?></span></p>
    <p>Choix de PHP : <span id="phpChoice"><?= ucfirst($displayPhp) ?></span></p>
</div>

<div class="result">
    <p>Résultat : <span id="result"><?= $result ?></span></p>
</div>

<div class="stats">
    <h2>Statistiques</h2>
    <p>Parties jouées : <?= $games ?></p>
    <p>Victoires du joueur : <?= $wins ?></p>
    <p>Victoires de PHP : <?= $losses ?></p>
    <p>Égalités : <?= $ties ?></p>
</div>

<div class="buttons">
    <a href="?player=pierre&games=<?= $games ?>&wins=<?= $wins ?>&losses=<?= $losses ?>&ties=<?= $ties ?>"><button>Pierre</button></a>
    <a href="?player=feuille&games=<?= $games ?>&wins=<?= $wins ?>&losses=<?= $losses ?>&ties=<?= $ties ?>"><button>Feuille</button></a>
    <a href="?player=ciseaux&games=<?= $games ?>&wins=<?= $wins ?>&losses=<?= $losses ?>&ties=<?= $ties ?>"><button>Ciseaux</button></a>
</div>

<div class="buttons">
    <a href="?player=Pierre"><button>Pierre</button></a>
    <a href="?player=Feuille"><button>Feuille</button></a>
    <a href="?player=Ciseaux"><button>Ciseaux</button></a>
</div>

<a href=""><button>Réinitialiser</button></a>()">Réinitialiser</button>

<?php
$player = $_GET['player'] ?? null;
$choices = ['pierre', 'feuille', 'ciseaux'];
$phpChoice = $choices[array_rand($choices)];
$result = '';

if ($player === null) {
    $displayPlayer = 'Veuillez faire un choix.';
    $displayPhp = '-';
    $result = '-';
} else {
    $displayPlayer = $player;
    $displayPhp = $phpChoice;

    if ($player === $phpChoice) {
        $result = 'Égalité';
    } elseif (
            ($player === 'Pierre' && $phpChoice === 'Ciseaux') ||
            ($player === 'Feuille' && $phpChoice === 'Pierre') ||
            ($player === 'Ciseaux' && $phpChoice === 'Feuille')
    ) {
        $result = 'Gagné !';
    } else {
        $result = 'Perdu !';
    }
}
?>
</body>
</html>


