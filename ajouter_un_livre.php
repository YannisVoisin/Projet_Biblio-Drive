<?php
include 'entête.php'
?>
<div class="containeur-fluid d-flex row">
<div class="contener col-md-9 d-flex align-items-center flex-column">
    <h1 class="text-danger">Ajouter un livre</h1>
<?php
require_once('connexion.php');
$stmt = $connexion->prepare("SELECT noauteur, nom From auteur a");
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();

if(!isset($_POST['btnajouter'])) {
    echo '<form class="d-flex flex-column" action="ajouter_un_livre.php" method="post">
        <span>Auteur : <select name="auteur">';

    while($enregistrement = $stmt->fetch()) {
        echo '<option value="'.$enregistrement->noauteur.'" selected> '.$enregistrement->nom.' </option>';
    }
    echo'</select></span>
        <span>Titre : <input type="text" name="titre"></span>
        <span>ISBN13 : <input type="text" name="isbn"></span>
        <span>Année de parution : <input type="text" name="anneeparution"></span>
        <span>Résumé : <input type="text" name="resume"></span>
        <span>image : <input type="text" name="image"></span>
        <hr>
        <input type="submit" value="Ajouter" name="btnajouter">
    </form>';
}

if ((isset($_POST['btnajouter'])) and ($_POST['auteur']=="" or $_POST['titre']=="" or $_POST['isbn']=="" or $_POST['anneeparution']=="" or $_POST['resume']=="" or $_POST['image']=="")) {
    echo '<span class="text-danger">Vous n avez pas remplie correctement le formulaire</span>';
}elseif (isset($_POST['btnajouter'])) {
    require_once('connexion.php');
    $noauteur = $_POST['auteur'];
    $titre = $_POST['titre'];
    $isbn13 = $_POST['isbn'];
    $anneeparution = $_POST['anneeparution'];
    $detail = $_POST['resume'];
    $dateajout = date("Y-m-d");
    $photo = $_POST['image'];
    $stmb = $connexion->prepare("INSERT INTO livre(noauteur, titre, isbn13, anneeparution, detail, dateajout, photo) VALUES (:noauteur, :titre, :isbn13, :anneeparution, :detail, :dateajout, :photo)");
    $stmb->bindParam(':noauteur', $noauteur);
    $stmb->bindParam(':titre', $titre);
    $stmb->bindParam(':isbn13', $isbn13);
    $stmb->bindParam(':anneeparution', $anneeparution);
    $stmb->bindParam(':detail', $detail);
    $stmb->bindParam(':dateajout', $dateajout);
    $stmb->bindParam(':photo', $photo);
    $stmb->execute();
    echo 'Ajout affectué';
}
echo '</div>
<div class="col-md-3">';
include 'connexion_utilisateur.php';
?>
</div>
</div>