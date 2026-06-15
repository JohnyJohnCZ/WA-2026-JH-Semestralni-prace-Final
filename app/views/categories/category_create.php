<?php 
// Modulární architektura: Načtení společného záhlaví (headeru) aplikace
require_once '../app/views/layout/header.php'; 
?>

<main class="general-page">
    <div class="general-container wide">
        <div class="general-header-flex">
            <div>
                <h2>Přidat novou kategorii</h2>
                <p>Vyplňte údaje a uložte kategorii do databáze.</p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?url=category" class="back-link">&larr; Zpět</a>
        </div>
        
        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=category/store" method="post">
                
                <div class="form-grid">

                    <div class="form-group">
                        <label for="name">Název <span class="required">*</span></label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="full-width space-mt">
                        <button type="submit" class="btn-primary">Uložit kategorii do DB</button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</main>

<?php 
// Modulární architektura: Načtení společné patičky (footeru) aplikace
require_once '../app/views/layout/footer.php'; 
?>