<main class="contingut">
    <h2>La meva cistella</h2>
    <?php if (!$productes): ?>
        <p>La cistella és buida.</p>
    <?php else: ?>
        <?php foreach ($productes as $p): ?>
            <article>
                <img src="<?= htmlspecialchars($p['imatge']) ?>" alt="" width="90">
                <h3><?= htmlspecialchars($p['nom']) ?></h3>
                <p><?= number_format((float)$p['preu'], 2) ?> € x <?= $p['quantitat'] ?> = <?= number_format($p['subtotal'], 2) ?> €</p>
                <form action="modificar_cistella.php" method="POST">
                    <input type="hidden" name="id_producte" value="<?= (int)$p['id_producte'] ?>">
                    <label>Quantitat <input type="number" name="quantitat" min="1" max="99" value="<?= $p['quantitat'] ?>" required></label>
                    <button type="submit">Actualitzar</button>
                </form>
                <form action="eliminar_cistella.php" method="POST">
                    <input type="hidden" name="id_producte" value="<?= (int)$p['id_producte'] ?>">
                    <button type="submit">Eliminar</button>
                </form>
            </article>
        <?php endforeach; ?>
        <h3>Total: <?= number_format($total, 2) ?> €</h3>
        <form action="buidar_cistella.php" method="POST"><button type="submit">Buidar cistella</button></form>
        <form action="confirmar_comanda.php" method="POST"><button type="submit">Finalitzar compra</button></form>
    <?php endif; ?>
</main>
