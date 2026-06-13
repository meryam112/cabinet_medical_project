<?php 
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../includes/db.php';

verifierAdmin();

$succes = '';
$erreur = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    //ajouter un médecin :
    if(isset($_POST['ajouter'])){
        $name       = trim($_POST['name']);
        $specialite = trim($_POST['specialite']);
        $horaires   = trim($_POST['horaires']);
        $experience = trim($_POST['experience']);

        if (empty($name) || empty($specialite) || empty($horaires) || empty($experience)){
            $erreur = "Tous les champs sont obligatoires !";
        }else{
            //verifier si médecin existe deja !
            $stmt = $pdo->prepare("SELECT id FROM doctors WHERE name = ?");
            $stmt->execute([$name]);

            if($stmt->fetch()){
                $erreur = "Ce médecin existe déjà !";
            }else{
                //on ajoute ce médecin !
                $stmt = $pdo->prepare("
                            INSERT INTO doctors (name, specialite, horaireS, experience)
                            VALUES (?,?,?,?)
                            ");
                $stmt->execute([$name, $specialite, $horaires, $experience]);
                $succes = "Médecin ajouté abec succès !";
            }
        }
    }

    //pour supprimer un médecin :
    if(isset($_POST['supprimer'])){
    $id = $_POST['doctor_id'];
    
    //Supprimer les appointments liés aux slots du médecin
    $stmt = $pdo->prepare("
        DELETE FROM appointments 
        WHERE slot_id IN (
            SELECT id FROM slots WHERE doctor_id = ?
        )
    ");
    $stmt->execute([$id]);

    //Supprimer ensuite les slots du médecin
    $stmt = $pdo->prepare("DELETE FROM slots WHERE doctor_id = ?");
    $stmt->execute([$id]);

    //Maintenant supprimer le médecin
    $stmt = $pdo->prepare("DELETE FROM doctors WHERE id = ?");
    $stmt->execute([$id]);
    
    $succes = "Médecin supprimé !";
}
}

//recuperer tous les médecins :
$stmt = $pdo->prepare("SELECT * FROM doctors ORDER BY name");
$stmt->execute();
$doctors = $stmt->fetchAll();

?>

<div class="container mt-5">

    <h2>👨‍⚕️ Gérer les Médecins</h2>
        <a href="/cabinet-medical/admin/index.php" class="btn btn-secondary mb-3">
           ← Retour
        </a>
    

    <!-- MINI STATS -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-stat card-stat-pink text-center py-3">
                <h3 class="fw-bold text-primary"><?php echo count($doctors); ?></h3>
                <p class="mb-0 text-muted">Total médecins</p>
            </div>
        </div>
    </div>

    <?php if($succes): ?>
        <div class="alter alter-success"><?php echo $succes; ?></div>
    <?php endif; ?>
    <?php if($erreur): ?>
        <div class="alert alert-danger"><?php echo $erreur; ?></div>
    <?php endif; ?>

    <div class="row g-4">

        <!--FORMULE AJOUTER :-->
        <div class="col-md-4">
            <div class="card-service" style="background-color:#fbe9e7; border : 1.5px solid #ffab91;">
                <h5 class="mb-4"><strong>➕ Ajouter un médecin</strong></h5>

                <form method="POST">
                    <div class="mb-3">
                        <label class="fw-bold">Nom complet</label>
                        <input type="text" name="name"
                               class="form-control mt-1"
                               placeholder="Dr. Nom Prénom" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">spécialité</label>
                        <input type="text" name="specialite"
                               class="form-control mt-1"
                               placeholder="Ex: Médecine Générale" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Horaires</label>
                        <input type="text" name="horaires"
                               class="form-control mt-1"
                               placeholder="Ex: Lun - Ven / 9h - 17h" required>
                    </div>
                    <div class="mb-3">
                        <label class="fw-bold">Années d'expérience</label>
                        <input type="number" name="experience"
                               class="form-control mt-1"
                               placeholder="Ex: 10" min="1" max="50" required>
                    </div>
                    <button type="submit" name="ajouter"
                            class="btn btn-hero w-100">
                        Ajouter le médecin
                    </button>
                </form>
            </div>
        </div>
    

    <!-- LISTE dyel MéDECINS-->
     <div class="col-md-8">
        <div class="card p-4">
            <h5 class="mb-4"><strong>📋 Liste des médecins</strong></h5>

            <?php if(empty($doctors)): ?>
                <div class="text-center py-4">
                    <div style="font-size: 3rem;">📭</div>
                    <p class="text-muted">Aucun médecin ajouté pour le moment.</p>
                </div>
            <?php else: ?>
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Nom</th>
                            <th>spécialité</th>
                            <th>Horaires</th>
                            <th>Expérience</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($doctors as $doctor): ?>
                        <tr>
                            <td><?php echo $doctor['name']; ?></td>
                            <td><?php echo $doctor['specialite']; ?></td>
                            <td><?php echo $doctor['horaires']; ?></td>
                            <td><?php echo $doctor['experience']; ?> ans</td>
                            <td>
                                <form method="POST" style="display:inline">
                                            <input type="hidden"
                                                   name="doctor_id"
                                                   value="<?php echo $doctor['id']; ?>">
                                            <button type="submit"
                                                    name="supprimer"
                                                    class="btn btn-danger btn-sm"
                                                    style="border-radius:20px;"
                                                    onclick="return confirm('Supprimer ce médecin ?')">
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