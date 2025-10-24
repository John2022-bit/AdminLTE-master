<?php
// Configuration de la base de données (Réutilisez vos constantes)
include('../../Dbase.php');

$form_page = 'tache_form.php'; 
$utilisateur_id = 5; 

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $form_page);
    exit;
}

// 1. Récupérer et nettoyer les données
$titre = filter_input(INPUT_POST, 'titre', FILTER_SANITIZE_SPECIAL_CHARS);
$projet_id = filter_input(INPUT_POST, 'projet_id', FILTER_VALIDATE_INT);
$description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS);
$priorite = filter_input(INPUT_POST, 'priorite', FILTER_SANITIZE_SPECIAL_CHARS);
$date_echeance = filter_input(INPUT_POST, 'date_echeance', FILTER_SANITIZE_SPECIAL_CHARS);

if (empty($titre)) {
    header("Location: " . $form_page . "?status=error");
    exit;
}

// Formatage des valeurs pour SQL
$projet_id_sql = $projet_id !== false ? $projet_id : NULL;
$date_echeance_sql = !empty($date_echeance) ? $date_echeance : NULL;

// 2. Insertion dans la Base de Données
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare(
        "INSERT INTO taches (utilisateur_id, projet_id, titre, description, priorite, date_echeance) 
         VALUES (:utilisateur_id, :projet_id, :titre, :description, :priorite, :date_echeance)"
    );

    $stmt->execute([
        'utilisateur_id' => $utilisateur_id,
        'projet_id' => $projet_id_sql,
        'titre' => $titre,
        'description' => $description,
        'priorite' => $priorite,
        'date_echeance' => $date_echeance_sql
    ]);

    // 3. Redirection en cas de succès
    header("Location: " . $form_page . "?status=success");
    exit;

} catch (PDOException $e) {
    error_log("Erreur d'insertion de la tâche: " . $e->getMessage());
    header("Location: " . $form_page . "?status=error");
    exit;
}
?>
