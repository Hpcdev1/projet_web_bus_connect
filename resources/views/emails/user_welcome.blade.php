<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bienvenue Mr {{ $user->first_name }} {{ $user->last_name }}</title>
</head>
<body>
    <h1>Bienvenue Mr {{ $user->first_name }} {{ $user->last_name }}</h1>
    <p>Nous sommes ravis de vous accueillir parmi nous !</p>
    <p>Voici un récapitulatif de vos informations :</p>
    <p>
        L'équipe {{ config('app.name') }}
    </p>
</body>
</html>