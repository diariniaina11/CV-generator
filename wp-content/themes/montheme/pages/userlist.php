<?php
// Charge WordPress pour avoir accès à $wpdb
require_once(dirname(__FILE__) . '/../../../../wp-load.php');

// Charge l'environnement WordPress pour avoir accès à $wpdb


function creer_ma_table_personnalisee() {
   global $wpdb;
   
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();
    $table_name = $wpdb->prefix . 'user_test';

    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
    id mediumint(9) NOT NULL AUTO_INCREMENT,
    prenom varchar(50) NOT NULL,
    nom varchar(50) NOT NULL,
    email varchar(100) NOT NULL,
    PRIMARY KEY (id)
    ) $charset_collate;";

    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
    dbDelta( $sql );

}


global $wpdb;
$table_name = $wpdb->prefix . 'user_test'; // remplace par le vrai nom de ta table

// Récupération des données
$results = $wpdb->get_results("SELECT prenom, nom, email FROM $table_name", OBJECT);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Liste des utilisateurs</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f8;
      padding: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    th, td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background-color: #007bff;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
    tr:hover {
      background-color: #e9f1ff;
    }
  </style>
</head>
<body>
  <h2>Liste des utilisateurs</h2>
  <?php if (!empty($results)): ?>
    <table>
      <thead>
        <tr>
          <th>Prénom</th>
          <th>Nom</th>
          <th>Email</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($results as $row): ?>
          <tr>
            <td><?php echo esc_html($row->prenom); ?></td>
            <td><?php echo esc_html($row->nom); ?></td>
            <td><?php echo esc_html($row->email); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>Aucun utilisateur trouvé.</p>
  <?php endif; ?>
</body>
</html>
