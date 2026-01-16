<?php
    include 'entete.php';
?>
<div class="col-md-9 mt-2">
<?php
require_once('connexion.php');
if(isset($_GET['AuteurRechercher'])) {
  $stmt = $connexion->prepare("SELECT * From livre l Inner join auteur a on(l.noauteur = a.noauteur) Where a.nom like :recherche Order By anneeparution ASC");
  $stmt->setFetchMode(PDO::FETCH_OBJ);
  $recherche = $_GET['AuteurRechercher'];
  $recherche = "%".$recherche."%";
  $stmt->bindValue(':recherche', $recherche);
  $stmt->execute();

  while($enregistrement = $stmt->fetch())
    {
      echo '<a href = "http://localhost/Projet_Biblio-Drive/detail_dun_livre.php?nolivre='.$enregistrement->nolivre.'">'.$enregistrement->titre.'('.$enregistrement->anneeparution.')</a>';
      echo '<br>';
      echo '<br>';
    }
}
include 'pied_de_page.php';
?>