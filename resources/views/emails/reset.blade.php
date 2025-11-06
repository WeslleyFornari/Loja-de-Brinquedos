<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>

        .login-background {
            position: relative;
            width: 100%;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: linear-gradient(180deg, #000, #0000 30%), linear-gradient(180deg, #01010181, #010101 100%, #000 5%), url(/build/assets/login-background-V-8gFGDm.png);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card-login {
            padding: 25px;
            position: relative;
            z-index: 2;
            width: 90%;
            margin-left: 15%;
            max-width: 450px;
            background-color: #181818;
            border-radius: 8px;
            box-shadow: 0 5px 21px 10px #93939340;
            color: #fff;
        }

        .card-login h5 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
            color: #fff;
        }

        .card-login p {
            font-size: 16px;
            margin-bottom: 15px;
            text-align: justify;
            color: #fff;
        }

        .red-btn {
            display: block;
            width: 100%;
            max-width: 500px;
            height: 55px;
            border: none;
            outline: none;
            background-color: red;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            text-align: center;
            line-height: 55px;
            margin: 20px 0;
            transition: 0.3s ease-in-out;
        }

        .red-btn:hover,
        .red-btn:active,
        .red-btn:focus {
            box-shadow: 0 0 10px red;
        }

        @media (max-width: 576px) {
            .card-login {
                padding: 20px;
            }

            .red-btn {
                font-size: 16px;
                height: 50px;
            }
        }
    </style>
</head>
<body class="login-background">
    <div class="card-login">
        <h5>Redefinição de Senha</h5>
        <p>Você está recebendo este e-mail porque solicitou a redefinição de senha para sua conta.</p>
        <p>Clique no link abaixo para redefinir sua senha:</p>
        <a href="{{ $actionUrl }}" class="red-btn">
            Redefinir Senha
        </a>
        <p>Se você não solicitou a redefinição de senha, nenhuma ação adicional é necessária.</p>
        <p>Atenciosamente,</p>
        <p>Facilitoy</p>
    </div>
</body>
</html>
