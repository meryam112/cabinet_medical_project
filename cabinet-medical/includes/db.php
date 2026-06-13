<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'cabinet_medical');
define('DB_USER', 'root');
define('DB_PASS', '');

//cree connection l mysql
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=3307;dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS
    );

    // Si erreur SQL : PHP lance une exception (on peut la voir)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Résultats sous forme de tableau associatif : $row['name'] au lieu de $row[0]
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Si connexion échoue → on arrête tout et on affiche l'erreur
    die("Erreur de connexion : " . $e->getMessage());
}
?>
