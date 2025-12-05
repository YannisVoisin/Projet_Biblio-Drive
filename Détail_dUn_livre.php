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
$nolivre = $_GET['nolivre'];
$stmt = $connexion->prepare("SELECT * FROM livre l Inner Join auteur a on(l.noauteur = a.noauteur)  WHERE nolivre = :nolivre");
$stmt->bindValue(':nolivre', $nolivre);
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
$livre = $stmt->fetch();

echo '<div class=col-md-5>
<h5>Auteur : '.$livre->prenom.' '.$livre->nom.'</h5>
<h5>ISBN13 : '.$livre->isbn13.'</h5>
<h5 style="color: red">Résumé du livre</h5>
<p>'.$livre->detail.'</p>
<img src="./images/'.$livre->photo.'" style="width:200px">
</div>'
?>