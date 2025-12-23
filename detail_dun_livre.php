<?php
  include 'entête.php';
?>
<div class="conataineur-fluid d-flex row">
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
<h1 class="d-flex justify-content-center" style="color: red">'.$livre->titre.'</h1>
<br>
<h5>Auteur : '.$livre->prenom.' '.$livre->nom.'</h5>
<h5>ISBN13 : '.$livre->isbn13.'</h5>
<h5 style="color: red">Résumé du livre</h5>
<p>'.$livre->detail.'</p>
<p>Date de parution : '.$livre->anneeparution.'</p>';
if (!isset($_SESSION['prenom'])) {
  echo '<h5>Pour pouvoir réserver vous devez posséder un compte et vous identifier</h5>';
} else {
  $_SESSION['réservation']+=1;
  $_SESSION['auteur'][$_SESSION['réservation']] = "".$livre->prenom." ".$livre->nom."";
  $_SESSION['titre'][$_SESSION['réservation']] ="".$livre->titre."";
  $_SESSION['date'][$_SESSION['réservation']] ="".$livre->anneeparution."";
  echo '<a href="pannier.php" class="btn btn-white border-black" type="button">Emprunter (ajout au pannier)</a>';
}  
echo '</div>
<div class=" contener col-md-4 d-flex justify-content-center">
<img src="./images/'.$livre->photo.'" style="width:200px">
</div>
</div>
<div class="col-md-3">';
include 'connexion_utilisateur.php';
  echo '</div>';
?>
</div>