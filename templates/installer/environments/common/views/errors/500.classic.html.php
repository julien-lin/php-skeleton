<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Erreur serveur') ?> — <?= (int) ($code ?? 500) ?></title>
    <link rel="stylesheet" href="/assets/app.css">
</head>
<body class="site-body">
    <div class="app-container">
        <div class="page-card">
            <p class="page-title" style="font-size: 3.5rem; margin-bottom: 0.5rem; text-align: center;"><?= (int) ($code ?? 500) ?></p>
            <h1 class="page-title" style="text-align: center;"><?= htmlspecialchars($title ?? 'Erreur serveur') ?></h1>
            <p class="page-lead" style="text-align: center;">
                <?= htmlspecialchars($message ?? 'Une erreur est survenue.') ?>
            </p>

            <?php if (!empty($file)): ?>
                <div class="notice">
                    <strong>Fichier :</strong>
                    <?= htmlspecialchars((string) $file) ?>
                    <?php if (isset($line)): ?>
                        (ligne <?= (int) $line ?>)
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($trace)): ?>
                <pre style="overflow: auto; max-height: 20rem; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 1rem; font-size: 0.75rem;"><?= htmlspecialchars((string) $trace) ?></pre>
            <?php endif; ?>

            <p style="text-align: center; margin-top: 1.5rem;"><a href="/">Retour à l'accueil</a></p>
        </div>
    </div>
</body>
</html>
