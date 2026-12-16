<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Page non trouvée') ?> — <?= (int) ($code ?? 404) ?></title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center px-4">
    <div class="max-w-lg w-full bg-white rounded-lg shadow-lg p-8 text-center">
        <p class="text-6xl font-bold text-blue-600 mb-4"><?= (int) ($code ?? 404) ?></p>
        <h1 class="text-2xl font-semibold text-gray-800 mb-2">
            <?= htmlspecialchars($title ?? 'Page non trouvée') ?>
        </h1>
        <p class="text-gray-600 mb-8">
            <?= htmlspecialchars($message ?? 'La page demandée n\'existe pas.') ?>
        </p>
        <a href="/" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg transition-colors">
            Retour à l'accueil
        </a>
    </div>
</body>
</html>
