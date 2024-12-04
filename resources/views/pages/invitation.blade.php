<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Convite para o Projeto</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <h2 style="color: #2C3E50;">Convite para o Projeto: {{ $projectName }}</h2>

    <p>Olá!</p>
    <p>Você foi convidado para participar do projeto <strong>{{ $projectName }}</strong>.</p>

    <p>Para aceitar o convite e acessar o projeto, clique no link abaixo:</p>

    <a href="{{ $inviteLink }}" style="color: #fff; background-color: #3498db; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Aceitar Convite</a>

    <p>Se você não reconhece esse convite, ignore este e-mail.</p>

    <footer style="margin-top: 20px; font-size: 0.9em; color: #95a5a6;">
        <p>Atenciosamente,</p>
        <p>A equipe do <strong>ProjeX</strong></p>
    </footer>
</body>
</html>
