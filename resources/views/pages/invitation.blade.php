<!DOCTYPE html>
<html>
<head>
    <title>ProjeX Invitation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        @media only screen and (max-width: 600px) {
            .inner-body {
                width: 100% !important;
            }
            .footer {
                width: 100% !important;
            }
        }

        @media only screen and (max-width: 500px) {
            .button {
                width: 100% !important;
            }
        }

        body {
            background-color: #edf2f7;
            color: #718096;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #edf2f7;
            margin: 0;
            padding: 0;
        }

        .content {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .header {
            padding: 25px 0;
            text-align: center;
        }

        .header a {
            color: #3d4852;
            font-size: 19px;
            font-weight: bold;
            text-decoration: none;
        }

        .inner-body {
            background-color: #ffffff;
            border: 1px solid #e8e5ef;
            border-radius: 2px;
            margin: 0 auto;
            padding: 32px;
            width: 570px;
            box-shadow: 0 2px 0 rgba(0, 0, 150, 0.025), 2px 4px 0 rgba(0, 0, 150, 0.015);
        }

        .content-cell {
            padding: 32px;
        }

        h1 {
            color: #3d4852;
            font-size: 18px;
            font-weight: bold;
            margin-top: 0;
        }

        p {
            font-size: 16px;
            line-height: 1.5em;
            margin-top: 0;
        }

        .button {
            display: inline-block;
            background-color: #2d3748;
            color: #ffffff;
            border-radius: 4px;
            text-decoration: none;
            padding: 8px 18px;
            font-size: 16px;
            text-align: center;
        }

        .footer {
            text-align: center;
            padding: 32px;
            font-size: 12px;
            color: #b0adc5;
        }

        .subcopy {
            border-top: 1px solid #e8e5ef;
            margin-top: 25px;
            padding-top: 25px;
            font-size: 14px;
            line-height: 1.5em;
            color: #718096;
        }

        .subcopy a {
            color: #3869d4;
            word-wrap: break-word;
        }
    </style>
</head>
<body>
    <table class="wrapper" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center">
                <table class="content" cellpadding="0" cellspacing="0" role="presentation">
                    <tr>
                        <td class="header">
                            <a href="http://localhost:8000">ProjeX</a>
                        </td>
                    </tr>
                    <tr>
                        <td class="inner-body" align="center">
                            <table cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td class="content-cell">
                                        <h1>You're Invited!</h1>
                                        <p>You have been invited to join ProjeX. Click the button below to accept your invitation and get started:</p>
                                        <table class="action" align="center" width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                            <tr>
                                                <td align="center">
                                                    <a href="{{ route('invitation.accept', ['invitation' => $invitation->id]) }}" class="button" target="_blank" rel="noopener">Accept Invitation</a>
                                                </td>
                                            </tr>
                                        </table>
                                        <div class="subcopy">
                                            <p>If you're having trouble clicking the "Accept Invitation" button, copy and paste the URL below into your web browser:</p>
                                            <a href="{{ route('invitation.accept', ['invitation' => $invitation->id]) }}">
                                                {{ route('invitation.accept', ['invitation' => $invitation->id]) }}
                                            </a>
                                        </div>
                                        <p>If you do not recognize this invitation, you can safely ignore this email.</p>
                                        <p>Regards,<br>ProjeX</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td class="footer">
                            <p>&copy; 2024 ProjeX. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
