<?php
require_once('connexion.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projet-Biblio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
 
</head>
<body>
    <header>
        <div class="container-fluid">
            <div class="row">                                 
                <div class="col-md-8">
                    <p>La Bibliothèque de Moulinsart est fermée au public jusqu'à nouvel ordre. Mais il vous est possible de réserver et retirer vos livres via notre service Biblio Drive !</p>
                    <nav class="navbar navbar-expand-md bg-primary">                        
                        <form class="form-inline" action="UC1.php" method="get">
                            <input type="text" name="auteur"  placeholder="Rechercher dans le catalogue (saisie du nom de l'auteur)">
                            <button type="submit" class="btn btn-primary">Valider</button>
                        </form>
                        <a class="btn btn-light" href="UC5.php">Panier</a>
                    </nav>
                    <br>
                    <div id="carouselExampleIndicators" class="carousel carousel-dark slide mx-auto" style="max-width: 450px;" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                    </div>

                    <div class="carousel-inner">
                    <?php
                        $stmt = $connexion->prepare("SELECT titre,photo FROM livre ORDER BY dateajout DESC LIMIT 3");
                        $stmt->setFetchMode(PDO::FETCH_OBJ);
                        $stmt->execute();

                        $active = "active";

                        while ($enregistrement = $stmt->fetch()) { 
                    ?>
                        <div class="carousel-item <?php echo $active; ?>">
                            <img src="Data/image/<?php echo $enregistrement->photo; ?> "class="d-block w-100" style="height: 400px; object-fit: contain; object-position: center;" alt="...">
                        </div>
                    <?php
                            $active = ""; 
                        }     
                    ?>
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                </div>

  

                <div class="col-md-4" > 
                    <img class="img-fluid" src="Data/image/biblio.jpg" alt="Image d'une bibliothèque">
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
                </div>
                
                
            </div>
        </div>
        
    </header>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js" integrity="sha384-89aa4glufciPv46aKltztWQEmk+Tu9W2RhzXr6VcnUUEub7F8+06RcL2RYLCOHUq" crossorigin="anonymous"></script>
</body>

</html>