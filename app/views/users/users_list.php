<?php 
// Modulární architektura: Načtení společného záhlaví (headeru) aplikace
require_once '../app/views/layout/header.php'; 
/** @var array $users Datové pole se seznamem všech registrovaných uživatelů předané z UserControlleru */
?>

<main class="general-page-content">
    <div class="general-container wide">

        <div class="general-header-flex">
            <div>
                <h2>Seznam uživatelů</h2>
            </div>
        </div>

        <?php if (empty($users)): ?>
            <div class="table-empty-info">
                V databázi se zatím nenachází žádní uživatelé.
            </div>
        <?php else: ?>
            <div class="general-card table-wrapper">
                <table class="general-table table-list">
                    <thead>
                        <tr>
                            <th class="col-id">ID</th>
                            <th>Jméno</th>
                            <th>Příjmení</th>
                            <th class="text-center">Uživatelské jméno</th>
                            <th class="text-center">E-mail</th>
                            <th class="text-center">Telefon</th>
                            <th class="text-center">Admin</th>
                            <th class="text-right">Akce</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="col-id italic">#<?= htmlspecialchars($user['id']) ?></td>
                                <td class="car-model-cell"><?= htmlspecialchars($user['first_name']) ?></td>
                                <td class="car-model-cell"><?= htmlspecialchars($user['last_name']) ?></td>
                                <td class="text-center"><?= htmlspecialchars($user['username']) ?></td>
                                <td class="text-center"><?= htmlspecialchars($user['email']) ?></td>
                                <td class="col-mono text-center"><?= htmlspecialchars($user['phone']) ?></td>
                                <td class="col-mono text-center"><?= htmlspecialchars($user['admin']) ?></td>
                                <td class="text-right">
                                    <div class="table-actions-wrapper">
                                        <a href="<?= BASE_URL ?>/index.php?url=user/edit/<?= $user['id'] ?>" class="action-link edit">Upravit</a>
                                        
                                        <a href="<?= BASE_URL ?>/index.php?url=user/delete/<?= $user['id'] ?>" onclick="return confirm('Opravdu chcete tohoto uživatele smazat?')" class="action-link delete">Smazat</a>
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
// Modulární architektura: Inkludování společné spodní části webu (patička, uzavření HTML elementů)
require_once '../app/views/layout/footer.php'; 
?>