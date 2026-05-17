<?php
        session_start();

        // Si déjà connecté, rediriger
        if(isset($_SESSION['user_email'])) {
            header('Location: accueil.php');
            exit();
        }

        $erreur = '';

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email']);
            $numero = trim($_POST['numero']);
            
            // Connexion à la base de données
            try {
                $connexion = new PDO('mysql:host=localhost;dbname=evenementiel', 'root', '');
                $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                
                // Vérifier l'utilisateur avec email ET numéro
                $sql = "SELECT * FROM utilisateurs WHERE email = ? AND numero = ?";
                $stmt = $connexion->prepare($sql);
                $stmt->execute([$email, $numero]);
                $utilisateur = $stmt->fetch();
                
                if($utilisateur) {
                    //  Connexion réussie
                    $_SESSION['user_id'] = $utilisateur['id'];
                    $_SESSION['user_email'] = $utilisateur['email'];
                    $_SESSION['user_nom'] = $utilisateur['nom'];
                    $_SESSION['user_numero'] = $utilisateur['numero'];
                    header('Location: accueil.php');
                    exit();
                } else {
                    $erreur = " Email ou numéro incorrect";
                }
            } catch(PDOException $e) {
                $erreur = "Erreur de connexion";
            }
        }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }

        /* Header et navigation */
        header {
            background-color: #5B4FCF;
        }

        .mod {
            text-align: center;
            padding: 20px;
            color: white;
            margin: 0;
            font-size: 32px;
        }

        nav {
            background-color: #5B4FCF;
            padding-bottom: 10px;
        }

        .page-principale {
            width: 95%;
            margin: auto;
        }

        .barre {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0;
            list-style: none;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }

        .nav_bar {
            list-style: none;
        }

        .nav_bar a {
            display: block;
            padding: 15px 25px;
            color: white;
            text-decoration: none;
            font-size: 18px;
            transition: background-color 0.3s;
        }

        .nav_bar a:hover {
            background-color: #4a3fb5;
        }

        .nav_bar img {
            vertical-align: middle;
        }

        /* Styles pour le formulaire de connexion */
        main {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 60vh;
            padding: 40px 20px;
        }

        .form-connexion {
            max-width: 400px;
            width: 100%;
            margin: auto;
            padding: 40px;
            border: 5px solid #5B4FCF;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .form-connexion h2 {
            text-align: center;
            color: #5B4FCF;
            margin-bottom: 30px;
            font-size: 28px;
        }

        .erreur {
            background-color: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #ef5350;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #5B4FCF;
        }

        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #5B4FCF;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button[type="submit"]:hover {
            background-color: #4a3fb5;
        }

        .form-connexion p {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #666;
        }

        .form-connexion p a {
            color: #5B4FCF;
            text-decoration: underline;
            padding: 0;
        }

        .form-connexion p a:hover {
            color: #4a3fb5;
        }
    </style>
</head>
<body>
    <header>
        <h1 class="mod">CONNEXION</h1>
        <nav>
            <div class="page-principale">
                <ul class="barre">
                    <li class="nav_bar"><a href="index.php"><img src="logo.png" width="50" height="50" alt="Logo"></a></li>
                    <li class="nav_bar"><a href="index.php">Accueil</a></li>
                    <li class="nav_bar"><a href="https://docs.google.com/forms/d/e/1FAIpQLSe3-AvIojXT5iJK5KAq8GOPWGAFoeHXh7mR_X-wpHnlSIAXbQ/viewform?usp=header" target="_blank">Inscription</a></li>
                    <li class="nav_bar"><a href="se_connecter.php">Se Connecter</a></li>
                    <li class="nav_bar"><a href="Evenement.php">Evenement</a></li>
                    <li class="nav_bar"><a href="contacte.php">Contact</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main>
        <div class="form-connexion">
            <h2>Connexion</h2>
            
            <?php if($erreur): ?>
                <div class="erreur"><?php echo $erreur; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="se_connecter.php">
                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" placeholder="votre@email.com" required>
                </div>
                
                <div class="form-group">
                    <label for="numero">Numéro de téléphone :</label>
                    <input type="tel" id="numero" name="numero" placeholder="0X XX XX XX XX" required>
                </div>
                
                <button type="submit">Se connecter</button>
            </form>
            
            <p>Pas encore inscrit ? <a href="https://docs.google.com/forms/d/e/1FAIpQLSe3-AvIojXT5iJK5KAq8GOPWGAFoeHXh7mR_X-wpHnlSIAXbQ/viewform?usp=header" target="_blank">Inscrivez-vous ici</a></p>
        </div>
    </main>
</body>
</html>