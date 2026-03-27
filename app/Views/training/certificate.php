<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Certificat – <?= esc($module['title']) ?></title>
    <style>
        body { font-family: serif; max-width: 700px; margin: 2rem auto; padding: 2rem; border: 2px solid #009739; }
        h1 { color: #009739; text-align: center; }
        .meta { text-align: center; margin-top: 2rem; }
        .signature { margin-top: 3rem; text-align: right; }
    </style>
</head>
<body>
    <h1>Certificat de formation</h1>
    <p class="meta">La DRES Littoral atteste que</p>
    <p class="meta"><strong><?= esc($name) ?></strong></p>
    <p class="meta">a suivi avec succès le module <strong><?= esc($module['title']) ?></strong> et a obtenu le score de <strong><?= (int) $score ?> %</strong> au quiz.</p>
    <p class="meta">Date : <?= esc(is_string($date) && strlen($date) > 10 ? date('d/m/Y', strtotime($date)) : $date) ?></p>
    <p class="signature">DRES Littoral – MINESEC</p>
    <p class="meta small text-muted">Vous pouvez imprimer cette page ou l'enregistrer en PDF (Ctrl+P > Enregistrer en PDF).</p>
</body>
</html>
