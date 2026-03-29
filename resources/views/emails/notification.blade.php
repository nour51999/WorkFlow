<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Notification Projet</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .header {
            background: #4f46e5;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 1.5em;
            font-weight: bold;
        }
        .body {
            padding: 20px;
            line-height: 1.6;
            color: #333;
        }
        .footer {
            padding: 15px 20px;
            font-size: 0.85em;
            color: #666;
            border-top: 1px solid #e5e7eb;
        }
        .btn {
            display: inline-block;
            background-color: #4f46e5;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            margin-top: 15px;
        }
        .btn:hover {
            background-color: #4338ca;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            Notification Projet
        </div>

        <div class="body">
            <p>Bonjour,</p>

            <p>{{ $messageText }}</p>

            @if(isset($link) && $link)
                <a href="{{ $link }}" class="btn">Voir la tâche</a>
            @endif
        </div>

        <div class="footer">
            Merci d'utiliser votre application de gestion de tâches et projets !
        </div>
    </div>
</body>
</html>