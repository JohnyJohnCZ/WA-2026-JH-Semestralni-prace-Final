<?php 
// Modulární architektura: Načtení společné horní části webové prezentace (hlavička, navigace, styly)
require_once '../app/views/layout/header.php'; 
/** @var array $rental Datová matice s informacemi o zápůjčce předaná z CommentController::create() */
?>

<main class="general-page">
    <div class="general-container wide">
        <div class="general-header-flex">
            <div>
                <h2>Přidat komentář</h2>
                <p>Přidáváte veřejný komentář k autu <?= htmlspecialchars($rental['car_model']) ?> pro vaši výpůjčku od <?= htmlspecialchars($rental['rented_from']) ?> do <?= htmlspecialchars($rental['rented_until']) ?></p>
            </div>
            <a href="<?= BASE_URL ?>/index.php" class="back-link">&larr; Zpět</a>
        </div>

        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=comment/store" method="post">
                <input type="hidden" name="rental_id" value="<?= htmlspecialchars($rental['id']) ?>">

                <div class="form-grid">

                    <div class="full-width form-group">
                        <label for="contents">Komentář</label>
                        <textarea id="contents" name="contents" rows="5" required></textarea>
                    </div>

                    <div class="full-width space-mt">
                        <button type="submit" class="btn-primary">Zveřejnit komentář</button>
                    </div>

                    <div class="full-width">
                        <p class="rental-footer-text">
                            Váš komentář bude zveřejněn u příslušného auta, spolu s vaším jménem a datem výpůjčky.
                        </p>
                        <p class="rental-footer-text">
                            Prosíme, věcně ohodnoťte auto a buďte slušní.
                        </p>
                    </div>

                </div>
            </form>
        </div>
    </div>
</main>

<?php 
// Modulární architektura: Načtení společné patičky webové aplikace a uzavření HTML struktury
require_once '../app/views/layout/footer.php'; 
?>