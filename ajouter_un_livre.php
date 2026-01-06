<?php
include 'entête.php'
?>

<div class="contener col-md-9 d-flex align-items-center flex-column">
    <h1 class="text-danger">Ajouter un livre</h1>
    <form class="d-flex flex-column" action="ajouter_un_livre.php" method="post">
        <span>Auteur : <select name="auteur">
<?php
require_once('connexion.php');
$stmt = $connexion->prepare("SELECT noauteur, nom From auteur a");
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
while($enregistrement = $stmt->fetch()) {
    echo '<option value="'.$enregistrement->noauteur.'" selected> '.$enregistrement->nom.' </option>';
}
?>
        </select></span>
        <span>Titre : <input type="text" name="titre"></span>
        <span>ISBN13 : <input type="text" name="isbn"></span>
        <span>Année de parution : <input type="text" name="anneeparution"></span>
        <span>Résumé : <input type="text" name="resume"></span>
        <span>image : <input type="text" name="image"></span>
        <hr>
        <input type="submit" value="Ajouter" name="btnajouter">
    </form>
</div>
<?php
if (isset($_GET['btnajouter'])) {
    
}