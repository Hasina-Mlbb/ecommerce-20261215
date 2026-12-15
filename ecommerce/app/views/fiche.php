<?php ob_start(); ?>

<section class="container">
    <div class="row">

        <!-- Photo du produit -->
        <div class="col-md-6">
            <img
                src="../../public/assets/images/<?= htmlspecialchars($produit['photo']) ?>"
                alt="<?= htmlspecialchars($produit['nom']) ?>"
                style="width:100%"
            >
        </div>

        <!-- Informations du produit -->
        <div class="col-md-6">

            <h2>
                <?= htmlspecialchars($produit['nom']) ?>
            </h2>

            <p>
                Prix :
                <?= number_format($produit['prix'], 2, ',', ' ') ?> Ar
            </p>

            <p>
                Note :
                <?= htmlspecialchars($produit['note']) ?>/5
            </p>

            <p>
                <?= htmlspecialchars($produit['description']) ?>
            </p>

        </div>

    </div>
</section>

<?php
$content = ob_get_clean();
$title = 'Fiche produit';
include __DIR__ . '/layout.php';
?>