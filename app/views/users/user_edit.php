<?php 
// Modulární architektura: Inkludování společného záhlaví (headeru) aplikace
require_once '../app/views/layout/header.php'; 

/** @var array $user Datová matice s kompletními informacemi o profilu uživatele */
/** @var bool $editingSelf Logický příznak určující, zda uživatel edituje svůj vlastní profil (true), nebo cizí (false) */
/** @var int $id Identifikátor uživatele předaný z kontroleru */
?>

<main class="general-page">
    <div class="general-container wide">
        <div class="general-header-flex">
            <div>
                <h2>
                    Profil uživatele <span class="car-text-id"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></span>
                </h2>
            </div>
            <a href="<?= BASE_URL ?>/index.php" class="back-link">&larr; Zpět</a>
        </div>
        
        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=user/update/<?= htmlspecialchars($user['id']) ?>" method="post">
                <input type="hidden" id="user_id" name="user_id" value="<?= htmlspecialchars($id) ?>">
                
                <div class="form-grid">

                    <div class="form-group">
                        <label for="username">Uživatelské jméno <span class="required">*</span></label>
                        <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail <span class="required">*</span></label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Heslo</label>
                        <button onclick="window.location.href='<?= BASE_URL ?>/index.php?url=user/changePassword/<?= htmlspecialchars($user['id']) ?>'" id="password" name="password" type="button" class="btn-primary btn-blue">Změnit heslo</button>
                    </div>

                    <?php if (isset($_SESSION['user_id']) && $_SESSION['is_admin']): ?>
                        <div class="form-group">
                            <label for="admin">Administrátorský přístup</label>
                            <input type="checkbox" id="admin" name="admin" value="1" <?= $user['admin'] ? 'checked' : '' ?> <?= $editingSelf ? 'disabled' : '' ?> >
                        </div>
                    <?php endif; ?>

                    <div class="full-width space-mt">
                        <h3 class="form-section-title blue">Osobní údaje</h3>
                    </div>

                    <div class="form-group">
                        <label for="first_name">Křestní jméno <span class="required">*</span></label>
                        <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="last_name">Příjmení <span class="required">*</span></label>
                        <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" required>
                    </div>

                    <div class="form-group"> 
                        <label for="phone">Telefonní číslo <span class="required">*</span></label> 
                        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="licence_number">Číslo řidičského průkazu <span class="required">*</span></label>
                        <input type="text" id="licence_number" name="licence_number" value="<?= htmlspecialchars($user['licence_number']) ?>" required>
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
// Modulární architektura: Inkludování společné patičky (footeru) aplikace
require_once '../app/views/layout/footer.php'; 
?>