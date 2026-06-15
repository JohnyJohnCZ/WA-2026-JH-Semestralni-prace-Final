<?php 
// Modulární architektura: Načtení společného záhlaví (headeru) aplikace
require_once '../app/views/layout/header.php'; 
/** @var array $categories Datové pole se seznamem kategorií předané z CategoryController::index() */
?>

<main class="general-page-content">
    <div class="general-container wide">

        <div class="general-header-flex">
            <div>
                <h2>Seznam kategorií</h2>
            </div>
            <a href="<?= BASE_URL ?>/index.php?url=category/create" class="car-admin-add-btn">
                Přidat kategorii do databáze
            </a>
        </div>

        <?php if (empty($categories)): ?>
            <div class="table-empty-info">
                V databázi se nenachází žádné kategorie. 
            </div>
        <?php else: ?>
            <div class="general-card table-wrapper">
                <table class="general-table table-list">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Název</th>
                            <th class="text-right">Akce</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td class="col-id italic">#<?= htmlspecialchars($category['id']) ?></td>
                                <td class="car-model-cell"><?= htmlspecialchars($category['name']) ?></td>
                                <td class="text-right">
                                    <div class="table-actions-wrapper">
                                        <a href="<?= BASE_URL ?>/index.php?url=category/edit/<?= $category['id'] ?>" class="action-link edit">Upravit</a>
                                        
                                        <a href="<?= BASE_URL ?>/index.php?url=category/delete/<?= $category['id'] ?>" onclick="return confirm('Opravdu chcete tuto kategorii smazat?')" class="action-link delete">Smazat</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        
    </div>
</main>

<?php 
// Modulární architektura: Načtení společné patičky (footeru) aplikace
require_once '../app/views/layout/footer.php'; 
?>