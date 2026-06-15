<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikace Autopůjčovna</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/styles/style.css">
    <link rel="shortcut icon" href="<?= BASE_URL ?>/logo.png" type="image/x-icon">
</head>
<body class="general-body-layout">

    <header class="general-header-main">
        <div class="header-container">
            <img src="<?= BASE_URL ?>/logo.png" alt="PujcKaru" height="60">
            
            <nav class="general-nav">
                <ul>
                    <li>
                        <a href="<?= BASE_URL ?>/index.php" class="nav-link">Seznam aut</a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="<?= BASE_URL ?>/index.php?url=rental" class="nav-link">Moje výpůjčky</a>
                        <?php endif; ?>
                    </li>

                    <li>
                        <a href="<?= BASE_URL ?>/index.php?url=rental/create" class="btn-nav-action blue">
                            + Rezervovat auto
                        </a>
                    </li>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['is_admin']) : ?>
                            <li>
                                <div class="admin-dropdown">
                                    <button class="dropdown-btn">Administrace ▾</button>
                                    <div class="dropdown-content">
                                        <a href="<?= BASE_URL ?>/index.php?url=user/list">Správa uživatelů</a>
                                        <a href="<?= BASE_URL ?>/index.php?url=rental/adminList">Správa rezervací</a>
                                        <a href="<?= BASE_URL ?>/index.php?url=category">Správa kategorií</a>
                                    </div>
                                </div>
                            </li>
                        <?php endif; ?>
                        
                        <li class="user-info-tag">
                            <a href="<?= BASE_URL ?>/index.php?url=user">
                                <span class="user-name-highlight"><?= htmlspecialchars($_SESSION['user_name']) ?></span>
                            </a>
                        </soli>
                        <li>
                            <a href="<?= BASE_URL ?>/index.php?url=auth/logout" class="nav-link-logout">
                                Odhlásit
                            </a>
                        </li>

                    <?php else: ?>
                        <li>
                            <a href="<?= BASE_URL ?>/index.php?url=auth/login" class="nav-link">Přihlásit</a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL ?>/index.php?url=auth/register" class="btn-nav-action slate">
                                Registrace
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <div class="general-notifications-wrapper">
        <?php if (isset($_SESSION['messages']) && !empty($_SESSION['messages'])): ?>
            <div class="notifications-stack">
                <?php foreach ($_SESSION['messages'] as $type => $messages): ?>
                    <?php foreach ($messages as $message): ?>
                        <div class="notification-alert <?= htmlspecialchars($type) ?>">
                            <p class="notification-text"><?= htmlspecialchars($message) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
                <?php unset($_SESSION['messages']); ?>
            </div>
        <?php endif; ?>
    </div>