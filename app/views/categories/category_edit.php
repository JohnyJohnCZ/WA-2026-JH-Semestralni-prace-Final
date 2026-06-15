<?php 
// Modulární architektura: Načtení společné horní části webové prezentace (hlavička, menu, styly)
require_once '../app/views/layout/header.php'; 
/** @var array $category Datová matice s údaji o konkrétní kategorii předaná z CategoryController::edit() */
?>

<main class="general-page">
    <div class="general-container wide">
        <div class="general-header-flex">
            <div>
                <h2>
                    Upravit kategorii <span class="car-text-id">#<?= htmlspecialchars($category['id']) ?></span>
                </h2>
                <p>Upravujete data pro kategorii: <strong><?= htmlspecialchars($category['name']) ?></strong></p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?url=category" class="back-link">&larr; Zpět</a>
        </div>
        
        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=category/update/<?= htmlspecialchars($category['id']) ?>" method="post">
                
                <div class="form-grid">
                    
                    <div class="form-group">
                        <label for="id_display">ID v databázi</label>
                        <input type="text" id="id_display" value="<?= htmlspecialchars($category['id']) ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label for="name">Název <span class="required">*</span></label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($category['name']) ?>" required>
                    </div>
                    
                    <div class="full-width space-mt">
                        <button type="submit" class="btn-primary">Uložit změny do DB</button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</main>

<?php 
// Modulární architektura: Načtení společné patičky webové aplikace a uzavření HTML tagů
require_once '../app/views/layout/footer.php'; 
?>