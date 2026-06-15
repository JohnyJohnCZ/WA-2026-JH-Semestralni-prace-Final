<?php 
// Modulární architektura: Inkludování společného záhlaví (headeru) aplikace
require_once '../app/views/layout/header.php'; 

/** @var array $user Osobní data uživatele, jehož heslo je modifikováno */
/** @var int $id Primární klíč (ID) uživatele předaný z kontroleru */
?>

<main class="general-page">
    <div class="general-container">
        <div class="general-header">
            <h2>
                Změnit heslo uživatele <span class="car-text-id"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></span>
            </h2>
        </div>
        
        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=user/updatePassword" method="post">
                <input type="hidden" id="user_id" name="user_id" value="<?= htmlspecialchars($id) ?>" required>

                <?php if (!$_SESSION['is_admin']): ?>
                    <div class="form-group">
                        <label for="old_password">Staré heslo</label>
                        <input type="password" id="old_password" name="old_password" required>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="new_password">Nové heslo</label>
                    <input type="password" id="new_password" name="new_password" required>
                </div>

                <div class="form-group">
                    <label for="new_password_confirm">Potvrzení nového hesla</label>
                    <input type="password" id="new_password_confirm" name="new_password_confirm" required>
                </div>

                <div class="form-group space-mt">
                    <button type="submit" class="btn-primary">Změnit heslo</button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php 
// Modulární architektura: Inkludování společné patičky (footeru) aplikace
require_once '../app/views/layout/footer.php'; 
?>