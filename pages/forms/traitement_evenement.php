<?php
// Configuration de la base de données (Réutilisez vos constantes)
include('../../Dbase.php');

$form_page = 'evenement_form.php'; 
$utilisateur_id = 1; // ID de l'utilisateur (À REMPLACER)

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $form_page);
    exit;
}

// 1. Récupérer et nettoyer les données
$titre = filter_input(INPUT_POST, 'titre', FILTER_SANITIZE_SPECIAL_CHARS);
$description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS);
$date_debut = filter_input(INPUT_POST, 'date_debut', FILTER_SANITIZE_SPECIAL_CHARS);
$date_fin = filter_input(INPUT_POST, 'date_fin', FILTER_SANITIZE_SPECIAL_CHARS);
$lieu = filter_input(INPUT_POST, 'lieu', FILTER_SANITIZE_SPECIAL_CHARS);

if (empty($titre) || empty($date_debut) || empty($date_fin)) {
    header("Location: " . $form_page . "?status=error");
    exit;
}

// 2. Insertion dans la Base de Données
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare(
        "INSERT INTO evenements (utilisateur_id, titre, description, date_debut, date_fin, lieu) 
         VALUES (:utilisateur_id, :titre, :description, :date_debut, :date_fin, :lieu)"
    );

    $stmt->execute([
        'utilisateur_id' => $utilisateur_id,
        'titre' => $titre,
        'description' => $description,
        'date_debut' => $date_debut,
        'date_fin' => $date_fin,
        'lieu' => $lieu
    ]);

    // 3. Redirection en cas de succès
    header("Location: " . $form_page . "?status=success");
    exit;

} catch (PDOException $e) {
    error_log("Erreur d'insertion de l'événement: " . $e->getMessage());
    header("Location: " . $form_page . "?status=error");
    exit;
}
?>
