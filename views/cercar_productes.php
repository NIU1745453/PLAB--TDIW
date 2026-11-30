<main class="contingut">
    <h2>Resultats de la cerca: <?= htmlspecialchars($terme) ?></h2>
    <?php if (!$productes): ?><p>No s'han trobat productes.</p><?php endif; ?>
    <?php foreach ($productes as $p): ?>
        <article class="producte">
            <img src="<?= htmlspecialchars($p['imatge']) ?>" alt="" width="100">
            <h3><?= htmlspecialchars($p['nom']) ?></h3>
            <p><?= htmlspecialchars($p['descripcio'] ?? '') ?></p>
            <p><?= number_format((float)$p['preu'], 2) ?> €</p>
        </article>
    <?php endforeach; ?>
</main>
