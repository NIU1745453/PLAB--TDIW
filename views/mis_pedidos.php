<main class="contingut">
    <h2>Les meves comandes</h2>
    <?php if (!$comandes): ?><p>Encara no has fet cap comanda.</p><?php endif; ?>
    <?php foreach ($comandes as $id => $linies): ?>
        <section>
            <h3>Comanda #<?= (int)$id ?> — <?= htmlspecialchars($linies[0]['data_creacio']) ?></h3>
            <?php $total = 0; foreach ($linies as $p): $total += (float)$p['subtotal']; ?>
                <article>
                    <img src="<?= htmlspecialchars($p['imatge']) ?>" alt="" width="70">
                    <strong><?= htmlspecialchars($p['nom']) ?></strong>
                    <span><?= (int)$p['quantitat'] ?> x <?= number_format((float)$p['preu'], 2) ?> €</span>
                    <span><?= number_format((float)$p['subtotal'], 2) ?> €</span>
                </article>
            <?php endforeach; ?>
            <p><strong>Total: <?= number_format($total, 2) ?> €</strong></p>
        </section>
    <?php endforeach; ?>
</main>
