<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zarabiaj Online</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; 
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); 
            color: #ffffff; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            overflow: hidden; 
        }
        .container { 
            text-align: center; 
            padding: 30px; 
            max-width: 500px; 
            width: 100%; 
        }
        .badge {
            background: rgba(34, 197, 94, 0.2);
            color: #4ade80;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 20px;
        }
        h1 { font-size: 32px; font-weight: 800; line-height: 1.2; margin-bottom: 15px; }
        h1 span { color: #38bdf8; }
        p { font-size: 16px; color: #94a3b8; margin-bottom: 30px; line-height: 1.5; }
        .btn { 
            display: inline-block; 
            width: 100%; 
            background: #38bdf8; 
            color: #0f172a; 
            padding: 18px 30px; 
            font-size: 18px; 
            font-weight: bold; 
            text-decoration: none; 
            border-radius: 12px; 
            box-shadow: 0 4px 20px rgba(56, 189, 248, 0.4);
            transition: transform 0.2s, background 0.2s; 
        }
        .btn:hover { transform: translateY(-2px); background: #7dd3fc; }
    </style>
</head>
<body>

    <div class="container">
        <!-- Mały chwytliwy status na górze -->
        <span class="badge">Oferta Limitowana Czasowo</span>
        
        <!-- Główny nagłówek - zmień tekst pod swoją niszę -->
        <h1>Zarabiaj <span>$25 na godzinę</span> bez wychodzenia z domu!</h1>
        
        <!-- Podtytuł budujący szybkie zaufanie i prostotę -->
        <p>Prosty system dla każdego. Wypłaty bezpośrednio na Twoje konto w 24h. Rejestracja zajmuje tylko 60 sekund.</p>
        
        <!-- Twój przycisk z reflinkiem - target="_blank" rozbija ramkę iframe! -->
        <a href="TUTAJ_WLEJ_SWÓJ_REFLINK" target="_blank" class="btn">Odbierz Darmowe Konto Teraz &rarr;</a>
    </div>

</body>
</html>
