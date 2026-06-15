<?php 
// Modulární skládání stránek: Vložení společné horní části webu (navigace, načtení stylů, start session)
require_once '../app/views/layout/header.php'; 
?>

<main class="general-page">
    <div class="general-container">
        <div class="general-header">
            <h2>Přihlášení</h2>
            <p>Vítejte zpět v naší autopůjčovně.</p>
        </div>
        
        <div class="general-card">
            <form action="<?= BASE_URL ?>/index.php?url=auth/authenticate" method="post">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Heslo</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group space-mt">
                    <button type="submit" class="btn-primary">Přihlásit se</button>
                </div>
                
                <p class="general-footer">
                    Nemáte ještě účet? <a href="<?= BASE_URL ?>/index.php?url=auth/register">Zaregistrujte se</a>.
                </p>
            </form>
        </div>
    </div>
</main>

<?php 
// Modulární skládání stránek: Vložení společné spodní části webu (patička, autorská práva, uzavření HTML tagů)
require_once '../app/views/layout/footer.php'; 
?>