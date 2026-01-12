<?php
include 'entête.php'
?>
<div class="contener col-md-9 d-flex align-items-center flex-column mt-2">
    <h1 class="text-danger">Créer un membre</h1>
<?php
if ($_SESSION['profil'] != "admin") {
    header('location:accueil.php');
}else {
if(!isset($_POST['btncreermembre'])) {
    echo '<form class="d-flex flex-column border border-secondary rounded p-3 m-2" action="creer_un_membre.php" method="post">
        <span class="p-2">Mel : <input type="email" name="mel" required></span>
        <span class="p-2">Mot de passe : <input type="text" name="mdp" required></span>
        <span class="p-2">Nom : <input type="text" name="nom"></span>
        <span class="p-2">Prénom : <input type="text" name="prenom" required></span>
        <span class="p-2">Adresse : <input type="text" name="adresse" required></span>
        <span class="p-2">Ville : <input type="text" name="ville" required></span>
        <span class="p-2">Code postal : <input type="number" name="codepostal" required></span>
        <hr>
        <input type="submit" value="Créer un membre" name="btncreermembre">
    </form>';
}

if (isset($_POST['btncreermembre'])) {
    require_once('connexion.php');
    $mel = $_POST['mel'];
    $motdepasse = $_POST['mdp'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $adresse = $_POST['adresse'];
    $ville = $_POST['ville'];
    $codepostal = $_POST['codepostal'];
    $profil = "client";
    $stmt = $connexion->prepare("INSERT INTO utilisateur(mel, motdepasse, nom, prenom, adresse, ville, codepostal, profil) VALUES (:mel, :motdepasse, :nom, :prenom, :adresse, :ville, :codepostal, :profil)");
    $stmt->bindParam(':mel', $mel);
    $stmt->bindParam(':motdepasse', $motdepasse);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':prenom', $prenom);
    $stmt->bindParam(':adresse', $adresse);
    $stmt->bindParam(':ville', $ville);
    $stmt->bindParam(':codepostal', $codepostal);
    $stmt->bindParam(':profil', $profil);
    $stmt->execute();
    echo 'Ajout affectué';
}
}

include 'pied_de_page.php';
?>