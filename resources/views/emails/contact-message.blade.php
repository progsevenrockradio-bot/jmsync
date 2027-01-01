<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo mensaje de contacto</title>
</head>
<body style="font-family: Arial, sans-serif; color: #111827; line-height: 1.6; max-width: 640px; margin: 0 auto; padding: 24px;">
    <h2 style="margin-top: 0; color: #0d0e12;">Nuevo mensaje desde el formulario de contacto de JMSync</h2>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
        <tr>
            <td style="padding: 8px 0; font-weight: bold; width: 120px;">Nombre:</td>
            <td style="padding: 8px 0;">{{ $contactMessage->name }}</td>
        </tr>
        <tr>
            <td style="padding: 8px 0; font-weight: bold;">Email:</td>
            <td style="padding: 8px 0;">{{ $contactMessage->email }}</td>
        </tr>
        @if($contactMessage->phone)
        <tr>
            <td style="padding: 8px 0; font-weight: bold;">Teléfono:</td>
            <td style="padding: 8px 0;">{{ $contactMessage->phone }}</td>
        </tr>
        @endif
        @if($contactMessage->subject)
        <tr>
            <td style="padding: 8px 0; font-weight: bold;">Asunto:</td>
            <td style="padding: 8px 0;">{{ $contactMessage->subject }}</td>
        </tr>
        @endif
    </table>

    <div style="background: #f3f4f6; padding: 16px; border-radius: 6px; white-space: pre-wrap;">{{ $contactMessage->message }}</div>

    <p style="font-size: 12px; color: #6b7280; margin-top: 24px;">
        IP de origen: {{ $contactMessage->ip_address ?? 'N/D' }} · ID registro: #{{ $contactMessage->id }}
    </p>
</body>
</html>

