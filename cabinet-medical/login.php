<?php
//Ces lignes affichent les erreurs cachées
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'includes/header.php';
require_once 'includes/db.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $erreur = "Tous les champs sont obligatoires !";
    } else {
        // On cherche l'utilisateur par son email
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        // Si email n'existe pas : $user = false
        $user = $stmt->fetch();

        
        if ($user && password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['role']    = $user['role'];

            // Rediriger selon le rôle
            if ($user['role'] === 'admin') {
                // header() redirige vers une autre page
                header('Location: /cabinet-medical/admin/index.php');
            } else {
                header('Location: /cabinet-medical/dashboard.php');
            }
            //et on arrete apres redictoin
            exit();

        } else {
            $erreur = "Email ou mot de passe incorrect !";
        }
    }
}
?>

<div class="auth-page">
    <div class="container mt-5">
        <div class="row justify-content-center">
           <div class="col-md-5">
                <div class="card p-4">
                    <h2 class="text-center mb-4">Connexion</h2>

                    <?php if ($erreur): ?>
                       <div class="alert alert-danger"><?php echo $erreur; ?></div>
                    <?php endif; ?>

                   <form method="POST">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Mot de passe</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                            <button type="submit" class="btn btn-primary w-100">
                               Se connecter
                            </button>
                    </form>

                   <p class="text-center mt-3">
                       Pas encore de compte ?
                       <a href="/cabinet-medical/register.php">S'inscrire</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>