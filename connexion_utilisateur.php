<?php
$status = '';
if (isset($_SESSION['prenom'])) {
    echo '<div class="container d-flex justify-content-center align-items-center border col-md-3 flex-column border-secondary rounded" style="width: 250px">';
    echo '<h5>'.$_SESSION['prenom'].' '.$_SESSION['nom'].'</h5>
    <p>'.$_SESSION['mail'].'</p>
    <br>
    <p>'.$_SESSION['adresse'].'</p>
    <h5>'.$_SESSION['codepostal'].' '.$_SESSION['ville'].'</h5>
    <br>
    <form id="deconnexion" method="post">
    <input class="btn btn-danger" value="Déconnexion" type="submit" name="btndeconnexion">';
    if (isset($_POST['btndeconnexion'])) {
        session_destroy();
        header('location:accueil.php');
    }
    echo '</div>';

} elseif (isset($_POST['btnconnexion'])) {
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
        $_SESSION['mail'] = $utilisateur->mel;
        $_SESSION['nom'] = $utilisateur->nom;
        $_SESSION['prenom'] = $utilisateur->prenom;
        $_SESSION['adresse'] = $utilisateur->adresse;
        $_SESSION['ville'] = $utilisateur->ville;
        $_SESSION['codepostal'] = $utilisateur->codepostal;
        $_SESSION['profil'] = $utilisateur->profil;
        $_SESSION['panier']= array("tableaupanier"=>$panier, "mail"=>$utilisateur->mel);
        $_SESSION['panier']['tableaupanier'] = [];
        require_once('connexion.php');
        $stmd = $connexion->prepare("SELECT COUNT(*) AS total FROM emprunter Where mel = :mel");
        $stmd->bindParam(':mel', $_SESSION['mail']);
        $stmd->execute();
        $emprunts = $stmd->fetch(PDO::FETCH_OBJ);
        $_SESSION['reservations'] = 5- (count($_SESSION['panier']['tableaupanier']) + $emprunts->total);
        $_SESSION['emprunts'] = $emprunts->total;
        header('location:accueil.php');
    } else {
        echo "Identifiant et/ou mot de passe incorrect, revenez à l'accueil pour réessayer";
    }

} elseif (!isset($_SESSION['prenom'])) {
    echo '<form id="connexion" method="post">
    <div class="container d-flex justify-content-center align-items-center border col-md-3 flex-column border-secondary rounded" style="width: 250px">';
        echo '<h3>Se connecter</h3>
        <h4 class="mt-3">Identifiant</h4>
        <input class="mt-3" type="email" name="id">
        <h4 class="mt-3">Mot de passe</h4>
        <input class="mt-3" type="password" name="mdp">
        <br>
        <br>
        <input class="mt-3 mb-2" type="submit" Value="Connexion" name ="btnconnexion">
    </div>
    </form>';
    
}
