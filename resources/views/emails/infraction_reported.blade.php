<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; color: #333;">
    <div style="background: #1e293b; color: white; padding: 20px; text-align: center;">
        <h2>SécurePlate - Avis d'Infraction</h2>
    </div>
    <div style="padding: 20px;">
        <p>Bonjour,</p>
        <p>Une infraction a été constatée pour le véhicule <strong>{{ $infraction->license_plate }}</strong>.</p>
        <p><strong>Détails :</strong> {{ $infraction->type }} le {{ $infraction->created_at->format('d/m/Y') }}.</p>
        <p>Veuillez trouver le rapport officiel en pièce jointe (PDF).</p>
    </div>
</body>
</html>