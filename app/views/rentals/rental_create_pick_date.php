<?php 
// Modulární architektura: Inkludování společného záhlaví aplikace
require_once '../app/views/layout/header.php'; 
/** @var array $categories Seznam kategorií vozidel předaný z RentalController::create() pro naplnění selectu */
?>

<main class="general-page">
    <div class="general-container wide">
        <div class="general-header-flex">
            <div>
                <h2>Rezervace auta</h2>
                <p>Krok 1: Vyberte časové rozmezí pro vaši rezervaci.</p>
            </div>
            <a href="<?= BASE_URL ?>/index.php" class="back-link">&larr; Zpět</a>
        </div>

        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=rental/searchAvailable" method="post">

                <div class="form-grid">

                    <div class="form-group">
                        <label for="start_date">Od</label>
                        <input type="date" id="start_date" name="start_date" required>
                    </div>

                    <div class="form-group">
                        <label for="end_date">Do</label>
                        <input type="date" id="end_date" name="end_date" required>
                    </div>

                    <div class="full-width form-group">
                        <label for="category">Kategorie</label>
                        <select id="category" name="category" required>
                            <option value="" hidden selected>-- Vyberte kategorii --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat['id']) ?>">
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="full-width space-mt">
                        <button type="submit" class="btn-primary btn-blue">Zobrazit dostupná auta</button>
                        <p class="rental-info-text">
                            Koncové datum je vyjma - do tohoto dne musíte auto vrátit.
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>

<script>
    let today = new Date();
    let tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);
    
    document.getElementById('start_date').valueAsDate = today;
    document.getElementById('end_date').valueAsDate = tomorrow;
</script>

<?php 
// Modulární architektura: Inkludování společné patičky aplikace
require_once '../app/views/layout/footer.php'; 
?>