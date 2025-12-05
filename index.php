<?php
// ---------------------------
// Connexion à MySQL
// ---------------------------
$servername = "localhost";
$username = "root";  // identifiant par défaut de XAMPP
$password = "";      // mot de passe vide sur XAMPP
$dbname = "cyberportfolio";

// Connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Erreur connexion MySQL : " . $conn->connect_error);
}

// ---------------------------
// Traitement du formulaire
// ---------------------------
$messageEnvoye = false;

if (!empty($_POST["prenom"]) && !empty($_POST["message"])) {

    $prenom = htmlspecialchars($_POST["prenom"]);
    $message = htmlspecialchars($_POST["message"]);

    // Requête pour enregistrer le message
    $sql = "INSERT INTO messages (prenom, message) VALUES ('$prenom', '$message')";



    if ($conn->query($sql) === TRUE) {
        $messageEnvoye = true;
    } 
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyberportfolio - Jessym Nekka Galgani</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Menu -->
    <nav>
        <a href="#accueil">Accueil</a> |
        <a href="#profil">Profil</a> |
        <a href="#competences">Compétences</a> |
        <a href="#projets">Projets</a> |
        <a href="#contact">Contact</a>
    </nav>


    <!-- Accueil -->
    <section id="accueil">
        <h1>Salut, moi c’est Jessym</h1>

        <p>
            Étudiant en développement web et cybersécurité, je construis ce cyberportfolio pour présenter mon profil,
            mes compétences de base et les projets réalisés pendant le module DevSecOps.
        </p>

        <!-- Date automatique -->
        <p>
            <?php 
                echo "Nous sommes le " . date("d/m/Y") . " — bienvenue sur mon portfolio !";
            ?>
        </p>
    </section>


    <!-- Profil -->
    <section id="profil">
        <h2>Profil</h2>

        <p>
            Je suis en formation pour apprendre les bases du web : HTML, CSS, un peu de PHP, 
            et les premières notions de sécurité informatique.
        </p>
    </section>


    <!-- Compétences -->
    <section id="competences">
        <h2>Compétences</h2>

        <ul>
            <li>Créer une page en HTML</li>
            <li>Mettre en forme avec du CSS</li>
            <li>Découvrir PHP et MySQL</li>
            <li>Comprendre les bases de la sécurité (mots de passe, failles simples)</li>
        </ul>
    </section>


    <!-- Projets -->
    <section id="projets">
        <h2>Mes petits projets</h2>

        <ul>
            <li>Page d'accueil simple en HTML</li>
            <li>Mini formulaire en HTML</li>
            <li>Page stylisée avec du CSS</li>
        </ul>
    </section>


    <!-- Contact -->
    <section id="contact">
        <h2>Contact</h2>

        <p>Vous pouvez me contacter pour des renseignements, un stage ou une alternance.</p>

        <ul>
            <li>Email : <a href="mailto:jnekkagalgani@guardiaschool.fr">Clique ici</a></li>
            <li>LinkedIn : <a href="https://www.linkedin.com/in/jessym-nekka-galgani-6bb286389">Mon profil</a></li>
        </ul>

        <!-- Formulaire -->
        <h3>Me laisser un message :</h3>

        <form method="POST">
            <label for="prenom">Votre prénom :</label><br>
            <input type="text" id="prenom" name="prenom" required><br><br>

            <label for="message">Votre message :</label><br>
            <textarea id="message" name="message" required></textarea><br><br>

            <button type="submit">Envoyer</button>
        </form>

        <!-- Message de confirmation -->
        <?php if ($messageEnvoye): ?>
            <p style="color: green; font-weight: bold;">
                Merci ! Votre message est bien enregistré.
            </p>
        <?php endif; ?>
    </section>


    <!-- Footer -->
    <footer>
        <p>© 2025 — Cyberportfolio débutant de Jessym</p>
    </footer>

</body>
</html>