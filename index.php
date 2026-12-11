<?php
require_once __DIR__ . '/config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$jour = $_GET['jour'] ?? '';
$ateliersAffiches = [];
$messageFiltre = '';

if ($jour === '' || $jour === '1' || $jour === '2') {
    foreach ($ateliers as $atelier) {
        if ($jour === '' || $atelier['jour'] === $jour) {
            $ateliersAffiches[] = $atelier;
        }
    }
} else {
    $messageFiltre = "Ce jour n'existe pas dans le programme.";
}

$nombreAteliers = count($ateliersAffiches);
$totalPlacesRestantes = 0;

foreach ($ateliersAffiches as $atelier) {
    $totalPlacesRestantes += calculerPlacesRestantes($atelier['capacite'], $atelier['inscrits']);
}

$atelierADecouvrir = null;
$i = 0;

while ($i < $nombreAteliers && $atelierADecouvrir === null) {
    $places = calculerPlacesRestantes($ateliersAffiches[$i]['capacite'], $ateliersAffiches[$i]['inscrits']);
    if ($places > 0) {
        $atelierADecouvrir = $ateliersAffiches[$i];
    }
    $i++;
}

require PROJECT_ROOT . '/fragments/en-tete.php';
?>

<h2>Programme des ateliers</h2>

<nav aria-label="Filtrer par jour">
    <a href="<?= BASE_URL ?>/index.php">Tous les jours</a>
    <?php for ($numJour = 1; $numJour <= 2; $numJour++): ?>
        <a href="<?= BASE_URL ?>/index.php?jour=<?= $numJour ?>">Jour <?= $numJour ?></a>
    <?php endfor; ?>
</nav>

<?php if ($messageFiltre !== ''): ?>
    <p><?= htmlspecialchars($messageFiltre, ENT_QUOTES, 'UTF-8') ?></p>
<?php else: ?>
    <p><?= $nombreAteliers . ' atelier(s), ' . $totalPlacesRestantes . ' place(s) restante(s) au total.' ?></p>

    <h3>Atelier à découvrir</h3>
    <?php if ($atelierADecouvrir !== null): ?>
        <p><?= htmlspecialchars($atelierADecouvrir['titre'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php else: ?>
        <p>Aucun atelier disponible pour cette sélection.</p>
    <?php endif; ?>

    <ul>
        <?php foreach ($ateliersAffiches as $atelier): ?>
            <?php $places = calculerPlacesRestantes($atelier['capacite'], $atelier['inscrits']); ?>
            <li>
                <strong><?= htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8') ?></strong>
                (Jour <?= htmlspecialchars($atelier['jour'], ENT_QUOTES, 'UTF-8') ?>) —
                <?= $places ?> place(s) restante(s) —
                <a href="<?= BASE_URL ?>/ateliers/detail.php?id=<?= htmlspecialchars($atelier['id'], ENT_QUOTES, 'UTF-8') ?>">Voir la fiche</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php include PROJECT_ROOT . '/fragments/pied.php'; ?>