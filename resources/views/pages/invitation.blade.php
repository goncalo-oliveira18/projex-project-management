<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Convite para o Projeto</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <h2 style="color: #2C3E50;">Invitation to: {{ $projectName }}</h2>

    <p>You have been invited to participate in <strong>{{ $projectName }}</strong>.</p>

    <p>To acess this invitation and access the project, click on the following link:</p>

    <a href="{{ route('invitation.accept', ['invitation' => $invitation->id]) }}" 
    style="color: #fff; background-color: #3498db; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
    Accept Invitation
    </a>

    <p>If you do not recognize this invitation, ignore this email.</p>

    <footer style="margin-top: 20px; font-size: 0.9em; color: #95a5a6;">
        <p>Regards,</p>
        <p>ProjeX</p>
    </footer>
</body>
</html>
