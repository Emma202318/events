<?php

require_once('connexion.php'); 




//2. Récupérarion des données
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
    $nom = mysqli_real_escape_string($link, $_POST['nom'] ?? '');
    $prenom = mysqli_real_escape_string($link, $_POST['prenom'] ?? '');
    $email = mysqli_real_escape_string($link, $_POST['email'] ?? '');
    $telephone = mysqli_real_escape_string($link, $_POST['telephone'] ?? '');
    $type_event =  mysqli_real_escape_string($link, $_POST['type_event'] ?? '');
    $date_event = mysqli_real_escape_string($link, $_POST['date_event'] ?? '');
    $nb_invites = (int)($_POST['nb_invites'] ?? 0);
    $service_requis =  mysqli_real_escape_string($link, $_POST['service_requis'] ?? '');
    $message =  mysqli_real_escape_string($link, $_POST['message'] ?? '');

   

    // 4. PRÉPARATION ET EXÉCUTION DE LA REQUÊTE SQL


    $sql = "INSERT INTO reservations ( nom, prenom, email, telephone, type_event, date_event, nb_invites, service_requis, message)
            VALUES ('$nom', '$prenom', '$email', '$telephone', '$type_event', '$date_event', '$nb_invites', '$service_requis', '$message')";

    $result = mysqli_query($link, $sql);

        if ($result) {
            // Si $result est TRUE (succès de la requête)
            $last_id = mysqli_insert_id($link);
            
            // 5. MESSAGE DE SUCCÈS
            echo "Demande de réservation #$last_id envoyée avec succès. Nous vous contacterons bientôt !";
         
        } else {
            // Si $result est FALSE (échec de la requête)
            echo "Erreur lors de l'enregistrement de la réservation : " . mysqli_error($link);
        }
    
    // 7. FERMETURE DE LA CONNEXION
    mysqli_close($link);

} else {
    // Rediriger si on essaie d'accéder au script directement sans soumettre le formulaire
    header("Location: reservation.html");
    // exit();
}
?>