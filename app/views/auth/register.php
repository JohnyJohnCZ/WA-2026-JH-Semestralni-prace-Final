<?php 
// Modulární architektura: Načtení záhlaví stránky, inicializace HTML struktury a případných stylů
require_once '../app/views/layout/header.php'; 
?>

<main class="general-page">
    <div class="general-container wide">
        <div class="general-header">
            <h2>Nová registrace</h2>
            <p>Vytvořte si účet pro rezervaci a půjčení auta.</p>
        </div>
        
        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=auth/storeUser" method="post">
                
                <div class="form-grid">
                    <div class="full-width">
                        <h3 class="form-section-title emerald">Přihlašovací údaje</h3>
                    </div>

                    <div class="form-group">
                        <label for="username">Uživatelské jméno <span class="required">*</span></label>
                        <input type="text" id="username" name="username" required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Heslo <span class="required">*</span></label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label for="password_confirm">Potvrzení hesla <span class="required">*</span></label>
                        <input type="password" id="password_confirm" name="password_confirm" required>
                    </div>

                    <div class="full-width">
                        <p class="form-info-text">
                            Heslo musí obsahovat velká i malá písmena a čísla a být nejméně 8 znaků dlouhé.
                        </p>
                    </div>

                    <div class="full-width space-mt">
                        <h3 class="form-section-title blue">Osobní údaje</h3>
                    </div>

                    <div class="form-group">
                        <label for="first_name">Křestní jméno <span class="required">*</span></label>
                        <input type="text" id="first_name" name="first_name" required>
                    </div>

                    <div class="form-group">
                        <label for="last_name">Příjmení <span class="required">*</span></label>
                        <input type="text" id="last_name" name="last_name" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Telefonní číslo <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>

                    <div class="form-group">
                        <label for="licence_number">Číslo řidičského průkazu <span class="required">*</span></label>
                        <input type="text" id="licence_number" name="licence_number" required>
                    </div>

                    <div class="full-width space-mt">
                        <button type="submit" class="btn-primary btn-blue">Vytvořit účet</button>
                        <p class="general-footer">
                            Už máte účet? <a href="<?= BASE_URL ?>/index.php?url=auth/login" class="link-blue">Přihlaste se zde</a>.
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

<?php 
// Modulární architektura: Načtení patičky stránky a uzavření struktury dokumentu
require_once '../app/views/layout/footer.php'; 
?>