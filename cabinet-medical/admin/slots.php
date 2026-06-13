<?php
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../includes/db.php';

//Protection yaenni seulement l'admin !
verifierAdmin();

$succes = '';
$erreur = '';

//Traitement : ajouter un créneau
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // isset() vérifie si le bouton "ajouter" a été cliqué
    if (isset($_POST['ajouter'])) {
        $date  = $_POST['date'];
        $heure = $_POST['heure'];
        $doctor_id = $_POST['doctor_id'];

        if (empty($date) || empty($heure) || empty($doctor_id)){
            $erreur = "Tous les champs sont obligatoires !";
        } else {
            //Vérifier si ce créneau existe déjà pour ce médecin
            $stmt = $pdo->prepare("
                SELECT id FROM slots 
                WHERE date = ? AND heure = ? AND doctor_id = ?
            ");
            $stmt->execute([$date, $heure, $doctor_id]);

            if ($stmt->fetch()) {
                $erreur = "Ce créneau existe déjà pour ce médecin !";
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO slots (date, heure, doctor_id, disponible) 
                    VALUES (?, ?, ?, 1)
                ");
                $stmt->execute([$date, $heure, $doctor_id]);
                $succes = "Créneau ajouté avec succès !";
            }
        }
    }

    // Traitement : supprimer un créneau
    if (isset($_POST['supprimer'])) {
        $id = $_POST['slot_id'];

        $stmt = $pdo->prepare("DELETE FROM slots WHERE id = ?");
        $stmt->execute([$id]);
        $succes = "Créneau supprimé !";
    }
}

//Récupérer tous les créneaux avec le nom de médecin
$stmt = $pdo->prepare("
    SELECT slots.*, doctors.name AS doctor_name, doctors.specialite
    FROM slots
    JOIN doctors ON slots.doctor_id = doctors.id
    ORDER BY slots.date, slots.heure
");
$stmt->execute();
$slots = $stmt->fetchAll();

//Récupérer tous les médecins pour le formulaire
$stmt = $pdo->prepare("SELECT * FROM doctors ORDER BY name");
$stmt->execute();
$doctors = $stmt->fetchAll();

//Compter disponibles et pris
$dispo = 0;
$pris  = 0;
foreach ($slots as $slot) {
    if ($slot['disponible'] == 1) $dispo++;
    else $pris++;
}
?>

<div class="container mt-5">
    <h2>📅 Gérer les créneaux</h2>
    <a href="/cabinet-medical/admin/index.php" class="btn btn-secondary mb-3">
        ← Retour
    </a>

    <!-- MINI STATISTIQUES -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-service card-blue text-center py-3">
                <h3 class="fw-bold text-primary"><?php echo count($slots); ?></h3>
                <p class="mb-0 text-muted">Total créneaux</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-service card-green text-center py-3">
                <h3 class="fw-bold" style="color:#2e7d32;"><?php echo $dispo; ?></h3>
                <p class="mb-0 text-muted">Disponibles</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-service card-pink text-center py-3">
                <h3 class="fw-bold" style="color:#c62828;"><?php echo $pris; ?></h3>
                <p class="mb-0 text-muted">Pris</p>
            </div>
        </div>
    </div>


    <?php if ($succes): ?>
        <div class="alert alert-success"><?php echo $succes; ?></div>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <div class="alert alert-danger"><?php echo $erreur; ?></div>
    <?php endif; ?>

    <div class="row">

        <!-- Colonne gauche : formulaire ajouter -->
        <div class="col-md-4">
            <div class="card-service" style="background-color: white;">
                <h5 class="mb-4"><strong>➕ Ajouter un créneau</strong></h5>


                    <form method="POST">

                        <div class="mb-3">
                        <label class="fw-bold">Médecin</label>
                        <select name="doctor_id" 
                                class="form-control mt-1" required>
                            <option value="">
                                -- Choisir un médecin --
                            </option>
                            <?php foreach ($doctors as $doctor): ?>
                                <option value="<?php echo $doctor['id']; ?>">
                                    <?php echo $doctor['name']; ?> 
                                    — <?php echo $doctor['specialite']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Date</label>
                        <input type="date" name="date" 
                               class="form-control mt-1" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Heure</label>
                        <input type="time" name="heure" 
                               class="form-control mt-1" required>
                    </div>
                    <!-- name="ajouter" → permet de savoir quel bouton a été cliqué -->
                    <button type="submit" name="ajouter" 
                            class="btn btn-hero w-100">
                        Ajouter le créneau
                    </button>
                </form>
            </div>
        </div>

        <!-- Colonne droite : liste des créneaux -->
        <div class="col-md-8">
            <div class="card p-4">
                <h5 class="mb-4"><strong>📋 Liste des créneaux</strong></h5>
                
                <?php if (empty($slots)): ?>
                    <div class="text-center py-4">
                        <div style="font-size:3rem;">📭</div>
                        <p class="text-muted">Aucun créneau créé pour le moment.</p>
                    </div>
                <?php else: ?>
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Médecin</th>
                                <th>spécialité</th>
                                <th>Date</th>
                                <th>Heure</th>
                                <th>Statut</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($slots as $slot): ?>
                                <tr>
                                    <td><?php echo $slot['doctor_name']; ?></td>
                                    <td><?php echo $slot['specialite']; ?></td>
                                    <td><?php echo $slot['date']; ?></td>
                                    <td><?php echo $slot['heure']; ?></td>
                                    <td>
                                        <?php if ($slot['disponible'] == 1): ?>
                                            <span class="badge bg-success">
                                                ✅ Disponible
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">
                                                ❌ Pris
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <!-- Formulaire suppression -->
                                        <!-- chaque ligne a son propre formulaire -->
                                        <form method="POST" 
                                              style="display:inline">
                                            <!-- input hidden → envoie l'id sans l'afficher -->
                                            <input type="hidden" 
                                                   name="slot_id" 
                                                   value="<?php echo $slot['id']; ?>">
                                            <button type="submit" 
                                                    name="supprimer" 
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Supprimer ce créneau ?')">
                                                🗑️ Supprimer
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>