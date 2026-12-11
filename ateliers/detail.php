<?php
require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$id = $_GET['id'] ?? '';
$atelier = null;

if (is_string($id) && $id !== '') {
    $atelier = trouverAtelierParId($ateliers, $id);
}

if ($atelier === null) {
    http_response_code(404);
}

require PROJECT_ROOT . '/fragments/en-tete.php';
?>

<?php if ($atelier === null): ?>
    <h2>Atelier introuvable</h2>
    <p>L'atelier demandé n'existe pas ou l'identifiant est manquant.</p>
<?php else: ?>
    <?php
    $places = calculerPlacesRestantes($atelier['capacite'], $atelier['inscrits']);
    $statut = obtenirStatut($places);
    ?>
    <h2><?= htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8') ?></h2>
    <p>Jour : <?= htmlspecialchars($atelier['jour'], ENT_QUOTES, 'UTF-8') ?></p>
    <p>Places restantes : <?= $places ?></p>
    <p>Statut : <?= htmlspecialchars($statut, ENT_QUOTES, 'UTF-8') ?></p>

    <?php if ($places > 0): ?>
        <p>
            <a href="<?= BASE_URL ?>/ateliers/participation.php?id=<?= htmlspecialchars($atelier['id'], ENT_QUOTES, 'UTF-8') ?>">
                Demander à participer
            </a>
        </p>
    <?php endif; ?>
<?php endif; ?>

<?php include PROJECT_ROOT . '/fragments/pied.php'; ?>