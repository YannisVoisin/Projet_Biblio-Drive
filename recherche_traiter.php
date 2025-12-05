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
$stmt = $connexion->prepare("SELECT * From livre l Inner join auteur a on(l.noauteur = a.noauteur) Where a.nom like :recherche Order By anneeparution ASC");
$stmt->setFetchMode(PDO::FETCH_OBJ);
$recherche = $_GET['AuteurRechercher'];
$stmt->bindValue(':recherche', $recherche);
$stmt->execute();

while($enregistrement = $stmt->fetch())
  {
    echo '<a href = "http://localhost/Projet_Biblio-Drive/Détail_dUn_livre.php?nolivre='.$enregistrement->nolivre.'">'.$enregistrement->titre.'('.$enregistrement->anneeparution.')</a>';
    echo '<br>';
    echo '<br>';
  }
?>