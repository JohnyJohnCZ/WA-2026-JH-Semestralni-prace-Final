<?php 
// Modulární architektura: Inkludování společného záhlaví (headeru) aplikace
require_once '../app/views/layout/header.php'; 

/** @var array $selectedCar Asociativní pole s daty zvoleného vozu předané z RentalController::pickCar() */
/** @var DateTime $startDate Objekt s datem začátku rezervace */
/** @var DateTime $endDate Objekt s datem konce rezervace */
/** @var int $daysAmount Celkový počet dní trvání výpůjčky */
?>

<main class="general-page">
    <div class="general-container wide">
        <div class="general-header-flex">
            <div>
                <h2>Rezervace auta</h2>
                <p>Krok 3: Rekapitulace vaší rezervace.</p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?url=rental/searchAvailable" class="back-link">&larr; Zpět</a>
        </div>

        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=rental/confirmReservation" method="post">
                <input type="hidden" name="start_date" value="<?= $startDate->format('Y-m-d') ?>">
                <input type="hidden" name="end_date" value="<?= $endDate->format('Y-m-d') ?>">
                <input type="hidden" name="selected_car" value="<?= $selectedCar['id'] ?>">
                
                <div class="form-grid">

                    <div class="full-width rental-recap-list">
                        <div class="recap-item">
                            <span class="recap-label">Zvolený model:</span>
                            <span class="recap-value text-white font-semibold"><?= htmlspecialchars($selectedCar['model']) ?></span>
                        </div>
                        <div class="recap-item">
                            <span class="recap-label">Termín zápůjčky:</span>
                            <span class="recap-value col-mono"><?= $startDate->format('d.m.Y') ?> &ndash; <?= $endDate->format('d.m.Y') ?></span>
                        </div>
                        <div class="recap-item">
                            <span class="recap-label">Cena za 1 den:</span>
                            <span class="recap-value"><?= number_format($selectedCar['price'], 2, ',', ' ') ?> Kč</span>
                        </div>
                        <div class="recap-item">
                            <span class="recap-label">Celková doba:</span>
                            <span class="recap-value"><?= $daysAmount ?> dní</span>
                        </div>
                        <div class="recap-item total-price-row">
                            <span class="recap-label">Finální cena:</span>
                            <span class="recap-value"><?= number_format($selectedCar['price'] * $daysAmount, 2, ',', ' ') ?> Kč</span>
                        </div>
                    </div>
                    
                    <div class="full-width space-mt">
                        <button type="submit" class="btn-primary btn-blue">Potvrdit rezervaci</button>
                    </div>
                    
                    <div class="full-width">
                        <p class="rental-footer-text">
                            Koncové datum je vyjma - do tohoto dne musíte auto vrátit.
                        </p>
                        <p class="rental-footer-text">
                            Rezervací souhlasíte s obchodními podmínkami a zavazujete se k platbě.
                        </p>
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