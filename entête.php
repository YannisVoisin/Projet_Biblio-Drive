<html lang="fr">
<head>
  <title>Biblio-Drive : Le site de la biblioyhèque de Moulinsart</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="./accueil.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
  <body>
<?php
session_start();
?>
    <div class="container-fluid">
        <div class = "row">
            <div class="col-md-9">
                <p>
                    La Blibliothèque de Moulinsart est fermé au public jusqu'à nouvel ordre mais il vous est possible de réserver et retirer vos livres via notre service Biblio Drive !
                </p>
<?php
if (isset($_SESSION['profil']) and $_SESSION['profil']=="admin") {
    echo '<div class="container border border-secondary bg-secondary rounded p-2"><a href="ajouter_un_livre.php" class="btn">Ajouter un livre</a> <a href="creer_un_membre.php" class="btn">Créer un membre</a></div>';
} else {
    echo '<nav class="navbar bg-secondary rounded pb-0 pt-3 px-2">
    <div class="container">
    <form class="d-flex" action="recherche_traiter.php" method="get">
    <input class="barre-recherche form-control me-2" type="text" placeholder="Rechercher dans le catalogue (saisie du nom de l auteur)" name="AuteurRechercher" style="width:800px">
    <input class="btn btn-primary mx-2" type="submit" value="Rechercher">
    <a href="panier.php" class="btn btn-success" type="button">Panier</a>
    </form>
    </div>
    </nav>';
}
   
?>                     
            </div>
            <div class="col-md-3">
                <a class="d-flex justify-content-center" href="accueil.php"><img src = "./images/logo.png" style="width:40%"></a>
            </div>
        </div>
    </div>
    <div class="containeur-fluid d-flex row">