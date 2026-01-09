<?php
include 'entête.php'
?>
<div class="contener col-md-9 d-flex align-items-center flex-column">
    <h1 class="text-danger">Ajouter un livre</h1>
<?php
require_once('connexion.php');
$stmt = $connexion->prepare("SELECT noauteur, nom From auteur a");
$stmt->setFetchMode(PDO::FETCH_OBJ);
$stmt->execute();
if ($_SESSION['profil'] != "admin") {
    header('location:accueil.php');
}else {
if(!isset($_POST['btnajouter'])) {
    echo '<form class="d-flex flex-column" action="ajouter_un_livre.php" method="post">
        <span>Auteur : <select name="auteur">';

    while($nomauteur = $stmt->fetch()) {
        echo '<option value="'.$nomauteur->noauteur.'" selected> '.$nomauteur->nom.' </option>';
    }
    echo'</select></span>
        <span>Titre : <input type="text" name="titre" required></span>
        <span>ISBN13 : <input type="text" name="isbn"required></span>
        <span>Année de parution : <input type="text" name="anneeparution" required></span>
        <span>Résumé : <input type="text" name="resume" required></span>
        <span>image : <input type="text" name="image" required></span>
        <hr>
        <input type="submit" value="Ajouter" name="btnajouter">
    </form>';
}
if (isset($_POST['btnajouter'])) {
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
}
include 'pied_de_page.php';
?>