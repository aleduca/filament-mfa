<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Código de autenticação</title>
</head>
<body style="margin:0;padding:40px;background:#f4f4f5;font-family:Arial,Helvetica,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0">
<tr>
<td align="center">

<table width="600" cellpadding="0" cellspacing="0"
       style="background:#ffffff;border-radius:12px;padding:40px;">

    <tr>
        <td align="center">

          {{-- http://seusite.com.br/images/logo.png --}}
            <img src="{{ asset('images/logo.png') }}"
                 width="80"
                 alt="Logo">

            <h1 style="margin-top:25px;">
                Autenticação em Dois Fatores
            </h1>

            <p style="color:#666;">
                Olá {{ $user->name }},
            </p>

            <p style="color:#666;">
                Utilize o código abaixo para concluir seu login.
            </p>

            <div
                style="
                    margin:35px auto;
                    padding:20px;
                    width:240px;
                    background:#fff7ed;
                    border:2px dashed #f59e0b;
                    border-radius:12px;
                    font-size:42px;
                    letter-spacing:10px;
                    font-weight:bold;
                    color:#d97706;
                    text-align:center;
                ">

                {{ $code }}

            </div>

            <p style="color:#666;">
                Este código expira em
                <strong>{{ $expiresIn }} minutos</strong>.
            </p>

            <hr style="margin:35px 0;">

            <p style="font-size:13px;color:#999;">
                Se você não solicitou este código, basta ignorar este e-mail.
            </p>

        </td>
    </tr>

</table>

</td>
</tr>
</table>

</body>
</html>