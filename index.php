<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini-Projet PHP-TP1</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <?php
    //1.Initialisation des variables

    $error_msg = "";
    $success_msg = "";
    $fichier = "messages_data.txt";
    $messages ="";

    
    //2.Traitement du formulaire


    //$_SERVER["REQUEST_METHOD"]: Méthode de requête utilisée
    // pour accéder à la page
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
     //Récupération et nettoyage des données
        $nom = trim($_POST['nom'] ?? "");//trim: Supprime les espaces inutiles
        $message = trim($_POST['message'] ?? "");
        //?? "": ou valeur par défaut vide si non défini
    
        //Vérification des champs
        //empty: Vérifie si une variable est vide
        if (empty($nom) || empty($message)) {
            $error_msg = "Tous les champs sont obligatoires.";
        } else {
            // seécurisation des données avec contre XSS en utilisant htmlspecialchars()
            $nom = htmlspecialchars($nom);
            $message = htmlspecialchars($message);
            
            // Date Actuelle
            $date = date("d/m/Y H:i");

            // Format de message à enregistrer
            $contenu = "Nom : $nom\n";//Initialisation de la variable
            $contenu .= "Message : $message\n";//concaténation
            $contenu .= "Date d'ajout : $date\n";
            $contenu .="--------------------------\n";

            // Enregistrement dans le fichier
            $handle = fopen($fichier,"a");
            if($handle){
                fwrite($handle,$contenu);
                fclose($handle);
                $success_msg = "Message enregistré avec succès";

            }else{
                $error_msg = "Erreur lors de l'ouverture du fichier";
            }
        }
    }

    
    //3.Lecture des messages

    if(file_exists($fichier)){
        // Récupération du contenu des messages
        $messages = file_get_contents($fichier);
    }
    

    ?>

    <div class="container">
        <h1>Gestion de message Visiteurs</h1>

     
        <!--Message d'erreur ou de succès-->
        <?php
        if  ($error_msg) : ?>
        <p class="error"><?= $error_msg ?></p>
        <?php endif ?>

         <?php
        if  ($success_msg) : ?>
        <p class="success"><?= $success_msg ?></p>
        <?php endif ?>

        <!--Formulaire-->
        <form action="" method="post">
            <label for="nom">Nom du Visiteur:</label>
            <input type="text" name="nom" placeholder="Votre nom">

            <label for="message">Message du Visiteur :</label>
            <textarea name="message" rows="4" placeholder="Votre message"></textarea>
            <button type="submit" class="btn">Envoyer votre message</button>
        </form>

        <!--Affichage des messages-->
         <h2>Message enregistrés</h2>
         <?php if(!empty($messages)):?>
            <pre><?= $messages ?></pre>
            <?php else: ?>
                <p>Aucun message enregistrépour le moment</p>
                <?php endif ?>
    </div>
</body>
</html>