<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Page non trouvée') ?> — <?= (int) ($code ?? 404) ?></title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body class="site-body">
    <div class="app-container">
        <div class="page-card" style="text-align: center;">
            <p class="page-title" style="font-size: 3.5rem; margin-bottom: 0.5rem;"><?= (int) ($code ?? 404) ?></p>
            <h1 class="page-title"><?= htmlspecialchars($title ?? 'Page non trouvée') ?></h1>
            <p class="page-lead">
                <?= htmlspecialchars($message ?? 'La page demandée n\'existe pas.') ?>
            </p>
            <p><a href="/">Retour à l'accueil</a></p>
        </div>
    </div>
</body>
</html>
