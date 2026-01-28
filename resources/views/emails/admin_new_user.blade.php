<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nouvel utilisateur inscrit</title>
</head>
<body>
    <h1>Nouvel utilisateur inscrit</h1>
    <p>Un nouvel utilisateur s'est inscrit :</p>
    <ul>
        <li><strong>Nom :</strong> {{ $user->first_name }} {{ $user->last_name }}</li>
        <li><strong>Email :</strong> {{ $user->email }}</li>
        <li><strong>Téléphone :</strong> {{ $user->country_code }} {{ $user->phone }}</li>
    </ul>
</body>
</html>