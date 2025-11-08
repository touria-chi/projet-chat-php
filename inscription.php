<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>connexion - chat</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="" class="form-connexion-inscription">
        <h1>inscription</h1>
        <p class="message_error">
        </p>
        <label> adresse e-mail</label>
        <input type="email" name="email" required>
        <label>mot de passe </label>
        <input type="password" name="ndp1" class="ndp1" required>
        <label> confirmation de mot de passe </label>
        <input type="password" name="ndp2" class="ndp2" required>
        <input type ="submit" value="inscription">
        <p class="link " > vous avez un compte ? <a href ="index.php"> se connecter</a></p>
    </form>
    <script src="script.js"></script>
</body>
</html>