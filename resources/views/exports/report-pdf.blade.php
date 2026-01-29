<!DOCTYPE html>
<html>

<head>
    <title>Reporte Gimnasio</title>
    <style>
        body {
            font-family: sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            bg-color: #f2f2f2;
        }

        h1,
        h2,
        h3 {
            color: #333;
        }

        .stats {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <h1>Reporte General - Gimnasio</h1>
    <p>Fecha: {{ now()->format('d/m/Y H:i') }}</p>

    <div class="stats">
        <h3>Resumen</h3>
        <p><strong>Usuarios Activos:</strong> {{ $stats['active_users'] }}</p>
        <p><strong>Ingresos Mes Actual:</strong> ${{ number_format($stats['monthly_income'], 0) }}</p>
    </div>

    <h3>Últimos Pagos</h3>
    <table>
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Monto</th>
                <th>Fecha</th>
                <th>Método</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payments->take(20) as $payment)
                <tr>
                    <td>{{ $payment->user->name ?? 'N/A' }}</td>
                    <td>${{ number_format($payment->amount, 0) }}</td>
                    <td>{{ $payment->created_at->format('d/m/Y') }}</td>
                    <td>{{ $payment->payment_method }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Usuarios Expirados Recientemente</h3>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Vencimiento</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users->where('status', 'overdue')->take(10) as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->expiration_date?->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
