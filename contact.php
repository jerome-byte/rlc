

<?php

// Inclure les classes de PHPMailer
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

/*use permet d'importer les classe phpmailer de la librairie PHPMailer.
PHPMailer est la classe principale pour envoyer les mails.
Exception permet de gerer les erreurs si l'envoie échoue. */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require_once 'db_connect.php';


// ---- RÉCUPÉRER LES DONNÉES DU FORMULAIRE ----
$nom = htmlspecialchars($_POST['name']);
$email = htmlspecialchars($_POST['email']);
$message = htmlspecialchars($_POST['message']);

// ---- ENREGISTRER EN BDD ----
$stmt = $pdo->prepare("INSERT INTO utlisateur 
    (nom, email,  message) 
    VALUES (:nom, :email,  :message)");

$stmt->execute([
    ":nom" => $nom,
    ":email" => $email,
    ":message" => $message
]);

// envoie de mail
// vrifié si le formulaire à été soumis
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    /*recupere les valures entres par l'utilisateur dans le formulaire.
    ces variable serviront dans le mail*/

    $nom = htmlspecialchars($_POST["nom"]);
    $email = htmlspecialchars($_POST["email"]);
    $message = htmlspecialchars($_POST["message"]);

    /*crée une nouvel objetPHPMailer.
    true permet d'activer la gestion des erreurs pour mieux savoir si l'envoie échoue. */

    $mailer = new PHPMailer(true);

    /* le bloc try/catch pour gerer les erreurs.
    si qlq chose echoue dans try ,php passe dans catch. */

    try {

       /**indique àphp que nous allons envoyer le mail via SMTP(serveur mail).
        SMTP = protocole standard pour envoyer des mails(Gmail,Outlook)
       */
        $mailer->isSMTP();
        /*definir le serveur SMTP à utiliser.
         ici smtp.gmail pour Gmail */
        $mailer->Host       = '';
        /*active l'authentification SMTP.
        Gmail demande toujours des'authentifier pour un mail */
        $mailer->SMTPAuth   = true;
        $mailer->Username   = ''; // ton Gmail
        $mailer->Password   = '';      // mot de passe d'application
        /*smtpsecure definit le type de chiffrement(TLS pour Gmail) */
        $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        // port standard poue TLS.Alternativement,SSL port 465
        $mailer->Port       = 587;
        //l'expéditeur du mail et le nom affiché
        $mailer->setFrom('contact@rlcservices.com' ,'RLC');
        //destinataire du mail avec sont nom
        $mailer->addAddress('', 'Admin');
        //repondre au client
        $mailer->addReplyTo($email, $nom);

        //indiqué que le contenue du mail sera au format HTML
        $mailer->isHTML(true);
        // le sujet du mail
        $mailer->Subject = " Nouveau message de $nom" ;
        // le contenue du mail
        $mailer->Body    = "
        <p>Message : <i>$message</i></p>
        ";
        //definir le contenue alternative en texte brut au cas ou il ne support pas le html
        $mailer->AltBody ="Nouveau message de $nom \n$message";
        //envoie le mail avec PHPMailer 
        $mailer->send();

        // 🔹 2ème mail : confirmation au client
        $mailer2 = new PHPMailer(true);
        $mailer2->isSMTP();
        $mailer2->Host       = '';
        $mailer2->SMTPAuth   = true;
        $mailer2->Username   = ''; 
        $mailer2->Password   = ''; 
        $mailer2->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mailer2->Port       = 587;

        $mailer2->setFrom('contact@rlcservices.com', 'RLC');
        $mailer2->addAddress($email, $nom); // client
        $mailer2->isHTML(true);
        $mailer2->Subject = " Confirmation - RLC";
        $mailer2->Body    = "
            <h3>Bonjour $nom,</h3>
            <p>Merci pour votre message ! Nous l’avons bien reçu et nous vous répondrons très rapidement.</p>
            <br>
            
             <p>Votre message : <i>$message</i></p>

        ";
        $mailer2->AltBody = "<p> Bonjour $nom, merci pour votre message ! Nous l’avons bien reçu et nous vous répondrons très rapidement.</p>
        <p>Votre message : <i>$message</i></p>";

        $mailer2->send();

        
        echo "
      <p>Mail envoyé avec succès à $email</p>";
      /* si une erreur survient ( connexion,auth Gmail, port ,..) 
      ,PHPMailer la capture et affiche l'errreur précise */
    } catch (Exception $e) {
        echo "Erreur lors de l'envoi : {$mailer->ErrorInfo}";
    }
}
?>

