<?php
  include 'entête.php';
?>
<?php
require_once('connexion.php');
$nolivre = $_GET['nolivre'];
$stmt = $connexion->prepare("SELECT * FROM livre l Inner Join auteur a on(l.noauteur = a.noauteur)  WHERE nolivre = :nolivre");
$stmt->bindValue(':nolivre', $nolivre);
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
$livre = $stmt->fetch();

echo '<div class=" contener col-md-9 d-flex flex-direction-row">
<div class=" contener col-md-8">
<h5>Auteur : '.$livre->prenom.' '.$livre->nom.'</h5>
<h5>ISBN13 : '.$livre->isbn13.'</h5>
<h5 style="color: red">Résumé du livre</h5>
<p>'.$livre->detail.'</p>
</div>
<div class=" contener col-md-4 d-flex justify-content-center">
<img src="./images/'.$livre->photo.'" style="width:200px">
</div>
</div>'
?>