<?php
require_once 'includes/header.php';
require_once 'includes/db.php';

$erreur = '';    
$succes = '';    


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm']);

    // Vérifications
    if (empty($name) || empty($email) || empty($password)) {
        $erreur = "Tous les champs sont obligatoires !";

    //Confirmer le mot de passe !
    } elseif ($password !== $confirm) {
        $erreur = "Les mots de passe ne correspondent pas !";

    } elseif (strlen($password) < 6) {
        $erreur = "Le mot de passe doit avoir au moins 6 caractères !";

    } else {

        // Vérifier si l'email existe déjà dans la BDD
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $existant = $stmt->fetch();

        if ($existant) {
            $erreur = "Cet email est déjà utilisé !";
        } else {
    
            $hash = password_hash($password, PASSWORD_DEFAULT);

            //ajoute
            $stmt = $pdo->prepare("
                INSERT INTO users (name, email, password, role) 
                VALUES (?, ?, ?, 'patient')
            ");
            $stmt->execute([$name, $email, $hash]);

            $succes = "Compte créé avec succès ! Vous pouvez vous connecter.";
        }
    }
}
?>

<div class="auth-page">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4">
                    <h2 class="text-center mb-4">Inscription</h2>

                    <!-- Afficher erreur si elle existe -->
                    <?php if ($erreur): ?>
                        <div class="alert alert-danger"><?php echo $erreur; ?></div>
                    <?php endif; ?>

                    <!-- Afficher succès si inscription réussie -->
                    <?php if ($succes): ?>
                        <div class="alert alert-success"><?php echo $succes; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Nom complet</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Mot de passe</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Confirmer le mot de passe</label>
                            <input type="password" name="confirm" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
                    </form>

                    <p class="text-center mt-3">
                        Déjà un compte ? 
                        <a href="/cabinet-medical/login.php">Se connecter</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>