<?php
include 'entête.php'
?>

<div class ="containeur-fluid d-flex row">
<div class="container d-flex justify-content-center align-items-center border col-md-9 flex-column" style="width: 600px">
<h1 class="d-flex justify-content-center" style="color: lime">Votre panier</h1>
<br>

<?php
if (!isset($_SESSION['prenom'])) {
    echo '<hr> Pour pouvoir visionner votre pannier, il faut que vous vous connectiez à votre compte client.';
} else {
    if (isset($_GET['nolivre'])) {
        require_once('connexion.php');
        $nolivre = $_GET['nolivre'];
        $stmt = $connexion->prepare("SELECT * FROM livre l Inner Join auteur a on(l.noauteur = a.noauteur)  WHERE nolivre = :nolivre");
        $stmt->bindValue(':nolivre', $nolivre);
        $stmt->setFetchMode(PDO::FETCH_OBJ);
        $stmt->execute();
        $livre = $stmt->fetch();
        $_SESSION['panier']['tableaupanier'][$nolivre] = ''.$livre->prenom.' '.$livre->nom.' - '.$livre->titre.' ('.$livre->anneeparution.')';
        header("Location: pannier.php");
    }

    if (isset($_GET['suprimer'])) {
        $livresuprimer = $_GET['suprimer'];
        unset($_SESSION['panier']['tableaupanier'][$livresuprimer]);
        header("Location: pannier.php");
    }

    require_once('connexion.php');
    $stmd = $connexion->prepare("SELECT COUNT(*) AS total FROM emprunter Where mel = :mel");
    $stmd->bindParam(':mel', $_SESSION['mail']);
    $stmd->execute();
    $emprunts = $stmd->fetch(PDO::FETCH_OBJ);
    $_SESSION['reservations'] = 5- (count($_SESSION['panier']['tableaupanier']) + $emprunts->total);
    echo '<h6 class="d-flex justify-content-center" style="color: blue">(encore '.$_SESSION["reservations"].' réservation(s) possible(s), '.$emprunts->total.' emprunt(s) en cours)</h6>';

    foreach ( $_SESSION['panier']['tableaupanier'] as $x => $value) {
        echo '<div class="elements">';
        echo "<br>
        <br>";
        echo ''.$value.'<a href="http://localhost/Projet_Biblio-Drive/pannier.php?suprimer='.$x.'" class="btn btn-white border-black" type="button">Annuler</a>';
        echo '</div>';
    }
    echo '<br><a href="http://localhost/Projet_Biblio-Drive/pannier.php?bouton=valider." class="btn btn-white border-black" type="button">Valider le panier</a>';

    if (isset($_GET['bouton'])) {
        require_once('connexion.php');
        $mel = $_SESSION['mail'];
        $dateemprunt = date("Y-m-d");
        $stmc = $connexion->prepare("INSERT INTO emprunter(mel, nolivre, dateemprunt) VALUES (:mel, :nolivre, :dateemprunt)");
        foreach ($_SESSION['panier']['tableaupanier'] as $nolivre => $value) {
            $stmc->bindParam(':mel', $mel);
            $stmc->bindParam(':nolivre', $nolivre);
            $stmc->bindParam(':dateemprunt', $dateemprunt);
            $stmc->execute();
        }
        $_SESSION['panier']['tableaupanier'] = [];
        header("Location: pannier.php");
        echo 'Emprunt effectué';
    }
}
echo '</div>';
echo '<div class="col-md-3">';
include 'connexion_utilisateur.php';
?>
</div>
</div>