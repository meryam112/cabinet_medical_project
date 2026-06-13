
<?php //évite l'erreur si session déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cabinet Médical</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/cabinet-medical/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="/cabinet-medical/index.php">
            Cabinet Médical
        </a>

        <!-- bouton mobile -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <!-- pages publiques -->
                <li class="nav-item">
                    <a class="nav-link" href="/cabinet-medical/index.php">
                        Accueil
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/cabinet-medical/doctors.php">
                        Nos Médecins
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/cabinet-medical/contact.php">
                        Contact
                    </a>
                </li>


                <?php if(isset($_SESSION['user_id'])): ?>
                    <!-- utilisateur connecté -->
                     
                    <?php if($_SESSION['role'] === 'admin'): ?>
                        <!-- si c'est l'admin -->
                        <li class="nav-item">
                            <a class="nav-link" href="/cabinet-medical/admin/index.php">
                                Dashboard Admin
                            </a>
                        </li>
                    <?php else: ?>
                        <!-- si c'est un patient -->
                        <li class="nav-item">
                            <a class="nav-link" href="/cabinet-medical/dashboard.php">
                                Mes rendez-vous
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/cabinet-medical/logout.php">
                            Déconnexion
                        </a>
                    </li>

                <?php else: ?>
                    <!-- utilisateur non connecté -->
                    <li class="nav-item">
                        <a class="nav-link" href="/cabinet-medical/login.php">
                            Connexion
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/cabinet-medical/register.php">
                            Inscription
                        </a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>