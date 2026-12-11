<?php
require_once __DIR__ . '/../config.php';
require PROJECT_ROOT . '/donnees.php';
require PROJECT_ROOT . '/fonctions.php';

$id = '';
$prenom = '';
$quantiteSaisie = '';
$erreur = '';
$succes = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
} else {
    $id = $_GET['id'] ?? '';
}

$atelier = null;
if (is_string($id) && $id !== '') {
    $atelier = trouverAtelierParId($ateliers, $id);
}

if ($atelier === null) {
    http_response_code(404);
}

// Traitement du formulaire lors de l'envoi en POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $atelier !== null) {
    $placesRestantes = calculerPlacesRestantes($atelier['capacite'], $atelier['inscrits']);

    $prenomRecu = $_POST['prenom'] ?? '';
    if (is_string($prenomRecu)) {
        $prenom = trim($prenomRecu);
    }

    $quantiteSaisie = $_POST['places'] ?? '';
    $quantiteEntier = (int) $quantiteSaisie;

    // Vérifications des règles de rejet
    if ($placesRestantes <= 0) {
        $erreur = 'Cet atelier est complet.';
    } elseif ($prenom === '') {
        $erreur = 'Veuillez saisir votre prénom.';
    } elseif (!is_string($quantiteSaisie) || (string) $quantiteEntier !== trim($quantiteSaisie) || $quantiteEntier < 1 || $quantiteEntier > 3) {
        $erreur = 'Le nombre de places doit être un entier compris entre 1 et 3.';
    } elseif ($quantiteEntier > $placesRestantes) {
        $erreur = 'Il reste seulement ' . $placesRestantes . ' place(s) pour cet atelier.';
    } else {
        $succes = true;
    }
}

require PROJECT_ROOT . '/fragments/en-tete.php';
?>

<?php if ($atelier === null): ?>
    <h2>Atelier introuvable</h2>
    <p>Impossible de s'inscrire : cet atelier n'existe pas.</p>
<?php else: ?>
    <h2>Demande de participation : <?= htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8') ?></h2>

    <?php if ($erreur !== ''): ?>
        <p><strong>Erreur :</strong> <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($succes): ?>
        <h3>Récapitulatif de votre demande</h3>
        <ul>
            <li>Prénom : <?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?></li>
            <li>Atelier : <?= htmlspecialchars($atelier['titre'], ENT_QUOTES, 'UTF-8') ?></li>
            <li>Nombre de places demandées : <?= htmlspecialchars((string) $quantiteEntier, ENT_QUOTES, 'UTF-8') ?></li>
        </ul>
    <?php else: ?>
        <form action="<?= BASE_URL ?>/ateliers/participation.php" method="post">
            <input type="hidden" name="id" value="<?= htmlspecialchars($atelier['id'], ENT_QUOTES, 'UTF-8') ?>">

            <p>
                <label for="prenom">Votre prénom :</label>
                <input id="prenom" name="prenom" type="text" value="<?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?>" required>
            </p>

            <p>
                <label for="places">Nombre de places (1 à 3) :</label>
                <input id="places" name="places" type="text" value="<?= htmlspecialchars((string) $quantiteSaisie, ENT_QUOTES, 'UTF-8') ?>" required>
            </p>

            <button type="submit">Envoyer la demande</button>
        </form>
    <?php endif; ?>
<?php endif; ?>

<?php include PROJECT_ROOT . '/fragments/pied.php'; ?>