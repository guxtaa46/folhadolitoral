<?php
require_once 'config.php';

// Se já está logado, redireciona
if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    header("Location: index.php");
    exit();
}

$erro = '';
if (isset($_POST['user']) && isset($_POST['pass'])) {
    if (autenticar($_POST['user'], $_POST['pass'])) {
        header("Location: index.php");
        exit();
    } else {
        $erro = 'Usuário ou senha incorretos.';
    }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo PAINEL_NAME; ?> - Login</title>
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
        .login-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }
        .login-brand {
            text-align: center;
        }
        .login-brand h1 {
            color: #1877f2;
            font-size: 42px;
            font-weight: 700;
            letter-spacing: -1px;
        }
        .login-brand p {
            color: #606770;
            font-size: 16px;
            margin-top: 4px;
        }
        .login-container {
            background: #fff;
            border-radius: 8px;
            padding: 24px;
            width: 100%;
            max-width: 396px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1), 0 8px 16px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 14px;
        }
        .form-group input {
            width: 100%;
            padding: 14px 16px;
            background: #f5f6f7;
            border: 1px solid #dddfe2;
            border-radius: 6px;
            color: #1c1e21;
            font-size: 17px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-group input:focus {
            border-color: #1877f2;
            box-shadow: 0 0 0 2px rgba(24,119,242,0.2);
            background: #fff;
        }
        .form-group input::placeholder {
            color: #90949c;
        }
        .btn-login {
            width: 100%;
            padding: 14px;
            background: #1877f2;
            border: none;
            border-radius: 6px;
            color: #fff;
            font-size: 20px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.2s;
            margin-top: 6px;
        }
        .btn-login:hover {
            background: #166fe5;
        }
        .erro-msg {
            background: #ffebe9;
            border: 1px solid #ff818266;
            color: #d1242f;
            padding: 12px 16px;
            border-radius: 6px;
            text-align: center;
            font-size: 14px;
            margin-bottom: 14px;
        }
        .divider {
            border-bottom: 1px solid #dadde1;
            margin: 20px 0;
        }
        .login-footer {
            text-align: center;
            color: #65676b;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-brand">
            <h1><?php echo PAINEL_NAME; ?></h1>
            <p>Entre com sua conta para acessar o painel</p>
        </div>
        <div class="login-container">
            <?php if ($erro): ?>
                <div class="erro-msg"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <input type="text" id="user" name="user" placeholder="Usuário" required autofocus>
                </div>
                <div class="form-group">
                    <input type="password" id="pass" name="pass" placeholder="Senha" required>
                </div>
                <button class="btn-login" type="submit">Entrar</button>
            </form>
            <div class="divider"></div>
            <div class="login-footer"><?php echo PAINEL_NAME; ?> &copy; <?php echo date('Y'); ?></div>
        </div>
    </div>
</body>
</html>
