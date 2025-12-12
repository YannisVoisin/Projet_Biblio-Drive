<?php
  include 'entête.php';
?>

<div class ="containeur-fluid d-flex row">
<div class="conteneur col-md-9 d-flex justify-content-center flex-direction-column">
<div id="demo" class="carousel slide" data-bs-ride="carousel">
<h2>Dernières acquisitions</h2>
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
      <a href="http://localhost/Projet_Biblio-Drive/detail_dun_livre.php?nolivre='.$image1->nolivre.'"><img src="./images/'.$image1->photo.'" alt="Los Angeles" class="d-block"></a>
    </div>
    <div class="carousel-item">
      <a href="http://localhost/Projet_Biblio-Drive/detail_dun_livre.php?nolivre='.$image2->nolivre.'"><img src="./images/'.$image2->photo.'" alt="Chicago" class="d-block"></a>
    </div>
    <div class="carousel-item">
      <a href="http://localhost/Projet_Biblio-Drive/detail_dun_livre.php?nolivre='.$image3->nolivre.'"><img src="./images/'.$image3->photo.'" alt="New York" class="d-block"></a>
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
<div class="col-md-3">
<?php
  include 'connexion_utilisateur.php';
?>
</div>
</div>