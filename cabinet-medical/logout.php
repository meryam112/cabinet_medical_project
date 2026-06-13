<?php
// On démarre la session pour pouvoir la détruire
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// session_destroy() pour supprime toutes les données de session
session_destroy();

// Rediriger vers la page de connexion
header('Location: /cabinet-medical/login.php');
exit();
?>