<?php
require_once 'config.php';

// Se já está logado, manda de volta pro painel
if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    header("Location: index.php");
    exit();
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo PAINEL_NAME; ?> - Acesso Negado</title>
    <meta http-equiv="refresh" content="2; url=login.php">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Helvetica, Arial, sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1), 0 8px 16px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 440px;
            padding: 40px 32px;
        }
        .icon {
            width: 80px;
            height: 80px;
            background: #fee2e2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }
        .icon svg {
            width: 40px;
            height: 40px;
            fill: none;
            stroke: #d1242f;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        h1 {
            color: #1c1e21;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        p {
            color: #65676b;
            font-size: 15px;
            line-height: 1.5;
            margin-bottom: 28px;
        }
        .btn-login {
            display: inline-block;
            padding: 12px 48px;
            background: #1877f2;
            border: none;
            border-radius: 6px;
            color: #fff;
            font-size: 17px;
            font-weight: 700;
            text-decoration: none;
            font-family: inherit;
            transition: background 0.2s;
        }
        .btn-login:hover {
            background: #166fe5;
        }
        .brand {
            margin-top: 32px;
            color: #bec3c9;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">
            <svg viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                <line x1="12" y1="16" x2="12" y2="19"></line>
            </svg>
        </div>
        <h1>Acesso Não Autorizado</h1>
        <p>Você precisa estar logado para acessar esta página.<br>Redirecionando...</p>
        <a href="login.php" class="btn-login">Fazer Login</a>
        <div class="brand"><?php echo PAINEL_NAME; ?></div>
    </div>
</body>
</html>
