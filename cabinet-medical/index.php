<?php require_once 'includes/header.php'; ?>

<div class="container">

    <!-- HERO SECTION -->
    <div class="hero-section">   <!-- titre + image + boutons -->
        <div class="row align-items-center">

            <!-- Texte gauche 50%-->
            <div class="col-md-6" style="position:relative; z-index:1;">
                <h1>Bienvenue au Cabinet<br>
                    <span style="color:#2196F3;">Al Shifa</span> —
                    Votre Santé, Simplifiée.
                </h1>
                <p class="mt-3">
                    Prenez rendez-vous rapidement et facilement
                    avec nos spécialistes.
                </p>

                <?php if(isset($_SESSION['user_id'])): ?> <!---si l’utilisateur est connecté ?-->
                    <a href="/cabinet-medical/dashboard.php" 
                       class="btn btn-hero mt-3">
                        📅 Mes rendez-vous
                    </a>
                <?php else: ?>
                    <a href="/cabinet-medical/register.php" 
                       class="btn btn-hero mt-3">
                        📅 Prendre un Rendez-vous
                    </a>
                    <a href="/cabinet-medical/login.php" 
                       class="btn btn-outline-primary mt-3 ms-2"
                       style="border-radius:30px; padding:12px 30px;">
                        Se Connecter
                    </a>
                <?php endif; ?>
            </div>

            <!-- Image droite -->
            <div class="col-md-6 text-center">
                <img src="assets/images/doctor_img.png"
                class="img-fluid doctor-image">
            </div>

        </div>
    </div>

    <!-- CARDS SERVICES -->
    <div class="row mt-2 g-4">
        <div class="col-md-4">
            <a href="/cabinet-medical/doctors.php"
               style="text-decoration: none; color:inherit;">
            <div class="card-service card-blue">
                <div class="d-flex align-items-center mb-2">
                <div class="card-icon me-2">👨‍⚕️</div>
                <h5><strong>Vos Médecins</strong></h5>
                </div>
                <p class="text-muted">
                    Trouvez et choisissez le spécialiste
                    adapté à vos besoins.
                </p>
            </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="/cabinet-medical/slots.php"
               style="text-decoration: none; color:inherit;">
            <div class="card-service card-green">
                <div class="d-flex align-items-center mb-2">
                <div class="card-icon me-2">📅</div>
                <h5><strong>Créneaux Disponibles</strong></h5>
                </div>
                <p class="text-muted">
                    Consultez l'agenda en temps réel
                    et réservez instantanément.
                </p>
            </a>
            </div>
        </div>
        <div class="col-md-4">
            <a href="/cabinet-medical/login.php" 
               style="text-decoration: none; color:inherit;">
            <div class="card-service card-pink">
                <div class="d-flex align-items-center mb-2">
                <div class="card-icon me-2">📋</div>
                <h5><strong>Suivi de Rendez-vous</strong></h5>
                </div>
                <p class="text-muted">
                    Consultez et gérez vos rendez-vous
                    en toute simplicité.
                </p>
            </a>
            </div>
        </div>
    </div>

    <!-- SECTION RESERVATION --> 
    <div class="section-rdv mt-5 text-center"> <!--pousser l’utilisateur à s’inscrire-->
        <h3>🏥 Réservez Votre Consultation en Ligne</h3>
        <p class="text-muted mt-2">
            Créez un compte gratuit et prenez rendez-vous en quelques clics
        </p>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="/cabinet-medical/register.php" 
               class="btn btn-hero mt-3">
                Commencer maintenant →
            </a>
        <?php else: ?>
            <a href="/cabinet-medical/dashboard.php" 
               class="btn btn-hero mt-3">
                Voir mes rendez-vous →
            </a>
        <?php endif; ?>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>