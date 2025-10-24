<?php
	// 1. Démarrer la session
	session_start();

	// 2. Configuration de la base de données
	define('DB_HOST', 'db5018647663.hosting-data.io');
	define('DB_USER', 'dbu1618191');
	define('DB_PASS', 'xRdfd7&wI0Pass***@12');
	define('DB_NAME', 'dbs14778137');

	// 3. Page de redirection en cas de succès
	$page_gestion = '../../indexAdmin.php'; 

	// 4. Vérifier si les données du formulaire ont été soumises
	if ($_SERVER["REQUEST_METHOD"] == "POST") {

		// 5. Récupérer et nettoyer les données
		$nom_utilisateur = filter_input(INPUT_POST, 'nom_utilisateur', FILTER_SANITIZE_SPECIAL_CHARS);
		$mot_de_passe_saisi = $_POST['mot_de_passe'] ?? ''; // Le mot de passe n'est pas nettoyé pour le hachage

		// 6. Vérification basique
		if (empty($nom_utilisateur) || empty($mot_de_passe_saisi)) {
			// Redirection vers la page de verrouillage avec un message d'erreur
			header("Location: lockscreen.html?erreur=champs_vides");
			exit;
		}

		try {
			// 7. Connexion à la base de données (Utilisation de PDO pour la sécurité)
			$pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
			$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

			// 8. Préparer et exécuter la requête pour récupérer le mot de passe haché de l'utilisateur
			// On utilise des requêtes préparées pour prévenir les injections SQL.
			$stmt = $pdo->prepare("SELECT mot_de_passe_hache FROM utilisateurs WHERE nom_utilisateur = :nom_utilisateur");
			$stmt->execute(['nom_utilisateur' => $nom_utilisateur]);
			$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

			// 9. Vérification du mot de passe
			if ($utilisateur && password_verify($mot_de_passe_saisi, $utilisateur['mot_de_passe_hache'])) {
				// Mot de passe correct !
				
				// 10. Initialiser la session de l'utilisateur
				$_SESSION['connecte'] = true;
				$_SESSION['utilisateur'] = $nom_utilisateur; 
				
				// 11. Redirection vers la page de gestion
				header("Location: " . $page_gestion);
				exit;
			} else {
				// Mot de passe incorrect ou utilisateur non trouvé
				
				// 12. Redirection vers la page de verrouillage avec un message d'erreur
				header("Location: lockscreen.html?erreur=acces_refuse");
				exit;
			}

		} catch (PDOException $e) {
			// Gestion des erreurs de base de données
			// En production, il est préférable d'afficher une page d'erreur générique
			error_log("Erreur de connexion/requête: " . $e->getMessage()); 
			header("Location: lockscreen.html?erreur=db_probleme");
			exit;
		}

	} else {
		// Si la page est accédée directement sans soumission de formulaire
		header("Location: lockscreen.html");
		exit;
	}

?>
