<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Certificadora</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 1.5rem;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s ease;
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .welcome-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .welcome-card h2 {
            color: #333;
            margin-bottom: 1rem;
        }
        
        .user-details {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        
        .user-details p {
            margin-bottom: 0.5rem;
            color: #555;
        }
        
        .user-details strong {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Certificadora - Dashboard</h1>
        <div class="user-info">
            <span>Bem-vindo, {{ Auth::user()->name }}!</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">Sair</button>
            </form>
        </div>
    </div>
    
    <div class="container">
        <div class="welcome-card">
            <h2>Bem-vindo ao Sistema Certificadora</h2>
            <p>Você está logado com sucesso no sistema.</p>
            
            <div class="user-details">
                <p><strong>Nome:</strong> {{ Auth::user()->name }}</p>
                <p><strong>CPF:</strong> {{ Auth::user()->cpf }}</p>
                <p><strong>E-mail:</strong> {{ Auth::user()->email }}</p>
                <p><strong>Último acesso:</strong> {{ Auth::user()->updated_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
    </div>
</body>
</html>