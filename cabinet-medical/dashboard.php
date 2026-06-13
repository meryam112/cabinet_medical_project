<?php
require_once 'includes/auth.php';
require_once 'includes/header.php';
require_once 'includes/db.php';

verifierPatient();

//Récupérer les créneaux disponibles avec medcin + specialite
$stmt = $pdo->prepare("
    SELECT slots.*, doctors.name AS doctor_name, doctors.specialite
    FROM slots
    JOIN doctors ON slots.doctor_id = doctors.id
    WHERE slots.disponible = 1
    ORDER BY slots.date, slots.heure
");
$stmt->execute();
$slots = $stmt->fetchAll();

//Récupérer les rendez-vous du patient connecté
$stmt = $pdo->prepare("
    SELECT appointments.*, slots.date, slots.heure,
           doctors.name AS doctor_name, doctors.specialite
    FROM appointments
    JOIN slots ON appointments.slot_id = slots.id
    JOIN doctors ON slots.doctor_id = doctors.id
    WHERE appointments.patient_id = ?
    ORDER BY slots.date, slots.heure
");
$stmt->execute([$_SESSION['user_id']]);
$mesRdv = $stmt->fetchAll();

//récupérer toutes les spécialités et médecins pour les filtres :

//Récupérer les spécialités uniques
$stmt = $pdo->prepare("SELECT DISTINCT specialite FROM doctors ORDER BY specialite");
$stmt->execute();
$specialites = $stmt->fetchAll();

//Récupérer tous les médecins
$stmt = $pdo->prepare("SELECT * FROM doctors ORDER BY name");
$stmt->execute();
$doctors = $stmt->fetchAll();

//Compter rdv confirmés et annulés du patient
$confirmes = 0;
$annules   = 0;
foreach ($mesRdv as $rdv) {
    if ($rdv['statut'] === 'confirme') $confirmes++;
    else $annules++;
}

$succes = '';
$erreur = '';

//Traitement quand le patient prend un rdv
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slot_id = $_POST['slot_id'];
    $motif   = trim($_POST['motif']);

    //Vérifier que le créneau est encore disponible
    $stmt = $pdo->prepare("SELECT * FROM slots WHERE id = ? AND disponible = 1");
    $stmt->execute([$slot_id]);
    $slot = $stmt->fetch();

    if (!$slot) {
        $erreur = "Ce créneau n'est plus disponible !";
    } else {
        //Créer le rendez-vous
        $stmt = $pdo->prepare("
            INSERT INTO appointments (slot_id, patient_id, motif) 
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$slot_id, $_SESSION['user_id'], $motif]);

        //disponible = 0 yeani créneau pris !
        $stmt = $pdo->prepare("UPDATE slots SET disponible = 0 WHERE id = ?");
        $stmt->execute([$slot_id]);

        $succes = "Rendez-vous pris avec succès !";

        //Recharger les données après la réservation
        header('Location: /cabinet-medical/dashboard.php?succes=1');
        exit();
    }
}

//Afficher message succès après redirection
if (isset($_GET['succes'])) {
    $succes = "Rendez-vous pris avec succès !";
}
?>

