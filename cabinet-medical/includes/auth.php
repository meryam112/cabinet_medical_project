<?php

// Démarre la session si pas encore démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//Fonction pour vérifier si connecté
function verifierConnexion() {
    // Si pas de user_id dans la session, yaeni pas connecté
    if (!isset($_SESSION['user_id'])) {
        header('Location: /cabinet-medical/login.php');
        exit();
    }
}
// Fonction pour vérifier si c'est un admin
function verifierAdmin() {
    verifierConnexion(); //D'abord vérifier si connecté
    if ($_SESSION['role'] !== 'admin') {
        header('Location: /cabinet-medical/login.php');
        exit();
    }
}
// Fonction pour vérifier si c'est un patient
function verifierPatient() {
    verifierConnexion(); // D'abord vérifier si connecté
    if ($_SESSION['role'] !== 'patient') {
        header('Location: /cabinet-medical/login.php');
        exit();
    }
}
?>