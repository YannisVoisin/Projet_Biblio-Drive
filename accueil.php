<html lang="fr">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link rel="stylesheet" href="accueil.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <?php
    include 'entête.php';
  ?>
</head>
<body>

<div class="container w-30">
  <h2 id = "titre">Dernières acquistions</h2>  
  <div id="myCarousel" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
      <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
      <li data-target="#myCarousel" data-slide-to="1"></li>
      <li data-target="#myCarousel" data-slide-to="2"></li>
  </ol>
  <div class="carousel-inner">

<?php
require_once('connexion.php');
$stmt = $connexion->prepare("SELECT * FROM livre ORDER BY dateajout DESC ");
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
$image1 = $stmt->fetch();
$image2 = $stmt->fetch();
$image3 = $stmt->fetch();

      echo '<div class="item active">
        <img src="./images/'.$image1->photo.'" alt="Los Angeles">
      </div>
      <div class="item">
        <img src="./images/'.$image2->photo.'" alt="Chicago">
      </div>
      <div class="item">
        <img src="./images/'.$image3->photo.'" alt="New york">
      </div>';
?>
</div>
    <!-- Left and right controls -->
    <a class="left carousel-control" href="#myCarousel" data-slide="prev">
      <span class="glyphicon glyphicon-chevron-left"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="right carousel-control" href="#myCarousel" data-slide="next">
      <span class="glyphicon glyphicon-chevron-right"></span>
      <span class="sr-only">Next</span>
    </a>
  </div>
</div>

</body>
</html>