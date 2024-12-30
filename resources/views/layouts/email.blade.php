<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .email-content {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        h2 {
            color: #34495e;
            font-size: 20px;
            margin-top: 30px;
        }
        .details {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .admin-message {
            border-left: 4px solid #3498db;
            padding-left: 15px;
            margin: 20px 0;
        }
        .next-steps {
            margin: 30px 0;
        }
        .next-steps ol {
            padding-left: 20px;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    @yield('content')

    <div class="footer">
        <p>UPMSC - Université Privée Maroco-Sénégalaise de Casablanca</p>
        <p>Ceci est un message automatique, merci de ne pas y répondre directement.</p>
    </div>
</body>
</html>
