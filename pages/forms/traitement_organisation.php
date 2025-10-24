<?php 
include('../../Dbase.php');

$form_page = 'organisation_form.php'; 
$utilisateur_id = 5; 

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: " . $form_page);
    exit;
}

// 1. Récupérer et nettoyer les données
$nom_structure = filter_input(INPUT_POST, 'nom_structure', FILTER_SANITIZE_SPECIAL_CHARS);
$type_structure = filter_input(INPUT_POST, 'type_structure', FILTER_SANITIZE_SPECIAL_CHARS);
$contact_principal = filter_input(INPUT_POST, 'contact_principal', FILTER_SANITIZE_SPECIAL_CHARS);
$email_contact = filter_input(INPUT_POST, 'email_contact', FILTER_SANITIZE_EMAIL);
$telephone = filter_input(INPUT_POST, 'telephone', FILTER_SANITIZE_SPECIAL_CHARS);
$adresse = filter_input(INPUT_POST, 'adresse', FILTER_SANITIZE_SPECIAL_CHARS);

if (empty($nom_structure)) {
    header("Location: " . $form_page . "?status=error");
    exit;
}

// 2. Insertion dans la Base de Données
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare(
        "INSERT INTO organisations (utilisateur_id, nom_structure, type_structure, contact_principal, email_contact, telephone, adresse) 
         VALUES (:utilisateur_id, :nom_structure, :type_structure, :contact_principal, :email_contact, :telephone, :adresse)"
    );

    $stmt->execute([
        'utilisateur_id' => $utilisateur_id,
        'nom_structure' => $nom_structure,
        'type_structure' => $type_structure,
        'contact_principal' => $contact_principal,
        'email_contact' => $email_contact,
        'telephone' => $telephone,
        'adresse' => $adresse
    ]);

    // 3. Redirection en cas de succès
    header("Location: " . $form_page . "?status=success");
    exit;

} catch (PDOException $e) {
    error_log("Erreur d'insertion de l'organisation: " . $e->getMessage());
    header("Location: " . $form_page . "?status=error");
    exit;
}
?>
