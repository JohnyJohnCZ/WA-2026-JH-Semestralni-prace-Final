<?php 
// Modulární architektura: Inkludování společného záhlaví (headeru) aplikace
require_once '../app/views/layout/header.php'; 

/** @var array $rental Datová matice s informacemi o upravované rezervaci z RentalController::edit() */
/** @var array $cars Kompletní seznam automobilů předaný z databáze pro výběrové pole */
/** @var array $users Kompletní seznam registrovaných uživatelů pro výběrové pole */
?>

<main class="general-page">
    <div class="general-container wide">
        <div class="general-header-flex">
            <div>
                <h2>
                    Upravit rezervaci <span class="car-text-id">#<?= htmlspecialchars($rental['id']) ?></span>
                </h2>
                <p>Upravujete data pro rezervaci s interním ID <strong><?= htmlspecialchars($rental['id']) ?></strong></p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?url=rental/adminList" class="back-link">&larr; Zpět</a>
        </div>
        
        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=rental/update/<?= htmlspecialchars($rental['id']) ?>" method="post">
                
                <div class="form-grid">
                    
                    <div class="form-group">
                        <label for="id_display">ID v databázi</label>
                        <input type="text" id="id_display" value="<?= htmlspecialchars($rental['id']) ?>" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label for="user">Uživatel <span class="required">*</span></label>
                        <select id="user" name="user" required>
                            <option value="" hidden selected>-- Vyberte uživatele --</option>
                            <?php foreach ($users as $user): ?>
                                <?php $isSelected = ($rental['user'] == $user['id']) ? 'selected' : ''; ?>
                                <option value="<?= htmlspecialchars($user['id']) ?>" <?= $isSelected ?>>
                                    <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="full-width form-group">
                        <label for="car">Auto <span class="required">*</span></label>
                        <select id="car" name="car" required>
                            <option value="" hidden selected>-- Vyberte auto --</option>
                            <?php foreach ($cars as $car): ?>
                                <?php $isSelected = ($rental['car'] == $car['id']) ? 'selected' : ''; ?>
                                <option value="<?= htmlspecialchars($car['id']) ?>" <?= $isSelected ?>>
                                    <?= htmlspecialchars($car['model']) ?> (<?= htmlspecialchars($car['spz']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="start_date">Od</label>
                        <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($rental['rented_from']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="end_date">Do</label>
                        <input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($rental['rented_until']) ?>" required>
                    </div>
                    
                    <div class="full-width space-mt">
                        <button type="submit" class="btn-primary">
                            Uložit změny do DB
                        </button>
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