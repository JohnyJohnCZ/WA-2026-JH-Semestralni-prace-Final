<?php 
// Modulární architektura: Inkludování společného záhlaví (headeru) aplikace
require_once '../app/views/layout/header.php';

/** @var array $rentals Globální dataset všech výpůjček pro kontrolu prázdnosti */
/** @var array $pastRentals Chronologicky vyfiltrované pole minulých zápůjček */
/** @var array $currentRentals Chronologicky vyfiltrované pole aktuálně probíhajících zápůjček */
/** @var array $futureRentals Chronologicky vyfiltrované pole budoucích rezervací */
/** @var bool $adminView Klíčový logický přepínač: TRUE pro administraci, FALSE pro klientský profil */
?>

<main class="general-page-content">
    <div class="general-container wide">
        
        <?php if (empty($rentals)): ?>
            <div class="general-header-flex">
                <div>
                    <h2>Výpůjčky a rezervace</h2>
                </div>
            </div>

            <div class="table-empty-info">
                V databázi se zatím nenachází žádné výpůjčky.
            </div>
        <?php else: ?>
            
            <?php if (!empty($currentRentals)): ?>
                <div class="general-header-flex">
                    <h2>Aktuální výpůjčky</h2>
                </div>
                <div class="general-card table-wrapper">
                    <table class="general-table table-list">
                        <thead>
                            <tr>
                                <?php if ($adminView): ?>
                                    <th class="col-id">ID</th>
                                    <th>Zákazník</th>
                                <?php endif; ?>
                                <th>Auto</th>
                                <th class="text-center">Od</th>
                                <th class="text-center">Do</th>
                                <th class="text-right">Akce</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($currentRentals as $rental): ?>
                                <tr>
                                    <?php if ($adminView): ?>
                                        <td class="col-id italic">#<?= htmlspecialchars($rental['id']) ?></td>
                                        <td class="text-highlight-user"><?= htmlspecialchars($rental['user_first_name']) ?> <?= htmlspecialchars($rental['user_last_name']) ?></td>
                                    <?php endif; ?>
                                    
                                    <td class="car-model-cell"><?= htmlspecialchars($rental['car_model']) ?> (<?= htmlspecialchars($rental['car_spz']) ?>)</td>
                                    <td class="col-mono text-center"><?= htmlspecialchars($rental['rented_from']) ?></td>
                                    <td class="col-mono text-center"><?= htmlspecialchars($rental['rented_until']) ?></td>
                                    <td class="text-right">
                                        <div class="table-actions-wrapper">
                                            <?php if (!$adminView): ?>
                                                <a href="<?= BASE_URL ?>/index.php?url=comment/create/<?= $rental['id'] ?>" class="action-link comment">Přidat komentář</a>
                                            <?php endif; ?>
                                            
                                            <a href="<?= BASE_URL ?>/index.php?url=car/show/<?= $rental['car'] ?>" class="action-link view">Detail auta</a>

                                            <?php if ($adminView): ?>
                                                <a href="<?= BASE_URL ?>/index.php?url=rental/edit/<?= $rental['id'] ?>" class="action-link edit">Upravit</a>
                                                <a href="<?= BASE_URL ?>/index.php?url=rental/delete/<?= $rental['id'] ?>" onclick="return confirm('Opravdu chcete tuto rezervaci nebo výpůjčku nenávratně smazat?')" class="action-link delete">Smazat</a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <?php if (!empty($futureRentals)): ?>
                <div class="general-header-flex">
                    <h2>Budoucí rezervace</h2> 
                </div>
                <div class="general-card table-wrapper">
                    <table class="general-table table-list">
                        <thead>
                            <tr>
                                <?php if ($adminView): ?>
                                    <th class="col-id">ID</th>
                                    <th>Zákazník</th>
                                <?php endif; ?>
                                <th>Auto</th>
                                <th class="text-center">Od</th>
                                <th class="text-center">Do</th>
                                <th class="text-right">Akce</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($futureRentals as $rental): ?>
                                <tr>
                                    <?php if ($adminView): ?>
                                        <td class="col-id italic">#<?= htmlspecialchars($rental['id']) ?></td>
                                        <td class="text-highlight-user"><?= htmlspecialchars($rental['user_first_name']) ?> <?= htmlspecialchars($rental['user_last_name']) ?></td>
                                    <?php endif; ?>
                                    
                                    <td class="car-model-cell"><?= htmlspecialchars($rental['car_model']) ?> (<?= htmlspecialchars($rental['car_spz']) ?>)</td>
                                    <td class="col-mono text-center"><?= htmlspecialchars($rental['rented_from']) ?></td>
                                    <td class="col-mono text-center"><?= htmlspecialchars($rental['rented_until']) ?></td>
                                    <td class="text-right">
                                        <div class="table-actions-wrapper">
                                            <a href="<?= BASE_URL ?>/index.php?url=car/show/<?= $rental['car'] ?>" class="action-link view">Detail auta</a>

                                            <?php if ($adminView): ?>
                                                <a href="<?= BASE_URL ?>/index.php?url=rental/edit/<?= $rental['id'] ?>" class="action-link edit">Upravit</a>
                                                <a href="<?= BASE_URL ?>/index.php?url=rental/delete/<?= $rental['id'] ?>" onclick="return confirm('Opravdu chcete tuto rezervaci nebo výpůjčku nenávratně smazat?')" class="action-link delete">Smazat</a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <?php if (!empty($pastRentals)): ?>
                <div class="general-header-flex">
                    <h2>Minulé výpůjčky</h2>
                </div>
                <div class="general-card table-wrapper">
                    <table class="general-table table-list">
                        <thead>
                            <tr>
                                <?php if ($adminView): ?>
                                    <th class="col-id">ID</th>
                                    <th>Zákazník</th>
                                <?php endif; ?>
                                <th>Auto</th>
                                <th class="text-center">Od</th>
                                <th class="text-center">Do</th>
                                <th class="text-right">Akce</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pastRentals as $rental): ?>
                                <tr>
                                    <?php if ($adminView): ?>
                                        <td class="col-id italic">#<?= htmlspecialchars($rental['id']) ?></td>
                                        <td class="text-highlight-user"><?= htmlspecialchars($rental['user_first_name']) ?> <?= htmlspecialchars($rental['user_last_name']) ?></td>
                                    <?php endif; ?>
                                    
                                    <td class="car-model-cell"><?= htmlspecialchars($rental['car_model']) ?> (<?= htmlspecialchars($rental['car_spz']) ?>)</td>
                                    <td class="col-mono text-center"><?= htmlspecialchars($rental['rented_from']) ?></td>
                                    <td class="col-mono text-center"><?= htmlspecialchars($rental['rented_until']) ?></td>
                                    <td class="text-right">
                                        <div class="table-actions-wrapper">
                                            <?php if (!$adminView): ?>
                                                <a href="<?= BASE_URL ?>/index.php?url=comment/create/<?= $rental['id'] ?>" class="action-link comment">Přidat komentář</a>
                                            <?php endif; ?>                                            
                                            <a href="<?= BASE_URL ?>/index.php?url=car/show/<?= $rental['car'] ?>" class="action-link view">Detail auta</a>

                                            <?php if ($adminView): ?>
                                                <a href="<?= BASE_URL ?>/index.php?url=rental/edit/<?= $rental['id'] ?>" class="action-link edit">Upravit</a>
                                                <a href="<?= BASE_URL ?>/index.php?url=rental/delete/<?= $rental['id'] ?>" onclick="return confirm('Opravdu chcete tuto rezervaci nebo výpůjčku nenávratně smazat?')" class="action-link delete">Smazat</a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</main>

<?php 
// Modulární architektura: Inkludování společné patičky (footeru) aplikace
require_once '../app/views/layout/footer.php'; 
?>