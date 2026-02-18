<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #000; padding-bottom: 10px; }
        .header h1 { text-transform: uppercase; margin: 0; font-size: 22px; }
        
        .receipt-info { margin-bottom: 30px; }
        .receipt-info table { width: 100%; }
        
        .section-title { background: #f1f1f1; padding: 5px 10px; font-weight: bold; text-transform: uppercase; font-size: 14px; margin-bottom: 10px; }
        
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details-table th, .details-table td { padding: 10px; border: 1px solid #eee; text-align: left; }
        .details-table th { width: 30%; background: #fafafa; font-size: 13px; }
        
        .amount-box { text-align: right; margin-top: 20px; padding: 15px; background: #ebf5ff; border: 1px solid #3b82f6; }
        .amount-box span { font-size: 18px; font-weight: bold; color: #1e40af; }

        .footer { margin-top: 50px; font-size: 10px; text-align: center; color: #777; }
        .signature { margin-top: 40px; float: right; width: 200px; text-align: center; border-top: 1px solid #000; padding-top: 5px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Procès-Verbal d'Infraction</h1>
        <p>République du Numérique - Service de la Circulation</p>
    </div>

    <div class="receipt-info">
        <table>
            <tr>
                <td><strong>N° Référence :</strong> #INF-{{ str_pad($infraction->id, 6, '0', STR_PAD_LEFT) }}</td>
                <td style="text-align: right;"><strong>Date :</strong> {{ $infraction->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        </table>
    </div>

    <div class="section-title">Informations du Véhicule</div>
    <table class="details-table">
        <tr>
            <th>Plaque d'immatriculation</th>
            <td><strong>{{ $infraction->license_plate }}</strong></td>
        </tr>
        <tr>
            <th>Véhicule</th>
            <td>{{ $vehicle->brand ?? 'Non spécifié' }} {{ $vehicle->model ?? '' }}</td>
        </tr>
    </table>

    <div class="section-title">Détails de l'Infraction</div>
    <table class="details-table">
        <tr>
            <th>Nature du délit</th>
            <td>{{ $infraction->type }}</td>
        </tr>
        <tr>
            <th>Description des faits</th>
            <td>{{ $infraction->description ?? 'Aucune description fournie.' }}</td>
        </tr>
        <tr>
            <th>Agent verbalisateur</th>
            <td>{{ $agent->name }} (ID: {{ $agent->id }})</td>
        </tr>
    </table>

    <div class="amount-box">
        MONTANT DE L'AMENDE : <span>{{ number_format($infraction->amount, 2, ',', ' ') }} €</span>
    </div>

    <div class="signature">
        Signature de l'Agent
    </div>

    <div class="footer">
        <p>Ce document fait office de preuve officielle. <br>
        Le paiement doit être effectué dans les délais légaux sous peine de majoration.</p>
    </div>

</body>
</html>