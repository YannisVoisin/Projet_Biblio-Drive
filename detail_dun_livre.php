<?php
  include 'entête.php';
?>
<div class=" contener col-md-9 d-flex flex-direction-row mt-2">
<?php
require_once('connexion.php');
$nolivre = $_GET['nolivre'];
$stmt = $connexion->prepare("SELECT * FROM livre l Inner Join auteur a on(l.noauteur = a.noauteur)  WHERE nolivre = :nolivre");
$stmt->bindValue(':nolivre', $nolivre);
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
$livre = $stmt->fetch();
$stmd = $connexion->prepare("SELECT * FROM emprunter WHERE nolivre = :nolivre AND dateretour IS NULL");
$stmd->bindValue(':nolivre', $nolivre);
$stmd->setFetchMode(PDO::FETCH_OBJ);
$stmd->execute();
$emprunter = $stmd->fetch();
echo '<div class=" contener col-md-8">
  <h1 class="d-flex justify-content-center text-danger">'.$livre->titre.'</h1>
  <br>
  <h5>Auteur : '.$livre->prenom.' '.$livre->nom.'</h5>
  <h5>ISBN13 : '.$livre->isbn13.'</h5>
  <h5 class="text-danger">Résumé du livre</h5>
  <p>'.$livre->detail.'</p>
  <p>Date de parution : '.$livre->anneeparution.'</p>';
if ($emprunter) {
  echo '<span class="text-danger">Indisponible</span>';
} else {
  echo '<span class="text-success">Disponible </span>';
  if (!isset($_SESSION['prenom'])) {
    echo '<h5>Pour pouvoir réserver vous devez posséder un compte et vous identifier</h5>';
  } else {
    if ($_SESSION['reservations']==0) {
      echo ' Vous ne pouvez plus emprunter de livres';
    } else {
      echo '<a href="http://localhost/Projet_Biblio-Drive/panier.php?nolivre='.$nolivre.'" class="btn btn-success" role="button"> Emprunter (ajout au panier)</a>';
    }
  }
}
echo '</div>
  <div class=" contener col-md-4 d-flex justify-content-center">
  <img src="./images/'.$livre->photo.'" style="width:200px">
  </div>';
  include 'pied_de_page.php';
?>