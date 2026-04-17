<?php
require_once 'config.php';
verificarLogin();

$msg = '';
$tipo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_login = isset($_POST['novo_login']) ? trim($_POST['novo_login']) : '';
    $nova_senha = isset($_POST['nova_senha']) ? $_POST['nova_senha'] : '';
    $confirmar  = isset($_POST['confirmar']) ? $_POST['confirmar'] : '';

    if ($novo_login === '' || $nova_senha === '') {
        $msg = 'Preencha todos os campos.';
        $tipo = 'erro';
    } elseif ($nova_senha !== $confirmar) {
        $msg = 'As senhas não coincidem.';
        $tipo = 'erro';
    } elseif (strlen($nova_senha) < 4) {
        $msg = 'A senha deve ter pelo menos 4 caracteres.';
        $tipo = 'erro';
    } else {
        saveCredentials($novo_login, $nova_senha);
        $msg = 'Login e senha alterados com sucesso!';
        $tipo = 'ok';
    }
}

$creds = getCredentials();
?>
<!DOCTYPE html>
<html>
<head>
    <base href="<?php echo getBaseUrl(); ?>">
    <title><?php echo PAINEL_NAME; ?> - Alterar Senha</title>
    <link rel="stylesheet" type="text/css" href="css/index.css">
    <link rel="stylesheet" type="text/css" href="font-awesome-4.7.0/css/font-awesome.min.css">
    <meta charset="utf-8">
    <style>
        .form-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
            max-width: 420px;
            margin: 32px auto;
            padding: 28px 24px;
        }
        .form-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1c1e21;
            margin-bottom: 20px;
        }
        .form-card label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #65676b;
            margin-bottom: 6px;
        }
        .form-card input[type="text"],
        .form-card input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dddfe2;
            border-radius: 6px;
            font-size: 15px;
            font-family: inherit;
            color: #1c1e21;
            margin-bottom: 16px;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-card input:focus {
            border-color: #1877f2;
            box-shadow: 0 0 0 2px rgba(24,119,242,0.2);
        }
        .form-card button {
            width: 100%;
            padding: 10px;
            background: #1877f2;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.2s;
        }
        .form-card button:hover {
            background: #166fe5;
        }
        .msg {
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 16px;
        }
        .msg.erro {
            background: #ffebe9;
            border: 1px solid #ff818266;
            color: #d1242f;
        }
        .msg.ok {
            background: #e6ffec;
            border: 1px solid #56d36466;
            color: #1a7f37;
        }
        .current-info {
            font-size: 13px;
            color: #8a8d91;
            margin-bottom: 16px;
            padding: 10px 12px;
            background: #f5f6f7;
            border-radius: 6px;
        }
        .current-info span {
            font-weight: 600;
            color: #65676b;
        }
    </style>
</head>
<body>
    <?php require 'header.php'; ?>

    <div class="form-card">
        <h3><i class="fa fa-lock" aria-hidden="true"></i> Alterar Login e Senha</h3>

        <div class="current-info">
            Login atual: <span><?php echo htmlspecialchars($creds['user']); ?></span>
        </div>

        <?php if ($msg): ?>
            <div class="msg <?php echo $tipo; ?>"><?php echo htmlspecialchars($msg); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Novo Login</label>
            <input type="text" name="novo_login" placeholder="Digite o novo login" value="<?php echo htmlspecialchars($creds['user']); ?>" required>

            <label>Nova Senha</label>
            <input type="password" name="nova_senha" placeholder="Digite a nova senha" required>

            <label>Confirmar Senha</label>
            <input type="password" name="confirmar" placeholder="Confirme a nova senha" required>

            <button type="submit">Salvar Alterações</button>
        </form>
    </div>
</body>
</html>
