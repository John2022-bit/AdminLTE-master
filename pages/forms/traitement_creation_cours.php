<?php
// Démarrer la session
session_start();

// 1. Configuration de la base de données
// Assurez-vous que ces constantes sont définies (elles proviennent de vos autres scripts)
if (!defined('DB_HOST')) {
    include('Dbase.php');
}

// Répertoire où les images de cours seront stockées (DOIT EXISTER ET ÊTRE ACCESSIBLE EN ÉCRITURE)
$upload_dir = '../../dist/img/Illustrations_Cours/'; 
// URL de la page du formulaire pour les redirections
$form_page = 'creer_cours.php'; 

// Vérifier la méthode de requête
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $form_page);
    exit;
}

// 2. Récupérer et nettoyer les données du formulaire
$titre = filter_input(INPUT_POST, 'titre', FILTER_SANITIZE_SPECIAL_CHARS);
$intervenant = filter_input(INPUT_POST, 'intervenant', FILTER_SANITIZE_SPECIAL_CHARS);
$description_courte = filter_input(INPUT_POST, 'description_courte', FILTER_SANITIZE_SPECIAL_CHARS);
$statut = filter_input(INPUT_POST, 'statut', FILTER_SANITIZE_SPECIAL_CHARS);
$auteur_id = 5; // ID de l'utilisateur connecté 

// Vérification basique des champs obligatoires
if (empty($titre) || empty($intervenant)) {
    header("Location: " . $form_page . "?status=error");
    exit;
}

$url_image = null;

// 3. Gestion du Téléversement de Fichier (Image d'Illustration)
if (isset($_FILES['image_illustration']) && $_FILES['image_illustration']['error'] == UPLOAD_ERR_OK) {
    $file_tmp_name = $_FILES['image_illustration']['tmp_name'];
    $file_name = $_FILES['image_illustration']['name'];
    $file_size = $_FILES['image_illustration']['size'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    // Vérifications de sécurité (type de fichier et taille)
    $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
    if (in_array($file_ext, $allowed_extensions) && $file_size < 5000000) { // Max 5MB
        
        // Générer un nom de fichier unique et sécurisé
        $new_file_name = uniqid('cours_', true) . '.' . $file_ext;
        $destination = $upload_dir . $new_file_name;

        // Tenter de déplacer le fichier
        if (move_uploaded_file($file_tmp_name, $destination)) {
            $url_image = $destination; // Chemin relatif à la racine du site
        } else {
            // Échec du déplacement
            header("Location: " . $form_page . "?status=file_error");
            exit;
        }

    } else {
        // Type de fichier ou taille non valide
        header("Location: " . $form_page . "?status=file_error");
        exit;
    }
}

// 4. Insertion dans la Base de Données
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare(
        "INSERT INTO cours (titre, intervenant, description_courte, url_image_illustration, auteur_id, statut) 
         VALUES (:titre, :intervenant, :description_courte, :url_image_illustration, :auteur_id, :statut)"
    );

    $stmt->execute([
        'titre' => $titre,
        'intervenant' => $intervenant,
        'description_courte' => $description_courte,
        'url_image_illustration' => $url_image,
        'auteur_id' => $auteur_id, 
        'statut' => $statut
    ]);

    // 5. Redirection en cas de succès
    header("Location: " . $form_page . "?status=success");
    exit;

} catch (PDOException $e) {
    error_log("Erreur d'insertion du cours: " . $e->getMessage());
    // Redirection en cas d'erreur
    header("Location: " . $form_page . "?status=error");
    exit;
}
?>
