<?php 
?>
<!DOCTYPE html>
<html>
<link href="assets\css\index.css" rel="stylesheet" />
<div class="container">
    <div class="widget-left">
    <img class="image" src="assets\images\arthur.png"/>

    <p>Je suis une personne curieuse, calme et persévérante, passionnée par l'informatique 
    et les nouvelles technologies.<br>
    J'aime apprendre, découvrir de nouvelles choses et relever des défis.<br>

    Je suis également intéressé par la musique, la création et les projets numériques.</p>
    </div>

    <div class="widget-right">
    <form action="formation_certif/formation.php" method="get">
        <button type="submit" class="btn">Formation</button>
    </form>
    <form action="formation_certif/certif.php" method="get">
        <button type="submit" class="btn">Certification</button>
    </form>
    <form action="exp_pro.php" method="get">
        <button type="submit" class="btn">Expérience Professionnel</button>
    </form>
    <form action="competence.php" method="get">
        <button type="submit" class="btn">Compétences</button>
    </form>
    <form action="projet.php" method="get">
        <button type="submit" class="btn">Mes projets</button>
    </form>

    </div>
</div>

</body>
</html>