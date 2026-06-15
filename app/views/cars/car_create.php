<?php 
// Modulární architektura: Inkludování globálního záhlaví aplikace
require_once '../app/views/layout/header.php'; 
/** @var array $categories Deklarace typu pro IDE: Pole kategorií předané z CarController::create() */
?>

<main class="general-page">
    <div class="general-container wide">
        <div class="general-header-flex">
            <div>
                <h2>Přidat nové auto</h2>
                <p>Vyplňte údaje a uložte auto do databáze.</p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?url=car" class="back-link">&larr; Zpět</a>
        </div>

        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=car/store" method="post" enctype="multipart/form-data">

                <div class="form-grid">

                    <div class="full-width form-group">
                        <label for="model">Značka a model auta <span class="required">*</span></label>
                        <input type="text" id="model" name="model" required>
                    </div>

                    <div class="form-group">
                        <label for="year">Rok výroby <span class="required">*</span></label>
                        <input type="number" id="year" name="year" min="1900" max="2100" required>
                    </div>

                    <div class="form-group">
                        <label for="spz">SPZ <span class="required">*</span></label>
                        <input type="text" id="spz" name="spz" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Kategorie <span class="required">*</span></label>
                        <select id="category" name="category" required>
                            <option value="" hidden selected>-- Vyberte kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat['id']) ?>">
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Cena za den (Kč) <span class="required">*</span></label>
                        <input type="number" id="price" name="price" required>
                    </div>

                    <div class="full-width form-group">
                        <label for="description">Popis auta</label>
                        <textarea id="description" name="description" rows="5"></textarea>
                    </div>

                    <div class="full-width form-group">
                        <label class="file-input-label">Obrázky auta</label>
                        <label class="file-dropzone">
                            <span id="file-title" class="dropzone-title">Klikni pro výběr souborů</span>
                            <span id="file-info" class="dropzone-info">Žádné soubory nebyly vybrány</span>
                            <input type="file" id="images" name="images[]" multiple accept="image/*" class="hidden">
                        </label>
                    </div>

                    <div class="full-width space-mt">
                        <button type="submit" class="btn-primary">Uložit auto do DB</button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <script>
        const fileInput = document.getElementById('images');
        const fileTitle = document.getElementById('file-title');
        const fileInfo = document.getElementById('file-info');

        fileInput.addEventListener('change', function(event) {
            const files = event.target.files;

            if (files.length === 0) {
                fileTitle.textContent = 'Klikni pro výběr souborů';
                fileTitle.className = 'dropzone-title';
                fileInfo.textContent = 'Žádné soubory nebyly vybrány';
            } else if (files.length === 1) {
                fileTitle.textContent = 'Soubor připraven';
                fileTitle.className = 'dropzone-title car-highlight-text';
                fileInfo.textContent = files[0].name;
            } else {
                fileTitle.textContent = 'Soubory připraveny';
                fileTitle.className = 'dropzone-title car-highlight-text';
                fileInfo.textContent = 'Vybráno celkem: ' + files.length + ' souborů';
            }
        });
    </script>
</main>

<?php 
// Modulární architektura: Inkludování společné patičky webu
require_once '../app/views/layout/footer.php'; 
?>