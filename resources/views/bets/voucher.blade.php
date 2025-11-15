<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Voucher #{{ $bet->id }}</title>
    <style>
        body{font-family:Arial,Helvetica,sans-serif;color:#111827;padding:1.5rem}
        .header{display:flex;align-items:center;justify-content:space-between}
        .brand{color:#b91c1c;font-weight:700;font-size:1.25rem}
        .card{border:1px solid #e6e9ef;padding:1rem;border-radius:8px;margin-top:1rem}
        .field{margin:0.5rem 0}
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">LA SUERTE</div>
        <div>Voucher #{{ $bet->id }}</div>
    </div>

    @if(!empty($notice))
        <p style="color:#a00">{{ $notice }}</p>
    @endif

    <div class="card">
        <div class="field"><strong>Nombre:</strong> {{ $bet->name }}</div>
        <div class="field"><strong>Sorteo:</strong> {{ $bet->sorteo }}</div>
        <div class="field"><strong>Número apostado:</strong> {{ $bet->number }}</div>
        <div class="field"><strong>Monto:</strong> {{ number_format($bet->amount,2) }}</div>
        <div class="field"><strong>Creado:</strong> {{ $bet->created_at }}</div>
    </div>

</body>
</html>
