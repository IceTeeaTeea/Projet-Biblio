<?php
session_start();
require_once('connexion.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des livres d’un auteur </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body>
    <div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<?php
					require_once("Navbar.php");
				?>
			</div>
			<div class="col-sm-3" >
					<img class="img-fluid" src="Data/image/biblio.jpg" alt="Image d'une bibliothèque">
			</div>
		</div>
		<div class="row">
		   <div class="col-sm-9">
                <?php
                $auteur = $_GET['auteur'];
              
                $stmt = $connexion->prepare(
                    "SELECT livre.nolivre, livre.titre, livre.anneeparution
                    FROM livre
                    INNER JOIN auteur ON livre.noauteur = auteur.noauteur
                    WHERE auteur.nom LIKE '$auteur';"           
                );
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                while($enregistrement = $stmt->fetch())
                {                  
                    echo "<a href=UC2.php>".$enregistrement->titre."(".$enregistrement->anneeparution.")</a>";
                    echo '<br>';
                }       
                ?>  
			</div>
			<div class="col-sm-3">
					<?php
						require_once("Authentification.php");
					?>
			</div>
		</div>
	</div>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js" integrity="sha384-89aa4glufciPv46aKltztWQEmk+Tu9W2RhzXr6VcnUUEub7F8+06RcL2RYLCOHUq" crossorigin="anonymous"></script>
</body>
</html>
