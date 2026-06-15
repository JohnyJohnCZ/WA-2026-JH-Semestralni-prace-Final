<?php 
// Modulární architektura: Načtení společné horní části webové prezentace (hlavička, navigace, styly)
require_once '../app/views/layout/header.php'; 
/** @var array $comment Datová matice s informacemi o upravovaném komentáři předaná z CommentController::edit() */
?>

<main class="general-page">
    <div class="general-container wide">
        <div class="general-header-flex">
            <div>
                <h2>
                    Upravit komentář
                </h2>
                <p>Upravujete komentář k autu <?= htmlspecialchars($comment['car_model']) ?> pro vaši výpůjčku od <?= htmlspecialchars($comment['rented_from']) ?> do <?= htmlspecialchars($comment['rented_until']) ?></p>
            </div>
            <a href="<?= BASE_URL ?>/index.php" class="back-link">&larr; Zpět</a>
        </div>
        
        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=comment/update/<?= htmlspecialchars($comment['id']) ?>" method="post">
                
                <div class="form-grid">
                    <div class="full-width form-group">
                        <label for="contents">Komentář</label>
                        <textarea id="contents" name="contents" rows="5" required><?= htmlspecialchars($comment['contents']) ?></textarea>
                    </div>
                    
                    <div class="full-width space-mt">
                        <button type="submit" class="btn-primary">Uložit změny</button>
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