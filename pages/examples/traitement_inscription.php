<?php

// 1. Configuration de la base de données (À MODIFIER avec vos propres informations)
  define('DB_HOST', 'db5018647663.hosting-data.io');
	define('DB_USER', 'dbu1618191');
	define('DB_PASS', 'xRdfd7&wI0Pass***@12');
	define('DB_NAME', 'dbs14778137');

// 2. Page de redirection en cas de succès ou d'échec
$page_verrouillage = 'lockscreen.php'; 
$page_inscription = 'register.html'; 

// 3. Vérifier si la requête est POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    // Rediriger si la méthode n'est pas POST
    header("Location: " . $page_inscription . "?erreur=methode_invalide");
    exit;
}

// 4. Récupérer et nettoyer les données du formulaire
$nom_complet = filter_input(INPUT_POST, 'nom_complet', FILTER_SANITIZE_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$mot_de_passe = $_POST['mot_de_passe'] ?? '';
$mot_de_passe_confirmer = $_POST['mot_de_passe_confirmer'] ?? '';
$terms = filter_input(INPUT_POST, 'terms', FILTER_SANITIZE_SPECIAL_CHARS);

// 5. Validation de base
if (empty($nom_complet) || empty($email) || empty($mot_de_passe) || empty($mot_de_passe_confirmer) || $terms !== 'agree') {
    header("Location: " . $page_inscription . "?erreur=champs_manquants");
    exit;
}

// 6. Vérification de la correspondance des mots de passe
if ($mot_de_passe !== $mot_de_passe_confirmer) {
    header("Location: " . $page_inscription . "?erreur=mots_de_passe_differents");
    exit;
}

// 7. Hachage sécurisé du mot de passe
// Utilisez la fonction password_hash() pour le hachage BCRYPT
$mot_de_passe_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);

try {
    // 8. Connexion à la base de données
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 9. Vérification si l'utilisateur (Email) existe déjà
    $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs WHERE nom_utilisateur = :email");
    $stmt_check->execute(['email' => $email]);
    if ($stmt_check->fetchColumn() > 0) {
        header("Location: " . $page_inscription . "?erreur=utilisateur_existe_deja");
        exit;
    }

    // 10. Préparer et exécuter l'insertion
    $stmt_insert = $pdo->prepare(
        "INSERT INTO utilisateurs (nom_utilisateur, mot_de_passe_hache, nom_complet) 
         VALUES (:nom_utilisateur, :mot_de_passe_hache, :nom_complet)"
    );

    $stmt_insert->execute([
        'nom_utilisateur' => $email, // Nous utilisons l'email comme nom d'utilisateur
        'mot_de_passe_hache' => $mot_de_passe_hache,
        'nom_complet' => $nom_complet
    ]);

    // 11. Redirection en cas de succès
    // L'utilisateur est renvoyé à l'écran de verrouillage pour se connecter
    header("Location: " . $page_verrouillage . "?success=inscription_reussie");
    exit;

} catch (PDOException $e) {
    // 12. Gestion des erreurs de base de données
    // Loggez l'erreur pour le débogage et redirigez l'utilisateur
    error_log("Erreur d'inscription: " . $e->getMessage()); 
    header("Location: " . $page_inscription . "?erreur=db_probleme");
    exit;
}
?>
