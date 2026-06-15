<?php 
// Modulární architektura: Načtení společné horní části webové prezentace
require_once '../app/views/layout/header.php'; 
/** @var array $car Datová matice s aktuálními údaji o konkrétním vozidle předaná z kontroleru */
/** @var array $categories Kompletní seznam dostupných kategorií pro editační prvek select */
?>

<main class="general-page">
    <div class="general-container wide">
        <div class="general-header-flex">
            <div>
                <h2>
                    Upravit auto <span class="car-text-id">#<?= htmlspecialchars($car['id']) ?></span>
                </h2>
                <p>Upravujete data pro auto: <strong><?= htmlspecialchars($car['model']) ?></strong></p>
            </div>
            <a href="<?= BASE_URL ?>/index.php" class="back-link">&larr; Zpět</a>
        </div>
        
        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=car/update/<?= htmlspecialchars($car['id']) ?>" method="post" enctype="multipart/form-data">
                
                <div class="form-grid">
                    
                    <div class="form-group">
                        <label for="id_display">ID v databázi</label>
                        <input type="text" id="id_display" value="<?= htmlspecialchars($car['id']) ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label for="model">Značka a model auta <span class="required">*</span></label>
                        <input type="text" id="model" name="model" value="<?= htmlspecialchars($car['model']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="year">Rok výroby <span class="required">*</span></label>
                        <input type="text" id="year" name="year" value="<?= htmlspecialchars($car['year']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="spz">SPZ <span class="required">*</span></label>
                        <input type="text" id="spz" name="spz" value="<?= htmlspecialchars($car['spz']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Kategorie <span class="required">*</span></label>
                        <select id="category" name="category" required>
                            <option value="" hidden selected>-- Vyberte kategorii --</option>
                            <?php foreach ($categories as $cat): ?>
                                <?php $isSelected = ($car['category'] == $cat['id']) ? 'selected' : ''; ?>
                                <option value="<?= htmlspecialchars($cat['id']) ?>" <?= $isSelected ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Cena za den (Kč) <span class="required">*</span></label>
                        <input type="number" id="price" name="price" value="<?= htmlspecialchars($car['price']) ?>" required>
                    </div>

                    <div class="full-width form-group">
                        <label for="description">Popis auta</label>
                        <textarea id="description" name="description" rows="5"><?= htmlspecialchars($car['description']) ?></textarea>
                    </div>    
                    
                    <div class="full-width form-group">
                        <label class="form-group label">Obrázky auta</label>
                        
                        <?php 
                        $images = json_decode($car['images']);
                        if (!empty($images)): 
                        ?>
                            <div class="car-image-gallery">
                                <?php foreach ($images as $image): ?>
                                    <div class="car-image-box">
                                        <img src="<?= BASE_URL ?>/uploads/<?= $image ?>" alt="Náhled auta">
                                        <span><?= htmlspecialchars($image) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <p class="car-warning-text">Upozornění: Pokud nyní nahrajete nové soubory, tyto staré budou přepsány.</p>
                        <?php endif; ?>

                        <div class="w-full">
                            <label for="images" class="file-dropzone">
                                <div class="text-center">
                                    <span id="file-title" class="dropzone-title">Klikni pro výběr souborů</span>
                                    <span id="file-info" class="dropzone-info">Žádné soubory nebyly vybrány</span>
                                </div>
                                <input type="file" id="images" name="images[]" multiple accept="image/*" class="hidden">
                            </label>
                        </div>
                    </div>
                    
                    <div class="full-width space-mt">
                        <button type="submit" class="btn-primary">Uložit změny do DB</button>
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
// Modulární architektura: Načtení společné patičky webu a uzavření HTML struktury
require_once '../app/views/layout/footer.php'; 
?>