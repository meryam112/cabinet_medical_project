<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../includes/db.php';

verifierAdmin();

$succes = '';

//Annuler un rendez-vous
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['annuler'])) {
    $id = $_POST['rdv_id'];
    $stmt = $pdo->prepare("UPDATE appointments SET statut = 'annule' WHERE id = ?");
    $stmt->execute([$id]);

    //Remettre le créneau disponible
    $stmt = $pdo->prepare("
        UPDATE slots SET disponible = 1 
        WHERE id = (SELECT slot_id FROM appointments WHERE id = ?)
    ");
    $stmt->execute([$id]);
    $succes = "Rendez-vous annulé !";
}

//Récupérer tous les rdv avec infos patient et créneau et médcin
$stmt = $pdo->prepare("
    SELECT 
        appointments.id,
        appointments.motif,
        appointments.statut,
        slots.date,
        slots.heure,
        users.name AS patient_name,
        users.email AS patient_email,
        doctors.name AS doctor_name,
        doctors.specialite
    FROM appointments
    JOIN slots ON appointments.slot_id = slots.id
    JOIN users ON appointments.patient_id = users.id
    JOIN doctors ON slots.doctor_id = doctors.id
    ORDER BY slots.date DESC, slots.heure DESC
");
$stmt->execute();
$rdvs = $stmt->fetchAll();

//Compter par statut
$confirmes = 0;
$annules   = 0;
foreach ($rdvs as $rdv) {
    if ($rdv['statut'] === 'confirme') $confirmes++;
    else $annules++;
}
?>

<div class="container mt-5">

    <h2>📋 Tous les Rendez-vous</h2>
    <a href="/cabinet-medical/admin/index.php" class="btn btn-secondary mb-3">
        ← Retour
    </a>


    <!-- MINI STATISTIQUES -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-service card-blue text-center py-3">
                <h3 class="fw-bold text-primary"><?php echo count($rdvs); ?></h3>
                <p class="mb-0 text-muted">Total rendez-vous</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-service card-green text-center py-3">
                <h3 class="fw-bold" style="color:#2e7d32;"><?php echo $confirmes; ?></h3>
                <p class="mb-0 text-muted">Confirmés</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-service card-pink text-center py-3">
                <h3 class="fw-bold" style="color:#c62828;"><?php echo $annules; ?></h3>
                <p class="mb-0 text-muted">Annulés</p>
            </div>
        </div>
    </div>

    <?php if ($succes): ?>
        <div class="alert alert-success"><?php echo $succes; ?></div>
    <?php endif; ?>

    <!-- TABLEAU -->
    <div class="card p-4">
        <h5 class="mb-4"><strong>📋 Liste des rendez-vous</strong></h5>

        <?php if (empty($rdvs)): ?>
            <div class="text-center py-4">
                <div style="font-size:3rem;">📭</div>
                <p class="text-muted">Aucun rendez-vous pour le moment.</p>
            </div>
        <?php else: ?>
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Patient</th>
                        <th>Email</th>
                        <th>Médecin</th>
                        <th>spécialité</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Motif</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rdvs as $rdv): ?>
                        <tr>
                            <td><?php echo $rdv['patient_name']; ?></td>
                            <td><?php echo $rdv['patient_email']; ?></td>
                            <td><?php echo $rdv['doctor_name']; ?></td>
                            <td><?php echo $rdv['specialite']; ?></td>
                            <td><?php echo $rdv['date']; ?></td>
                            <td><?php echo $rdv['heure']; ?></td>
                            <td><?php echo $rdv['motif']; ?></td>
                            <td>
                                <?php if ($rdv['statut'] === 'confirme'): ?>
                                    <span class="badge bg-success">✅ Confirmé</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">❌ Annulé</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($rdv['statut'] === 'confirme'): ?>
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" 
                                               name="rdv_id" 
                                               value="<?php echo $rdv['id']; ?>">
                                        <button type="submit" 
                                                name="annuler"
                                                class="btn btn-danger btn-sm"
                                                style="border-radius:20px;"
                                                onclick="return confirm('Annuler ce rendez-vous ?')">
                                            Annuler
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

</div>

<?php require_once '../includes/footer.php'; ?>