<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: DejaVu Sans; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        h2 { text-align: center; }
    </style>
</head>
<body>

<h2>Community Crime Report</h2>

<table>
    <tr>
        <th>Case</th>
        <th>Total</th>
    </tr>

    @foreach($data as $case => $total)
        <tr>
            <td>{{ $case }}</td>
            <td>{{ $total }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>
