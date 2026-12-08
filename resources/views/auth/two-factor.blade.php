
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verificación OTP</title>
</head>
<body>
    <h2>Autenticación de dos factores</h2>

    @if(!$user->google2fa_enabled)
    <p>Escanea este código QR con Google Authenticator.</p>

    <img
        src="{{ $qr }}"
        alt="Código QR OTP"
        width="220"
        height="220"
    >
    @else
        <p>Introduce el código de Google Authenticator.</p>
    @endif

    @if($errors->any())
        <p>{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('two-factor.verify') }}">
        @csrf

        <input
            type="text"
            name="code"
            placeholder="Código de 6 dígitos"
            inputmode="numeric"
            pattern="[0-9]{6}"
            maxlength="6"
            required
            autofocus
        >

        <button type="submit">Verificar</button>
    </form>
</body>
</html>
