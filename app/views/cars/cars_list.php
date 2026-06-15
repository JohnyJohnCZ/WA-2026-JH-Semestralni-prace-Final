<?php 
// Modulární architektura: Inkludování společné horní části webu (hlavička, menu, inicializace session)
require_once '../app/views/layout/header.php'; 
/** @var array $cars Datové pole se seznamem všech automobilů předané z CarController::index() */
?>

<main class="general-page-content">
    <div class="general-container wide">

        <div class="general-header-flex">
            <div>
                <h2 class="page-main-title">Naše auta</h2>
            </div>
            <?php if (isset($_SESSION['user_id']) && $_SESSION['is_admin']): ?>
                <a href="<?= BASE_URL ?>/index.php?url=car/create" class="car-admin-add-btn">
                    <span class="admin-badge">Admin</span>
                    Přidat auto do databáze
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($cars)): ?>
            <div class="table-empty-info">
                V databázi se zatím nenachází žádná auta.
            </div>
        <?php else: ?>
            
            <div class="alz-products-grid">
                <?php foreach ($cars as $car): ?>
                    <div class="alz-product-card">
                        
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['is_admin']): ?>
                            <div class="alz-admin-actions">
                                <a href="<?= BASE_URL ?>/index.php?url=car/edit/<?= $car['id'] ?>" class="alz-admin-btn edit" title="Upravit">✏️</a>
                                <a href="<?= BASE_URL ?>/index.php?url=car/delete/<?= $car['id'] ?>" onclick="return confirm('Opravdu chcete toto auto smazat?')" class="alz-admin-btn delete" title="Smazat">❌</a>
                            </div>
                        <?php endif; ?>

                        <div class="alz-img-wrapper">
                            <?php 
                            // Deserializace JSON řetězce z DB na indexované pole PHP
                            $images = json_decode($car['images']);
                            // Pokud pole obsahuje alespoň jeden prvek, použijeme jako náhled index [0], jinak výchozí maketu
                            $firstImage = (!empty($images) && isset($images[0])) ? $images[0] : 'default.png';
                            ?>
                            <img src="<?= BASE_URL ?>/uploads/<?= $firstImage ?>" 
                                 onerror="this.src='<?= BASE_URL ?>/uploads/default.png';" 
                                 alt="<?= htmlspecialchars($car['model']) ?>" 
                                 class="alz-product-img">
                        </div>

                        <div class="alz-product-content">
                            <span class="alz-category"><?= htmlspecialchars($car['category_name']) ?></span>
                            
                            <h3 class="alz-title">
                                <a href="<?= BASE_URL ?>/index.php?url=car/show/<?= $car['id'] ?>">
                                    <?= htmlspecialchars($car['model']) ?>
                                </a>
                            </h3>
                            
                            <div class="alz-params">
                                <span class="alz-param-label">SPZ:</span>
                                <span class="alz-param-value"><?= htmlspecialchars($car['spz']) ?></span>
                            </div>
                            
                        </div>

                        <div class="alz-price-row">
                            <div class="alz-price-box">
                                <span class="alz-price-label">Cena za den</span>
                                <span class="alz-price-main"><?= number_format($car['price'], 0, ',', ' ') ?> <span class="currency">Kč</span></span>
                            </div>
                            
                            <a href="<?= BASE_URL ?>/index.php?url=car/show/<?= $car['id'] ?>" class="alz-buy-btn">
                                Detail
                            </a>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
        
    </div>
</main>

<?php 
// Modulární architektura: Inkludování společné spodní části webu (patička, uzavření HTML dokumentu)
require_once '../app/views/layout/footer.php'; 
?>