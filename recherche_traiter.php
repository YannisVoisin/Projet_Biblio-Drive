<html lang="fr">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <?php
    include 'entête.php';
  ?>
</head>

<?php
require_once('connexion.php');
$stmt = $connexion->prepare("SELECT * From livre l Inner join auteur a on(l.noauteur = a.noauteur");
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
?>