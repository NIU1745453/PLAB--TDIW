<main class="login-container">
    <section class="login-form">
        <h2>Editar perfil</h2>
        <?php if (isset($_GET['actualitzat'])): ?><p>Perfil actualitzat correctament.</p><?php endif; ?>
        <?php foreach ($errors as $error): ?><p class="errors"><?= htmlspecialchars($error) ?></p><?php endforeach; ?>
        <?php if (!empty($usuari['imatge_perfil'])): ?>
            <img src="../uploadedFiles/<?= rawurlencode($usuari['imatge_perfil']) ?>" alt="Imatge de perfil" width="120">
        <?php endif; ?>
        <form action="editar_perfil.php" method="POST" enctype="multipart/form-data">
            <label for="nom">Nom</label>
            <input id="nom" name="nom" value="<?= htmlspecialchars($usuari['nom'] ?? '') ?>" required>
            <label for="cognoms">Cognoms</label>
            <input id="cognoms" name="cognoms" value="<?= htmlspecialchars($usuari['cognoms'] ?? '') ?>">
            <label for="email">Correu</label>
            <input id="email" type="email" name="email" value="<?= htmlspecialchars($usuari['email'] ?? '') ?>" required>
            <label for="codi_postal">Codi postal</label>
            <input id="codi_postal" name="codi_postal" value="<?= htmlspecialchars($usuari['codi_postal'] ?? '') ?>">
            <label for="direccio">Adreça</label>
            <input id="direccio" name="direccio" value="<?= htmlspecialchars($usuari['direccio'] ?? '') ?>">
            <label for="aniversari">Data de naixement</label>
            <input id="aniversari" type="date" name="aniversari" value="<?= htmlspecialchars($usuari['aniversari'] ?? '') ?>">
            <label for="profile_image">Imatge de perfil (JPG, PNG o WEBP; màxim 2 MB)</label>
            <input id="profile_image" type="file" name="profile_image" accept="image/jpeg,image/png,image/webp">
            <button type="submit">Guardar canvis</button>
        </form>
    </section>
</main>
