<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bordereau de Sortie</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 15px;
        }
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        .logo-section {
            display: flex;
            align-items: center;
        }
        .logo {
            width: 80px;
            height: auto;
            margin-right: 15px;
        }
        .ministry-info {
            line-height: 1.4;
        }
        .ministry-name {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 3px;
        }
        .document-info {
            text-align: right;
            border: 1px solid #000;
            padding: 8px 12px;
            background-color: #f8f8f8;
        }
        .document-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .filter-info {
            margin: 10px 0;
            padding: 8px;
            background-color: #f0f0f0;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 25px;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
            padding: 8px 5px;
        }
        td {
            padding: 6px 5px;
            border: 1px solid #ddd;
        }
        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .signature-block {
            width: 250px;
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #000;
            padding-top: 5px;
            margin-top: 60px;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>

    <div class="header-container">
        <div class="logo-section">
            <img src="{{ public_path('images/logo-ministere.png') }}" class="logo" alt="Logo Ministère">
            <div class="ministry-info">
                <div class="ministry-name">MINISTÈRE DE L'INTÉRIEUR</div>
                <div>Wilaya de Dakhla Oued Eddahab</div>
                <div>Province Oued Eddahab</div>
                <div>Secrétariat Général</div>
                <div>DRHMG</div>
            </div>
        </div>
        
        <div class="document-info">
            <div class="document-title">BORDEREAU DE SORTIE</div>
            <div>N° Référence: SORT-{{ strtoupper(Str::random(6)) }}</div>
            <div>Date: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</div>
        </div>
    </div>

    @if(isset($division))
    <div class="filter-info">
        <strong>Division:</strong> {{ $division->nom }}
        @if(isset($date)) | <strong>Date:</strong> {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }} @endif
    </div>
    @elseif(isset($date))
    <div class="filter-info">
        <strong>Date:</strong> {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th style="width: 5%">N°</th>
                <th style="width: 15%">Date</th>
                <th style="width: 25%">Article</th>
                <th style="width: 15%">Catégorie</th>
                <th style="width: 10%">Quantité</th>
                <th style="width: 15%">Division</th>
                <th style="width: 15%">Motif</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sorties as $index => $sortie)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($sortie->date_sortie)->format('d/m/Y') }}</td>
                    <td>{{ $sortie->article->nom }}</td>
                    <td>{{ $sortie->article->categorie->nom }}</td>
                    <td class="text-center">{{ $sortie->quantite }} {{ $sortie->article->unite->nom }}</td>
                    <td>{{ $sortie->division->nom }}</td>
                    <td>{{ $sortie->motif }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div style="width: 60%">
            <div style="margin-bottom: 10px;"><strong>Observations:</strong></div>
            <div style="border: 1px solid #ddd; min-height: 60px; padding: 5px;"></div>
        </div>
        
        <div class="signature-block">
            <div>Le Responsable des Stocks</div>
            <div class="signature-line">Signature et cachet</div>
        </div>
    </div>

</body>
</html>