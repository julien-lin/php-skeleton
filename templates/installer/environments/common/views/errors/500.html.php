<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Erreur serveur') ?> — <?= (int) ($code ?? 500) ?></title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center px-4 py-8">
    <div class="max-w-2xl w-full bg-white rounded-lg shadow-lg p-8">
        <div class="text-center">
            <p class="text-6xl font-bold text-red-600 mb-4"><?= (int) ($code ?? 500) ?></p>
            <h1 class="text-2xl font-semibold text-gray-800 mb-2">
                <?= htmlspecialchars($title ?? 'Erreur serveur') ?>
            </h1>
            <p class="text-gray-600 mb-6">
                <?= htmlspecialchars($message ?? 'Une erreur est survenue.') ?>
            </p>
        </div>

        <?php if (!empty($file)): ?>
            <div class="mb-4 rounded-lg bg-gray-50 border border-gray-200 p-4 text-sm text-gray-600">
                <p class="font-medium text-gray-800 mb-1">Fichier</p>
                <p class="break-all">
                    <?= htmlspecialchars((string) $file) ?>
                    <?php if (isset($line)): ?>
                        <span class="text-red-600 font-semibold">(ligne <?= (int) $line ?>)</span>
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>

        <?php if (!empty($trace)): ?>
            <div class="mb-6">
                <p class="font-medium text-gray-800 mb-2 text-sm">Stack trace</p>
                <pre class="max-h-80 overflow-auto rounded-lg bg-gray-50 border border-gray-200 p-4 text-xs text-gray-700"><?= htmlspecialchars((string) $trace) ?></pre>
            </div>
        <?php endif; ?>

        <div class="text-center">
            <a href="/" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg transition-colors">
                Retour à l'accueil
            </a>
        </div>
    </div>
</body>
</html>
