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
<body>

<div class="conteneur">
<h2>Dernières acquisitions<h2>
<div id="demo" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
  </div>
  <div class="carousel-inner">

<?php
require_once('connexion.php');
$stmt = $connexion->prepare("SELECT * FROM livre ORDER BY dateajout DESC ");
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
$image1 = $stmt->fetch();
$image2 = $stmt->fetch();
$image3 = $stmt->fetch();

      echo '<div class="carousel-item active">
      <a href="http://localhost/Projet_Biblio-Drive/Détail_dUn_livre.php?nolivre='.$image1->nolivre.'"><img src="./images/'.$image1->photo.'" alt="Los Angeles" class="d-block" style="width:20%"></a>
    </div>
    <div class="carousel-item">
      <a href="http://localhost/Projet_Biblio-Drive/Détail_dUn_livre.php?nolivre='.$image2->nolivre.'"><img src="./images/'.$image2->photo.'" alt="Chicago" class="d-block" style="width:20%"></a>
    </div>
    <div class="carousel-item">
      <a href="http://localhost/Projet_Biblio-Drive/Détail_dUn_livre.php?nolivre='.$image3->nolivre.'"><img src="./images/'.$image3->photo.'" alt="New York" class="d-block" style="width:20%"></a>
    </div>';
?>
    </div>
      <!-- Left and right controls/icons -->
    <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</div>
</body>
</html>

<!-- ./images/'.$image1->photo.'
 ./images/'.$image2->photo.'
./images/'.$image3->photo.'
-->
