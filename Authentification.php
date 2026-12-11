<?php
if (isset($_POST['btnSeConnecter'])) {
    $mel = $_POST['mel'];
    $motdepasse = $_POST['motdepasse'];
    $stmt = $connexion->prepare("SELECT * FROM utilisateur WHERE mel = :mel");
    $stmt->bindValue(":mel", $mel);
    $stmt->setFetchMode(PDO::FETCH_OBJ);
    $stmt->execute();
    $utilisateur = $stmt->fetch();
    if ($utilisateur && password_verify($motdepasse, $utilisateur->motdepasse)) {
        $_SESSION["mel"] = $utilisateur->mel;
        $_SESSION["nom"] = $utilisateur->nom;
        $_SESSION["prenom"] = $utilisateur->prenom;
        $_SESSION["profil"] = $utilisateur->profil;
        $_SESSION["codepostal"] = $utilisateur->codepostal;
        $_SESSION["ville"] = $utilisateur->ville;
        $_SESSION["adresse"] = $utilisateur->adresse;
        //$_SESSION["user"] = $utilisateur;
    } else {
        echo "Identifiant ou mot de passe incorect";
    }
}
?>
<div class="col-md-4" > 
    <img class="img-fluid" src="Data/image/biblio.jpg" alt="Image d'une bibliothèque">
    <?php if (isset($_SESSION["mel"])) { ?> 
    
    <div style="border: 2px solid #222; padding: 12px; border-radius: 6px;">                 
        <div style="text-align: center;">                              
            <form method="post" action="">      
            <br>
            <?php
            if ($_SESSION['profil'] == 'admin') { ?>
            <p style="font-size: 24px; font-weight: bold; text-align: center;">  Administrateur :</p>
            <p><?php echo $_SESSION["prenom"]; ?> <?php echo $_SESSION["nom"]; ?></p>
            <p><?php echo $_SESSION["mel"]; ?></p><br><br><br>
            <?php } else { ?>

            <p><?php echo $_SESSION["prenom"]; ?> <?php echo $_SESSION["nom"]; ?></p>
            <p><?php echo $_SESSION["mel"]; ?></p><br>
            <p><?php echo $_SESSION["adresse"]; ?> </p>
            <p><?php echo $_SESSION["codepostal"]; ?> <?php echo $_SESSION["ville"]; ?></p>
            <p><?php //echo $utilisateur->prenom; ?> </p>
            <?php }
            ?>
            <div style="border: 2px solid #222; padding: 6px; border-radius: 4px;">
                <a href="deconnexion.php" class="btn btn">Se déconnecter</a>
            </div>
            </form>
        </div> 
    </div> 
   
        
    <?php } else { ?>

    <div style="border: 2px solid #222; padding: 12px; border-radius: 6px;">                 
        <div style="text-align: center;">                              
            <form method="post" action="">
            <p> Se connecter </p>                                               
            <label for="mel">Identifiant</label><br>
            <input type="email" id="mel" name="mel"><br>

            <label for="motdepasse">Mot de passe</label><br>
            <input type="password" id="motdepasse" name="motdepasse"><br>

            <button type="submit" class="btn" name="btnSeConnecter">Connexion</button>
            </form>
        </div> 
    </div>   
    <?php } ?>    
</div>