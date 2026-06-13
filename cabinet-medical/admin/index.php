<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../includes/db.php';

verifierAdmin();

//les Statistiques
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM users WHERE role = 'patient'");
$stmt->execute();
$nbPatients = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM slots WHERE disponible = 1");
$stmt->execute();
$nbSlots = $stmt->fetch()['total'];

$stmt = $pdo->prepare("
    SELECT COUNT(*) as total FROM appointments 
    JOIN slots ON appointments.slot_id = slots.id
    WHERE slots.date = CURDATE()
"); //CURDATE() : fct qui retourne la date d'aujoud'hui !
$stmt->execute();
$nbAujourdhui = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM appointments");
$stmt->execute();
$nbRdvTotal = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM doctors");
$stmt->execute();
$nbDoctors = $stmt->fetch()['total'];
?>

<div class="container mt-5">

    <!-- TITRE -->
    <div class="mb-5">
        <h2 class="fw-bold">🏥 Tableau de bord</h2>
        <p class="text-muted">
            Bienvenue, <strong><?php echo $_SESSION['name']; ?></strong> ! 
            Voici un aperçu du cabinet aujourd'hui.
        </p>
    </div>

    <!-- STATISTIQUES -->
    <div class="row g-3 mb-5">

        <div class="col-md-3">
            <div class="card-stat card-stat-blue">
                <div style="font-size:2.5rem;">👥</div>
                <h2 class="fw-bold text-primary mt-2"><?php echo $nbPatients; ?></h2>
                <p class="text-muted mb-0">Patients inscrits</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stat card-stat-green">
                <div style="font-size:2.5rem;">👨‍⚕️</div>
                <h2 class="fw-bold mt-2" style="color:#4caf50;"><?php echo $nbDoctors; ?></h2>
                <p class="text-muted mb-0">Médecins</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stat card-stat-orange">
                <div style="font-size:2.5rem;">📅</div>
                <h2 class="fw-bold mt-2" style="color:#ff9800;"><?php echo $nbSlots; ?></h2>
                <p class="text-muted mb-0">Créneaux disponibles</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stat card-stat-pink">
                <div style="font-size:2.5rem;">📋</div>
                <h2 class="fw-bold mt-2" style="color:#e91e63;"><?php echo $nbRdvTotal; ?></h2>
                <p class="text-muted mb-0">Total rendez-vous</p>
            </div>
        </div>

    </div>

    <!-- RDV AUJOURD'HUI -->
    <div class="mb-5 p-4"
         style="background: linear-gradient(135deg, #e3f2fd, #e8f5e9);
                border-radius:15px;">
        <div class="d-flex align-items-center">
            <div style="font-size:2.5rem;" class="me-3">🕐</div>
            <div>
                <h5 class="fw-bold mb-1">Rendez-vous aujourd'hui</h5>
                <h2 class="fw-bold  mb-0" style="color: #be416b;">
                    <?php echo $nbAujourdhui; ?> rendez-vous
                </h2>
            </div>
        </div>
    </div>

    <!-- ACTIONS -->
    <h5 class="fw-bold mb-4">⚡ Actions rapides</h5>
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card-action">

                <div class="d-flex align-items-center mb-3">
                    <div class="card-action-icon icon-blue">📅</div>
                    <h5 class="mb-0 fw-bold">Créneaux</h5>
                </div>
                <p class="text-muted">
                    Ajoutez ou supprimez des créneaux
                    horaires pour les consultations.
                </p>
                <a href="/cabinet-medical/admin/slots.php"
                   class="btn btn-hero mt-auto">
                    Gérer les créneaux →
                </a>
            </div>

        </div>

        <div class="col-md-4">
            <div class="card-action">

                <div class="d-flex align-items-center mb-3">
                    <div class="card-action-icon icon-green">📋</div>
                    <h5 class="mb-0 fw-bold">Rendez-vous</h5>
                </div>
                <p class="text-muted">
                    Consultez et gérez tous les
                    rendez-vous des patients.
                </p>
                <a href="/cabinet-medical/admin/appointments.php"
                   class="btn btn-hero mt-auto">
                    Voir les rendez-vous →
                </a>
            </div>

        </div>

        <div class="col-md-4">
            <div class="card-action">

                <div class="d-flex align-items-center mb-3">
                    <div class="card-action-icon icon-pink">👨‍⚕️</div>
                    <h5 class="mb-0 fw-bold">Médecins</h5>
                </div>
                <p class="text-muted">
                    Ajoutez ou supprimez des médecins
                    du cabinet.
                </p>
                <a href="/cabinet-medical/admin/doctors.php"
                   class="btn btn-hero mt-auto">
                    Gérer les médecins →
                </a>
            </div>
            
        </div>

    </div>
</div>

<?php require_once '../includes/footer.php'; ?>