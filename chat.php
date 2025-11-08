<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tchiguer539@gmail.com / chat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="chat">
        <div class="button_email">
            <span>
                tchiguer539@gmail.com
            </span>
            <a href ="" class="deconnexion_btn">deconnexion</a>
        </div>
        <div class="message_box">
            <div class="message your_message">
                <span >vous</span>
                <p>Bonjour, comment ça va ?</p>
                <p class="date"> 08-11-2025 19:43</p>
            </div>
            <div class="message other_message">
                <span> azerty@gmail.com</span>
                <p>Salut! Ça va bien, merci. Et toi ?</p>
                <p class="date"> 08-11-2025 19:43</p>
            </div>
        </div>
        <div class="send_message" method="POST">
            <textarea name="message" cols="30" rows="2" placeholder="Votre message..."></textarea>
            <input type="submit" value="envoyer" name="send">
        </div>

    </div>
</body>
</html>