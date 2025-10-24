<?php
// Configuration de la base de données (Réutilisez vos constantes)
include('../../Dbase.php');

$form_page = 'projet_form.php'; 
$utilisateur_id = 5; 

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $form_page);
    exit;
}

// 1. Récupérer et nettoyer les données
$titre = filter_input(INPUT_POST, 'titre', FILTER_SANITIZE_SPECIAL_CHARS);
$description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS);
$date_echeance = filter_input(INPUT_POST, 'date_echeance', FILTER_SANITIZE_SPECIAL_CHARS);
$statut = filter_input(INPUT_POST, 'statut', FILTER_SANITIZE_SPECIAL_CHARS);

if (empty($titre)) {
    header("Location: " . $form_page . "?status=error");
    exit;
}

// Assurez-vous que la date d'échéance est valide ou NULL
$date_echeance_sql = !empty($date_echeance) ? $date_echeance : NULL;

// 2. Insertion dans la Base de Données
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare(
        "INSERT INTO projets (utilisateur_id, titre, description, date_echeance, statut) 
         VALUES (:utilisateur_id, :titre, :description, :date_echeance, :statut)"
    );

    $stmt->execute([
        'utilisateur_id' => $utilisateur_id,
        'titre' => $titre,
        'description' => $description,
        'date_echeance' => $date_echeance_sql,
        'statut' => $statut
    ]);

    // 3. Redirection en cas de succès
    header("Location: " . $form_page . "?status=success");
    exit;

} catch (PDOException $e) {
    error_log("Erreur d'insertion du projet: " . $e->getMessage());
    header("Location: " . $form_page . "?status=error");
    exit;
}
?>
