<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan LogBook</title>
    <style>
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Laporan LogBook Magang</h1>
    <p>Tanggal Laporan: {{ date('d-m-Y') }}</p>

    <table>
        <tr>
            <th>Tanggal</th>
            <th>Capaian</th>
            <th>Aktivitas</th>
            <th>Output</th>
            <th>Catatan Pembimbing</th>
        </tr>
        @foreach ($logs as $log)
        <tr>
            <td>{{ $log->entry_date }}</td>
            <td>{{ $log->learning_outcomes }}</td>
            <td>{{ $log->activities_done }}</td>
            <td>{{ $log->output_result }}</td>
            <td>{{ $log->supervisor_notes }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>