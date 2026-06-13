<?php require_once 'includes/header.php';
      require_once 'includes/db.php'; ?>

<div class="container mt-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">📅 Créneaux Disponibles</h2>
        <p class="text-muted">Consultez nos disponibilités et réservez votre consultation</p>
    </div>

    <?php
    // Récupérer créneaux avec info médecin
    $stmt = $pdo->prepare("
        SELECT slots.*, doctors.name AS doctor_name, 
               doctors.specialite, doctors.horaires
        FROM slots
        JOIN doctors ON slots.doctor_id = doctors.id
        WHERE slots.disponible = 1
        ORDER BY slots.date, slots.heure
    ");
    $stmt->execute();
    $slots = $stmt->fetchAll();
    ?>

    <?php if (empty($slots)): ?>
        <div class="text-center py-5">
            <div style="font-size:4rem;">📭</div>
            <h5 class="text-muted mt-3">Aucun créneau disponible pour le moment.</h5>
            <p class="text-muted">Revenez bientôt !</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($slots as $slot): ?>
                <div class="col-md-4">
                    <div class="card-service text-center" style="background-color: #ded5e4; border-top: 3px solid #814481;">
                        <!-- Info médecin -->
                        <div class="d-flex align-items-center mb-3">
                            <div style="font-size:2rem;" class="me-2">👨‍⚕️</div>
                            <div>
                                <h6 class="fw-bold mb-0">
                                    <?php echo $slot['doctor_name']; ?>
                                </h6>
                                <small class="text-muted">
                                    <?php echo $slot['specialite']; ?>
                                </small>
                            </div>
                        </div>
                        <hr>
                        <!-- Info créneau -->
                        <p class="mb-1">📅 <strong><?php echo $slot['date']; ?></strong></p>
                        <p class="mb-3">🕐 <strong><?php echo $slot['heure']; ?></strong></p>
                        <span class="badge bg-success mb-3">✅ Disponible</span>
                        <br>

                        <!-- Bouton selon connexion -->
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="/cabinet-medical/dashboard.php" 
                               class="btn btn-hero mt-2 w-100">
                                Réserver →
                            </a>
                        <?php else: ?>
                            <a href="/cabinet-medical/register.php" 
                               class="btn btn-hero mt-2 w-100">
                                S'inscrire pour réserver →
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Section bas -->
        <div class="section-rdv mt-5 text-center">
            <?php if (!isset($_SESSION['user_id'])): ?>
                <h4 class="fw-bold">Vous avez un compte ?</h4>
                <p class="text-muted">Connectez-vous pour réserver directement</p>
                <a href="/cabinet-medical/login.php" 
                   class="btn btn-hero mt-2">
                    Se connecter →
                </a>
            <?php else: ?>
                <h4 class="fw-bold">Prêt à réserver ?</h4>
                <p class="text-muted">Allez sur votre espace patient</p>
                <a href="/cabinet-medical/dashboard.php" 
                   class="btn btn-hero mt-2">
                    Mon espace →
                </a>
            <?php endif; ?>
        </div>

    <?php endif; ?>

</div>

<?php require_once 'includes/footer.php'; ?>