<?php
require_once('connexion.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail d’un livre</title>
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
		   <div class="col-sm-5">       
                <?php
                $stmt = $connexion->prepare(
                    "SELECT auteur.nom, auteur.prenom, livre.isbn13, livre.photo, livre.detail 
                    FROM livre
                    INNER JOIN auteur ON livre.noauteur = auteur.noauteur
                    WHERE auteur.nom LIKE :auteur;"
                );
                $stmt->bindValue(':auteur', $auteur);
                $stmt->setFetchMode(PDO::FETCH_OBJ);
                $stmt->execute();
                $enregistrement = $stmt->fetch();

                echo "Auteur : " . $enregistrement->prenom . " " . $enregistrement->nom . "<br>";
                echo "ISBN13 : " . $enregistrement->isbn13 . "<br>";
                echo "<p style='color:red;'>Résumé du livre</p>";
                echo $enregistrement->detail;
                ?>

            </div>
            <div class="col-sm-4">   
                <img src="Data/image/<?php echo $enregistrement->photo; ?>" class="d-block w-100" style="height: 400px; object-fit: contain; object-position: bottom right;" alt="...">             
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
