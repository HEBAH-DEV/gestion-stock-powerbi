<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bordereau d'Entrée</title>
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
            margin-bottom: 25px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0 30px;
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
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        .signature-block {
            width: 200px;
            text-align: center;
            margin-top: 50px;
        }
        .signature-line {
            border-top: 1px solid #000;
            padding-top: 5px;
            margin-top: 25px;
        }
        .page-break {
            page-break-after: always;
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
            <div class="document-title">BORDEREAU D'ENTRÉE</div>
            <div>N° Référence: ENTR-{{ strtoupper(Str::random(6)) }}</div>
            <div>Date: {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</div>
            <div>Dakhla, le {{ \Carbon\Carbon::now()->format('d/m/Y') }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">N°</th>
                <th style="width: 25%">Article</th>
                <th style="width: 20%">Catégorie</th>
                <th style="width: 20%">Fournisseur</th>
                <th style="width: 10%">Quantité</th>
                <th style="width: 10%">Unité</th>
                <th style="width: 10%">Prix Unitaire</th>
                <th style="width: 10%">Total</th>
            </tr>
        </thead>
        <tbody>
            @php $totalGeneral = 0; @endphp
            @foreach($entrees as $index => $entree)
                @php 
                    $totalLigne = $entree->quantite * ($entree->prix_unitaire ?? 0);
                    $totalGeneral += $totalLigne;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $entree->article->nom }}</td>
                    <td>{{ $entree->article->categorie->nom ?? 'N/A' }}</td>
                    <td>{{ $entree->fournisseur->nom }}</td>
                    <td class="text-center">{{ number_format($entree->quantite, 2) }}</td>
                    <td class="text-center">{{ $entree->article->unite->nom ?? 'N/A' }}</td>
                    <td class="text-right">{{ number_format($entree->prix_unitaire ?? 0, 2) }} DH</td>
                    <td class="text-right">{{ number_format($totalLigne, 2) }} DH</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="6"></td>
                <td class="text-right" style="font-weight: bold">Total:</td>
                <td class="text-right" style="font-weight: bold">{{ number_format($totalGeneral, 2) }} DH</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <div style="width: 60%">
            <div style="margin-bottom: 10px;"><strong>Observations:</strong></div>
            <div style="border: 1px solid #ddd; min-height: 60px; padding: 5px;"></div>
        </div>
        
        <div class="signature-block">
            <div style="margin-bottom: 5px;">Le Responsable des Stocks</div>
            <div class="signature-line">Signature et cachet</div>
        </div>
    </div>

</body>
</html>