<div class="container mt-5">

    <h2>👤 Bonjour, <?php echo $_SESSION['name']; ?> !</h2>
    <p class="text-muted">Gérez vos rendez-vous facilement</p>

    <?php if ($succes): ?>
        <div class="alert alert-success"><?php echo $succes; ?></div>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <div class="alert alert-danger"><?php echo $erreur; ?></div>
    <?php endif; ?>


    <!-- MINI STATISTIQUES -->
    <div class="row g-3 mb-4 mt-2">
        <div class="col-md-4">
            <div class="card-service card-blue text-center py-3">
                <h3 class="fw-bold text-primary"><?php echo count($mesRdv); ?></h3>
                <p class="mb-0 text-muted">Total mes rendez-vous</p>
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

    <div class="row mt-4">

        <!-- Colonne gauche : prendre un rdv -->
        <div class="col-md-5">
            <div class="card-service" style="background-color: white; border-top: 5px solid #b239b9;">
                <div class="d-flex align-items-center mb-4">
                    <div style="font-size:2rem;" class="me-3">📅</div>
                    <h5 class="mb-0"><strong>Prendre un rendez-vous</strong></h5>
                </div>

                <?php if (empty($slots)): ?>
                    <div class="text-center py-3">
                        <div style="font-size:3rem;">📭</div>
                        <p class="text-muted">
                            Aucun créneau disponible pour le moment.
                        </p>
                    </div>
                <?php else: ?>
                    <form method="POST">

                        <!-- FILTRE 1 : Spécialité -->
                        <div class="mb-3">
                            <label class="fw-bold">1. Spécialité</label>
                            <select id="filtreSpecialite" class="form-control mt-1"
                                    onchange="filtrerMedecins()">
                                <option value="">-- Toutes --</option>
                                <?php foreach ($specialites as $spec): ?>
                                    <option value="<?php echo $spec['specialite']; ?>">
                                        <?php echo $spec['specialite']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- FILTRE 2 : Médecin -->
                        <div class="mb-3">
                            <label class="fw-bold">2. Médecin</label>
                            <select id="filtreDoctor" class="form-control mt-1"
                                    onchange="filtrerCreneaux()">
                                <option value="">-- Tous --</option>
                                <?php foreach ($doctors as $doctor): ?>
                                    <option value="<?php echo $doctor['id']; ?>"
                                            data-specialite="<?php echo $doctor['specialite']; ?>">
                                        <?php echo $doctor['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- CRÉNEAU -->
                        <div class="mb-3">
                            <label class="fw-bold">3. Créneau</label>
                            <select name="slot_id" id="selectSlot" 
                                    class="form-control mt-1" required>
                                <option value="">-- Choisir un médecin d'abord --</option>
                                <?php foreach ($slots as $slot): ?>
                                    <option value="<?php echo $slot['id']; ?>"
                                            data-doctor="<?php echo $slot['doctor_id']; ?>"
                                            style="display:none;">
                                        <?php echo $slot['date']; ?> à <?php echo $slot['heure']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- MOTIF -->
                        <div class="mb-3">
                            <label class="fw-bold">4. Motif</label>
                            <input type="text" name="motif" class="form-control mt-1"
                                    placeholder="Ex: Fièvre, douleur..." required>
                        </div>

                        <button type="submit" class="btn btn-hero w-100">
                                Confirmer le rendez-vous
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Colonne droite : mes rdv -->
        <div class="col-md-7">
            <div class="card p-4">
                <div class="d-flex align-items-center mb-4">
                    <div style="font-size:2rem;" class="me-3">📋</div>
                    <h5 class="mb-0"><strong>Mes rendez-vous</strong></h5>
                </div>

                <?php if (empty($mesRdv)): ?>
                    <div class="text-center py-3">
                        <div style="font-size:3rem;">📭</div>
                        <p class="text-muted">
                            Vous n'avez pas encore de rendez-vous.
                        </p>
                    </div>
                <?php else: ?>
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Médecin</th>
                                <th>Spécialité</th>
                                <th>Date</th>
                                <th>Heure</th>
                                <th>Motif</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mesRdv as $rdv): ?>
                                <tr>
                                    <td><?php echo $rdv['doctor_name']; ?></td>
                                    <td><?php echo $rdv['specialite']; ?></td>
                                    <td><?php echo $rdv['date']; ?></td>
                                    <td><?php echo $rdv['heure']; ?></td>
                                    <td><?php echo $rdv['motif']; ?></td>
                                    <td>
                                        <?php if ($rdv['statut'] === 'confirme'): ?>
                                            <span class="badge bg-success">
                                                ✅ Confirmé
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">
                                                ❌ Annulé
                                            </span>
                                        <?php endif; ?>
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

<!---------------------CODE : JAVA SCRIPT-->
<script>
// Quand on choisit une spécialité : cache les autres médecins
function filtrerMedecins() {
    var specialite = document.getElementById('filtreSpecialite').value; //bach nrecupiriw chno le patient khtar par id
    var options    = document.getElementById('filtreDoctor').querySelectorAll('option'); //doctors

    //ela kola médecin !(opt)
    options.forEach(function(opt) {
        //est ce que il a la meme specialite !
        if (opt.value === '' || specialite === '' || 
            opt.getAttribute('data-specialite') === specialite) {
            opt.style.display = 'block'; //affichce
        } else {
            opt.style.display = 'none';
        }
    });

    // Reset médecin et créneaux
    document.getElementById('filtreDoctor').value = '';
    document.getElementById('selectSlot').value   = '';
    masquerCreneaux();
}

// Quand on choisit un médecin : affiche ses créneaux
function filtrerCreneaux() {
    var doctorId = document.getElementById('filtreDoctor').value;
    var options  = document.getElementById('selectSlot').querySelectorAll('option');

    //ela kola creaneaux 
    options.forEach(function(opt) {
        if (opt.value === '') return; // ignore
        if (opt.getAttribute('data-doctor') === doctorId) {
            opt.style.display = 'block';
        } else {
            opt.style.display = 'none';
        }
    });

    document.getElementById('selectSlot').value = '';
}

// Cache tous les créneaux (on remet tout à zéro)
function masquerCreneaux() {
    var options = document.getElementById('selectSlot').querySelectorAll('option');
    options.forEach(function(opt) {
        if (opt.value !== '') opt.style.display = 'none';
    });
}
</script>

<?php require_once 'includes/footer.php'; ?>