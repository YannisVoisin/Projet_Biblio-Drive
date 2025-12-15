<?php
$_SESSION["utilisateur"] = "visiteur";
if (!isset($_POST['btnpresser']) or isset($_POST['deconnexion'])) {
    echo '<form id="connexion" method="post">
    <div class="container d-flex justify-content-center align-items-center border col-md-3 flex-column" style="width: 250px">
        <h3>Se connecter</h3>
        <h4 class="mt-3">Identifiant</h4>
        <input class="mt-3" type="text" name="id">
        <h4 class="mt-3">Mot de passe</h4>
        <input class="mt-3" type="password" name="mdp">
        <br>
        <br>
        <input class="mt-3" type="submit" Value="Connexion" name ="btnpresser">
    </div>
    </form>';
    $_SESSION["utilisateur"] = "visiteur";
} else {
    echo '<div class="container d-flex justify-content-center align-items-center border col-md-3 flex-column" style="width: 250px">';

    require_once('connexion.php');
    $stmt = $connexion->prepare("SELECT * From utilisateur Where mel = :id AND motdepasse = :mdp");
    $stmt->setFetchMode(PDO::FETCH_OBJ);
    $id = $_POST['id'];
    $mdp = $_POST['mdp'];
    $stmt->bindValue(':id', $id);
    $stmt->bindValue(':mdp', $mdp);
    $stmt->execute();
    $utilisateur = $stmt->fetch();

    if ($utilisateur) {
        echo '<h5>'.$utilisateur->prenom.' '.$utilisateur->nom.'</h5>
        <p>'.$utilisateur->mel.'</p>
        <br>
        <p>'.$utilisateur->adresse.'</p>
        <h5>'.$utilisateur->codepostal.' '.$utilisateur->ville.'</h5>
        <br>
        <form id="deconnexion" method="post">
        <input value="Déconnexion" type="submit" name="deconnexion">';
        $statut = $utilisateur->profil;
        $_SESSION["utilisateur"] = $statut;
    }
    else{
        echo 'mauvaise valeur';
    }
    echo '</div>';
}