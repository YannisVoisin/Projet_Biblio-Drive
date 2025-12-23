<?php
include 'entête.php'
?>
<div class ="containeur-fluid d-flex row">
<div class="container d-flex justify-content-center align-items-center border col-md-9 flex-column" style="width: 400px">
<h1 class="d-flex justify-content-center" style="color: lime">Votre pannier<h1>
<br>
<h6 class="d-flex justify-content-center" style="color: blue">(Nombre de réservation possible restante)</h6>
<?php
for ($x = 1; $x <= $_SESSION['réservation']; $x++) {
    echo '<div class="elements">';
    echo "<br>
    <br>";
    echo ''.$_SESSION["auteur"][$x].' - '.$_SESSION["titre"][$x].' ('.$_SESSION["date"][$x].') <a class="btn btn-white border-black" type="button">Annuler</a>';
    echo '</div>';
}
echo '</div>';
echo '<div class="col-md-3">';
include 'connexion_utilisateur.php'
?>
</div>
</div>