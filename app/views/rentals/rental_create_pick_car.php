<?php 
// Modulární architektura: Inkludování společného záhlaví (headeru) aplikace
require_once '../app/views/layout/header.php';

/** @var array $cars Seznam dostupných vozů předaný z RentalController::searchAvailable() */
/** @var DateTime $startDate Objekt s datem začátku požadované rezervace */
/** @var DateTime $endDate Objekt s datem konce požadované rezervace */
/** @var int $daysAmount Celkový počet dní trvání výpůjčky pro výpočet ceny */
?>

<main class="general-page-content">
    <div class="general-container wide">
        
        <div class="general-header-flex">
            <div>
                <h2>Rezervace auta</h2>
                <p>Krok 2: Vyberte volné auto pro termín <?= $startDate->format('d.m.Y') ?> - <?= $endDate->format('d.m.Y') ?>.</p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?url=rental/create" class="back-link">&larr; Zpět</a>
        </div>

        <div class="general-card table-wrapper">
            <form action="<?= BASE_URL ?>/index.php?url=rental/pickCar" method="post">
                <input type="hidden" name="start_date" value="<?= $startDate->format('Y-m-d') ?>">
                <input type="hidden" name="end_date" value="<?= $endDate->format('Y-m-d') ?>">
                
                <table class="general-table table-list">
                    <thead>
                        <tr>
                            <th>Auto</th>
                            <th class="text-center">Kategorie</th>
                            <th class="text-center">SPZ</th>
                            <th class="text-right">Vaše cena</th>
                            <th class="text-right">Akce</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cars as $car): ?>
                            <tr>
                                <td class="car-model-cell"><?= htmlspecialchars($car['model']) ?></td>
                                <td class="text-center"><?= htmlspecialchars($car['category_name']) ?></td>
                                <td class="col-mono text-center"><?= htmlspecialchars($car['spz']) ?></td>
                                <td class="text-right col-price"><?= number_format($car['price'] * $daysAmount, 2, ',', ' ') ?> Kč</td>
                                <td class="text-right">
                                    <div class="table-actions-wrapper items-center">
                                        <a href="<?= BASE_URL ?>/index.php?url=car/show/<?= $car['id'] ?>" target="_blank" class="action-link view">Detail</a>
                                        
                                        <button type="submit" name="selected_car" value="<?= $car['id'] ?>" class="car-select-btn">
                                            Zvolit auto
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </form>
        </div>

    </div>
</main>

<?php 
// Modulární architektura: Načtení společné patičky (footeru) aplikace
require_once '../app/views/layout/footer.php'; 
?>