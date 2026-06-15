<?php 
// Modulární architektura: Načtení společné horní části webové prezentace
require_once '../app/views/layout/header.php';

/** @var array $car Datové pole s podrobnými specifikacemi vozidla předané z kontroleru */
/** @var array $rentals Datové pole obsahující historii všech rezervací (dostupné pouze pro adminy) */
/** @var array $comments Datové pole se seznamem uživatelských recenzí spojených s tímto vozem */
?>

<main class="general-page">
    <div class="general-container wide">
        <div class="general-header-flex">
            <div>
                <h2>
                    Zobrazit auto <span class="car-text-id">#<?= htmlspecialchars($car['id']) ?></span>
                </h2>
                <p>Zobrazuje se detail vozu: <strong><?= htmlspecialchars($car['model']) ?></strong></p>
            </div>
            <a href="<?= BASE_URL ?>/index.php" class="back-link">&larr; Zpět</a>
        </div>

        <div class="general-card car-detail-card">
            <table class="general-table table-detail car-detail-table">
                <tr>
                    <th>ID v databázi</th>
                    <td><?= htmlspecialchars($car['id']) ?></td>
                </tr>
                <tr>
                    <th>Model auta</th>
                    <td><?= htmlspecialchars($car['model']) ?></td>
                </tr>
                <tr>
                    <th>Rok výroby</th>
                    <td><?= htmlspecialchars($car['year']) ?></td>
                </tr>
                <tr>
                    <th>SPZ</th>
                    <td><?= htmlspecialchars($car['spz']) ?></td>
                </tr>
                <tr>
                    <th>Kategorie</th>
                    <td><?= htmlspecialchars($car['category_name']) ?></td>
                </tr>
                <tr>
                    <th>Cena za den</th>
                    <td><?= htmlspecialchars($car['price']) ?> Kč</td>
                </tr>
                <tr>
                    <th>Popis auta</th>
                    <td>
                        <div class="car-description-text">
                            <?= nl2br(htmlspecialchars($car['description'])) ?>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th>Obrázky</th>
                    <td>
                        <?php
                        // Deserializace textového řetězce z DB zpět na indexované pole názvů souborů
                        $images = json_decode($car['images'], true);
                        
                        // Bezpečnostní kontrola: Ověření, že proměnná není prázdná a je validním polem před iterací
                        if (!empty($images) && is_array($images)):
                        ?>
                            <div class="car-image-gallery">
                                <?php foreach ($images as $image): ?>
                                    <div class="car-image-box">
                                        <img src="<?= BASE_URL ?>/uploads/<?= htmlspecialchars($image) ?>" alt="Náhled auta">
                                        <span><?= htmlspecialchars($image) ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="table-empty-info">K tomuto autu nejsou nahrané žádné obrázky.</div>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>

            <?php if (!empty($comments)): ?>
                <section class="car-comments-section">
                    <h3 class="section-title">Uživatelské komentáře k autu</h3>

                    <?php foreach ($comments as $comment): ?>
                        <article class="comment-card">
                            <div class="comment-card-header">
                                <div>
                                    <p class="comment-author">
                                        <?= htmlspecialchars($comment['user_first_name'] . ' ' . $comment['user_last_name']) ?>
                                    </p>
                                    <div class="comment-meta">
                                        Napsáno dne <?= htmlspecialchars($comment['date']) ?>
                                    </div>
                                </div>

                                <div class="comment-rental-info">
                                    Zapůjčeno od <?= htmlspecialchars($comment['rented_from']) ?><br>
                                    do <?= htmlspecialchars($comment['rented_until']) ?>
                                </div>
                            </div>

                            <p class="comment-content">
                                <?= nl2br(htmlspecialchars($comment['contents'])) ?>
                            </p>

                            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $comment['user']): ?>
                                <div class="table-actions-wrapper comment-actions">
                                    <a href="<?= BASE_URL ?>/index.php?url=comment/edit/<?= $comment['id'] ?>" class="action-link edit">Upravit</a>
                                    <a href="<?= BASE_URL ?>/index.php?url=comment/delete/<?= $comment['id'] ?>" onclick="return confirm('Opravdu chcete tento komentář smazat?')" class="action-link delete">Smazat</a>
                                </div>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_id']) && $_SESSION['is_admin']): ?>
                <details class="admin-details-box">
                    <summary class="admin-details-summary">
                        <span>Seznam rezervací</span>
                        <span class="admin-badge">Admin</span>
                    </summary>

                    <div class="admin-details-content">
                        <?php if (empty($rentals)): ?>
                            <div class="table-empty-info">
                                V databázi se nenachází žádné rezervace pro toto auto.
                            </div>
                        <?php else: ?>
                            <div class="table-wrapper">
                                <table class="general-table table-list rentals-table">
                                    <thead>
                                        <tr>
                                            <th class="col-id">ID</th>
                                            <th>Zákazník</th>
                                            <th class="text-center">Od</th>
                                            <th class="text-center">Do</th>
                                            <th class="text-right">Akce</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($rentals as $rental): ?>
                                            <tr>
                                                <td class="col-id italic"><?= htmlspecialchars($rental['id']) ?></td>
                                                <td class="text-highlight-user">
                                                    <?= htmlspecialchars($rental['user_first_name']) ?>
                                                    <?= htmlspecialchars($rental['user_last_name']) ?>
                                                </td>
                                                <td class="col-mono text-center"><?= htmlspecialchars($rental['rented_from']) ?></td>
                                                <td class="col-mono text-center"><?= htmlspecialchars($rental['rented_until']) ?></td>
                                                <td class="text-right">
                                                    <div class="table-actions-wrapper">
                                                        <a href="<?= BASE_URL ?>/index.php?url=rental/edit/<?= $rental['id'] ?>" class="action-link edit">Upravit</a>
                                                        <a href="<?= BASE_URL ?>/index.php?url=rental/delete/<?= $rental['id'] ?>" onclick="return confirm('Opravdu chcete tuto rezervaci nebo výpůjčku nenávratně smazat?')" class="action-link delete">Smazat</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </details>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php 
// Modulární architektura: Inkludování společné patičky webové aplikace
require_once '../app/views/layout/footer.php'; 
?>