<?php
require_once 'includes/header.php';
require_once 'includes/db.php';

//Récupérer médecins depuis la BDD
$stmt = $pdo->prepare("SELECT * FROM doctors ORDER BY name");
$stmt->execute();
$doctors = $stmt->fetchAll();

//Récupérer spécialités uniques pour la section services
$stmt = $pdo->prepare("SELECT DISTINCT specialite FROM doctors ORDER BY specialite");
$stmt->execute();
$specialites = $stmt->fetchAll();
?>

<div class="container mt-5">

    <div class="text-center mb-5">
        <h2 class="fw-bold">👨‍⚕️ Notre Équipe Médicale</h2>
        <p class="text-muted">Des spécialistes qualifiés à votre service</p>
    </div>

    <!-- CARDS MÉDECINS (depuis BDD) -->
    <?php if (empty($doctors)): ?>
        <div class="text-center py-4">
            <div style="font-size:3rem;">📭</div>
            <p class="text-muted">Aucun médecin disponible pour le moment.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php
            //Couleurs qui alternent pour chaque card
            $couleurs = ['card-blue', 'card-green', 'card-pink',
                        'card-yellow', 'card-purple', 'card-cyan'];
            $i = 0;
            foreach ($doctors as $doctor):
                $couleur = $couleurs[$i % 6]; // % 6 : tourne entre 0,1,2,3,4,5,6
                $i++;
            ?>
                <div class="col-md-4">
                    <div class="card-service <?php echo $couleur; ?> text-center">
                        <div style="font-size:4rem;">👨‍⚕️</div>
                        <h5 class="fw-bold mt-2">
                            <?php echo $doctor['name']; ?>
                        </h5>
                        <span class="badge bg-primary mb-3">
                            <?php echo $doctor['specialite']; ?>
                        </span>
                        <p class="text-muted">
                            Spécialiste avec
                            <strong><?php echo $doctor['experience']; ?> ans
                            d'expérience.</strong> 
                        </p>
                        <hr>
                        <div class="d-flex justify-content-center gap-3 text-muted">
                            <small>🕐 <?php echo $doctor['horaires']; ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- SECTION SERVICES depuis spécialités BDD -->
    <div class="mt-5">
        <div class="text-center mb-4">
            <h3 class="fw-bold">🏥 Nos Services</h3>
            <p class="text-muted">Ce que nous proposons</p>
        </div>
        <div class="row g-3">
            <?php
            $couleurs2 = ['card-blue', 'card-green', 'card-pink',
                         'card-yellow', 'card-purple', 'card-cyan'];
            $j = 0;
            foreach ($specialites as $spec):
                $couleur2 = $couleurs2[$j % 6];
                $j++;
            ?>
                <div class="col-md-4">
                    <div class="card-service <?php echo $couleur2; ?>">
                        
                            <div>
                                <h6 class="fw-bold mb-1">
                                    <?php echo $spec['specialite']; ?>
                                </h6>
                            </div>
                        
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- BOUTON RDV -->
    <div class="section-rdv mt-5 text-center">
        <h4 class="fw-bold">Prêt à consulter ?</h4>
        <p class="text-muted">Prenez rendez-vous avec l'un de nos spécialistes</p>
        <a href="<?php echo isset($_SESSION['user_id'])
            ? '/cabinet-medical/dashboard.php'
            : '/cabinet-medical/register.php'; ?>"
           class="btn btn-hero mt-2">
            📅 Prendre un rendez-vous →
        </a>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>