<?php
// 1. Démarrer la session (nécessaire pour la gestion future des messages d'erreur/succès)
session_start();

// 2. Configuration de la base de données (Utilise les informations de vos scripts de traitement)

include('../../Dbase.php');
// Variables par défaut si l'utilisateur n'est pas trouvé
$current_user_name = "Utilisateur Inconnu";
$current_user_email = ""; // Laisse le champ vide par sécurité si aucun utilisateur n'est trouvé

try {
    // 3. Connexion à la base de données (Utilisation de PDO)
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 4. Requête pour récupérer le dernier utilisateur inscrit
    // On sélectionne l'utilisateur avec l'ID le plus élevé (le plus récent)
    $stmt = $pdo->prepare("SELECT nom_utilisateur, nom_complet FROM utilisateurs ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $last_user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($last_user) {
        $current_user_name = htmlspecialchars($last_user['nom_complet']);
        $current_user_email = htmlspecialchars($last_user['nom_utilisateur']);
    }

} catch (PDOException $e) {
    // Gérer les erreurs de connexion/requête de manière silencieuse pour l'utilisateur
    error_log("Erreur de connexion/requête DB sur lockscreen: " . $e->getMessage());
    // On garde les valeurs par défaut
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>BaBOUK | Lockscreen</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../../dist/css/adminlte.min.css">
</head>
<body class="hold-transition lockscreen">
  <!-- Automatic element centering -->
  <div class="lockscreen-wrapper">
    <div class="lockscreen-logo">
      <a href="../../index2.html"><b>Ba</b>BOUK</a>
    </div>
    <!-- User name, injecté dynamiquement -->
    <div class="lockscreen-name"><?php echo $current_user_name; ?></div>

    <!-- START LOCK SCREEN ITEM -->
    <div class="lockscreen-item">
      <!-- lockscreen image -->
      <div class="lockscreen-image">
        <img src="../../dist/img/jean.png" alt="Photo de Jean">
      </div>
      <!-- /.lockscreen-image -->
      <!-- lockscreen credentials (contains the form) -->
      <form class="lockscreen-credentials" action="traitement_connexion.php" method="POST">
        <div class="input-group">
          <input type="password" class="form-control" placeholder="password" name="mot_de_passe" required>
          <!-- nom_utilisateur (l'email) injecté dynamiquement pour le script de connexion -->
          <input type="hidden" name="nom_utilisateur" value="<?php echo $current_user_email; ?>">

          <div class="input-group-append">
            <!-- Ce bouton doit être de type submit pour envoyer le formulaire -->
            <button type="submit" class="btn">
              <i class="fas fa-arrow-right text-muted"></i>
            </button>
          </div>
        </div>
      </form>
      <!-- /.lockscreen credentials -->

    </div>
    <!-- /.lockscreen-item -->
    <div class="help-block text-center">
      Enter your password to retrieve your session
    </div>
    <div class="text-center">
      <!-- J'ai gardé le lien vers login.html pour l'option "Sign in as a different user" -->
      <a href="login.html">Or sign in as a different user</a>
    </div>
    <div class="lockscreen-footer text-center">
      Copyright &copy; 2014-2025 <b><a href="#" class="text-black">Babouk</a></b><br>
      All rights reserved
    </div>
  </div>
  <!-- /.center -->
  <!-- jQuery -->
  <script src="../../plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
