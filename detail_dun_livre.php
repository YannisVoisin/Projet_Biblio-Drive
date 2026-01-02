<?php
  include 'entête.php';
?>
<div class="conataineur-fluid d-flex row">
<?php
require_once('connexion.php');
$nolivre = $_GET['nolivre'];
$stmt = $connexion->prepare("SELECT * FROM livre l Inner Join auteur a on(l.noauteur = a.noauteur)  WHERE nolivre = :nolivre");
$stmd = $connexion->prepare("SELECT * FROM emprunter WHERE nolivre = :nolivre AND dateretour IS NULL");
$stmt->bindValue(':nolivre', $nolivre);
$stmd->bindValue(':nolivre', $nolivre);
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmd->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
$stmd->execute();
$livre = $stmt->fetch();
$livres = $stmd->fetch();
echo '<div class=" contener col-md-9 d-flex flex-direction-row">
  <div class=" contener col-md-8">
  <h1 class="d-flex justify-content-center" style="color: red">'.$livre->titre.'</h1>
  <br>
  <h5>Auteur : '.$livre->prenom.' '.$livre->nom.'</h5>
  <h5>ISBN13 : '.$livre->isbn13.'</h5>
  <h5 style="color: red">Résumé du livre</h5>
  <p>'.$livre->detail.'</p>
  <p>Date de parution : '.$livre->anneeparution.'</p>';
if ($livres) {
  echo '<span style ="color:red">Indisponible</span>';
} else {
  echo '<span style ="color:lime">Disponible</span>';
  if (!isset($_SESSION['prenom'])) {
    echo '<h5>Pour pouvoir réserver vous devez posséder un compte et vous identifier</h5>';
  } else {
    if ($_SESSION['reservations']==0) {
      echo ' Vous ne pouvez plus emprunter de livres';
    } else {
      echo '<a href="http://localhost/Projet_Biblio-Drive/pannier.php?nolivre='.$nolivre.'" class="btn" role="button"> Emprunter (ajout au pannier)</a>';
    }
  }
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