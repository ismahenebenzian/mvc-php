<?php
/** @var string $errorMessage */

$title = 'Erreur';
?>

<?php ob_start(); ?>

<h1>Le super blog de l'AVBN !</h1>

<h2>Une erreur est survenue</h2>

<p>
    <?= htmlspecialchars($errorMessage) ?>
</p>

<p>
    <a href="index.php">Retour à la page d'accueil</a>
</p>

<?php $content = ob_get_clean(); ?>

<?php require('layout.php'); ?>