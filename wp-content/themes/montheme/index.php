<?php 

/* Template Name: Page Inscription */
get_header();

// Vérifie si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['firstname'], $_POST['lastname'], $_POST['email'])) {
    global $wpdb;

    // Sécurisation des données
    $prenom = sanitize_text_field($_POST['firstname']);
    $nom    = sanitize_text_field($_POST['lastname']);
    $email  = sanitize_email($_POST['email']);

    // Insertion dans la table user_test
    $wpdb->insert(
        $wpdb->prefix."user_test",
        [
            'prenom' => $prenom,
            'nom'    => $nom,
            'email'  => $email
        ],
        array('%s', '%s', '%s')
    );

    if ($wpdb->insert_id) {
        echo "<p style='color:green;'>Utilisateur inséré avec succès !</p>";
    } else {
        echo "<p style='color:red;'>Erreur lors de l'insertion.</p>";
    }
}


?>

<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Créer un compte</title>
  <style>
    
  </style>
</head>
<body>
  <div class="signup-container">
    <h2>Créer un compte</h2>
    <form action="" method="POST">
      <label for="firstname">Prénom</label>
      <input type="text" id="firstname" name="firstname" required placeholder="Votre prénom" />
      
      <label for="lastname">Nom</label>
      <input type="text" id="lastname" name="lastname" required placeholder="Votre nom" />
      
      <label for="email">Adresse e-mail</label>
      <input type="email" id="email" name="email" required placeholder="votre.email@example.com" />
      
      
      <div style="display:flex;flex-direction:row;justify-content:space-between">
        <button type="submit" style="margin:4px;">S'inscrire</button>
        <a href="<?=get_template_directory_uri().'/pages/userlist.php'?>">
            <button type="button" style="margin:4px;">Voir User-List</button>
        </a>

      </div>
    </form>
  </div>
</body>
</html>
