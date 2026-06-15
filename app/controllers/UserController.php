<?php

// Načtení základní třídy Controller, která obsahuje sdílené metody pro notifikace a systémové operace
require_once "Controller.php";

/**
 * Třída UserController zajišťuje kompletní správu uživatelských účtů (profilů).
 * Zpracovává klientské úpravy osobních dat, změny hesel a administrátorské zásahy
 * včetně přehledu uživatelské základny a autorizace přístupů.
 */
class UserController extends Controller {

    /**
     * Výchozí metoda pro zobrazení profilu aktuálně přihlášeného uživatele.
     * Automaticky přesměruje uživatele na jeho vlastní editační formulář.
     */
    public function index() {
        // Kontrola, zda je uživatel přihlášený v rámci aktuální relace (session)
        if (!isset($_SESSION['user_id'])) {
            $this->addErrorMessage('Pro zobrazení svého profilu musíte být přihlášeni.');
            header('Location: ' . BASE_URL . '/index.php?url=auth/login');
            exit;
        }

        // Volání interní metody edit s ID aktuálně přihlášeného uživatele
        $this->edit($_SESSION['user_id']);
    }

    /**
     * Administrátorská funkce: Zobrazení seznamu všech registrovaných uživatelů v systému.
     */
    public function list() {
        // Bezpečnostní kontrola - přístup k seznamu uživatelů má výhradně administrátor
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Načtení nezbytných modelů a propojení s databází
        require_once '../app/models/Database.php';
        require_once '../app/models/User.php';

        $database = new Database();
        $db = $database->getConnection();

        // Inicializace modelu a extrakce všech uživatelských záznamů
        $userModel = new User($db);
        $users = $userModel->getAll();
        
        // Načtení příslušného HTML pohledu s tabulkou uživatelů
        require_once '../app/views/users/users_list.php';
    }

    /**
     * Administrátorská funkce: Trvalé odstranění uživatelského účtu z databáze.
     * @param int $id Identifikátor uživatele určeného k odstranění
     */
    public function delete(int $id) {
        // Ověření administrátorské role před provedením destruktivní operace
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Kontrola validity předaného parametru ID z URL
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID uživatele ke smazání.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        require_once '../app/models/Database.php';
        require_once '../app/models/User.php';

        $database = new Database();
        $db = $database->getConnection();
        $userModel = new User($db);

        // Verifikace reálné existence uživatele v databázové tabulce
        $user = $userModel->getById($id);

        if (!$user) {
            $this->addErrorMessage('Uživatel nebyl nalezen, pravděpodobně již byl smazán.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Vykonání SQL dotazu DELETE prostřednictvím aplikačního modelu
        $isDeleted = $userModel->delete($id);

        // Vyhodnocení výsledku operace a zpětná vazba
        if ($isDeleted) {
            $this->addSuccessMessage('Uživatel byl trvale smazán z databáze.');
        } else {
            $this->addErrorMessage('Nastala chyba. Záznam se nepodařilo smazat.');
        }

        header('Location: ' . BASE_URL . '/index.php?url=user/list');
    }

    /**
     * Zobrazení formuláře pro úpravu osobních údajů. 
     * Metoda dovoluje uživateli editovat vlastní profil a administrátorovi profily cizí.
     */
    public function edit($id = null) {
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID uživatele k úpravě.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Bezpečnostní matice: Přístup je odepřen, pokud uživatel není přihlášen, 
        // nebo se pokouší editovat cizí ID a zároveň nedisponuje rolí administrátora.
        if ((!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) && $_SESSION['user_id'] != $id) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }
        
        require_once '../app/models/Database.php';
        require_once '../app/models/User.php';

        $database = new Database();
        $db = $database->getConnection();

        $userModel = new User($db);
        $user = $userModel->getById($id);

        if (!$user) {
            $this->addErrorMessage('Požadovaný uživatel nebyl v databázi nalezen.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Logická kontrola: Identifikace, zda uživatel upravuje svůj vlastní profil.
        // Slouží jako ochrana před nechtěným odebráním vlastních administrátorských práv (tzv. lock-out).
        $editingSelf = $_SESSION['user_id'] === (int)$id;

        // Načtení HTML šablony s editačními komponentami profilu
        require_once '../app/views/users/user_edit.php';
    }

    /**
     * Zpracování odeslaných dat (HTTP POST) z editačního formuláře profilu.
     */
    public function update($id = null) {
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID uživatele k aktualizaci.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validace oprávnění pro editaci konkrétního uživatelského záznamu
            if ((!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) && $_SESSION['user_id'] != $id) {
                $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }

            $editingSelf = $_SESSION['user_id'] === (int)$id;
            $user = (int)($_POST['user'] ?? 0);
            
            // Filtrování a sanitizace textových řetězců proti uložení škodlivého XSS skriptu
            $username = htmlspecialchars($_POST['username']);
            $email = htmlspecialchars($_POST['email']);
            
            // Bezpečnostní mechanismus: Změna role (administrátor) je akceptována pouze v případě,
            // že požadavek odesílá ověřený administrátor. Tím se brání eskalaci privilegií běžných uživatelů.
            $isAdmin = (isset($_POST['admin']) || $editingSelf) && $_SESSION['is_admin'];
            
            $firstName = htmlspecialchars($_POST['first_name']);
            $lastName = htmlspecialchars($_POST['last_name']);
            $phone = htmlspecialchars($_POST['phone']);
            $licenceNumber = htmlspecialchars($_POST['licence_number']);

            require_once '../app/models/Database.php';
            require_once '../app/models/User.php';
            
            $database = new Database();
            $db = $database->getConnection();
            
            $userModel = new User($db);
            $user = $userModel->getById($id);

            // Volání modelu k provedení SQL dotazu UPDATE s novými daty
            $isUpdated = $userModel->update(
                $id,
                $username,
                $email,
                $firstName,
                $lastName,
                $phone,
                $licenceNumber,
                $isAdmin
            );

            // Vyhodnocení zápisu a přesměrování s ohledem na kontext prováděné změny
            if ($isUpdated) {
                $this->addSuccessMessage('Profil byl úspěšně upraven.');                
                if ($editingSelf) {
                    // Aktualizace dat v sezení (session), aby se změna jména projevila v hlavičce webu okamžitě
                    $_SESSION['user_name'] = $firstName . ' ' . $lastName;
                    header('Location: ' . BASE_URL . '/index.php?url=user');
                } else {
                    // Administrátor je po úpravě cizího účtu vrácen zpět do tabulkového přehledu
                    header('Location: ' . BASE_URL . '/index.php?url=user/list');
                }
                exit;
            } else {
                // Zachycení výjimky (např. při pokusu o uložení již registrované e-mailové adresy z unikátního klíče v DB)
                $this->addErrorMessage('Tento E-mail se již používá, nebo nastala chyba. Změny se nepodařilo uložit.');
            }
            
        } else {
            $this->addNoticeMessage('Pro úpravu rezervace je nutné odeslat formulář.');
        }
    }

    /**
     * Zobrazení formuláře pro změnu uživatelského hesla.
     */
    public function changePassword($id = null) {
        if (!$id) {
            $id = $_SESSION['user_id'];
        }

        // Ověření autorizace – právo měnit heslo má vlastník účtu nebo administrátor systému
        if ((!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) && $_SESSION['user_id'] != $id) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        require_once '../app/models/Database.php';
        require_once '../app/models/User.php';

        $database = new Database();
        $db = $database->getConnection();

        $userModel = new User($db);
        $user = $userModel->getById($id);

        if (!$user) {
            $this->addErrorMessage('Požadovaný uživatel nebyl v databázi nalezen.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        require_once '../app/views/users/user_pass_change.php';
    }

    /**
     * Komplexní zpracování, validace a zahešování nového hesla uživatele.
     */
    public function updatePassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['user_id'];

            // Verifikace přístupových práv k prováděné změně hesla
            if ((!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) && $_SESSION['user_id'] != $id) {
                $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }

            // DŮLEŽITÉ: Hesla záměrně nefiltrujeme přes htmlspecialchars, 
            // aby nedošlo k modifikaci speciálních znaků (např. &, <, >), které uživatel v hesle chce použít.
            $oldPassword = $_POST['old_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $newPasswordConfirm = $_POST['new_password_confirm'] ?? '';

            // Definice dynamické URL adresy pro zpětné přesměrování podle uživatelské role
            $redirectUrl = $_SESSION['is_admin'] ? '/index.php?url=user/list' : '/index.php?url=user';

            // Serverová validace kompletnosti povinných polí formuláře
            if (
                (empty($oldPassword) && !$_SESSION['is_admin'])
                || empty($newPassword)
                || empty($newPasswordConfirm)
            ) {
                $this->addErrorMessage('Vyplňte prosím všechna povinná pole.');
                header('Location: ' . BASE_URL . '/index.php?url=user');
                exit;
            }

            require_once '../app/models/Database.php';
            require_once '../app/models/User.php';
            
            $db = (new Database())->getConnection();
            $userModel = new User($db);
            $user = $userModel->getById($id);

            if (!$user) {
                $this->addErrorMessage('Uživatel neexistuje.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }

            // BEZPEČNOSTNÍ KONTROLA: Ověření původního hesla pomocí nativní funkce password_verify.
            // Porovnává textový řetězec se zahešovaným ekvivalentem uloženým v DB.
            // Administrátor systému má oprávnění resetovat heslo uživateli bez znalosti původního hesla.
            if (!$_SESSION['is_admin'] && !password_verify($oldPassword, $user['password'])) {
                $this->addErrorMessage('Zadané staré heslo neodpovídá.');
                header('Location: ' . BASE_URL . $redirectUrl);
                exit;
            }

            // Kontrola shody nového hesla s kontrolním zadáním (potvrzením)
            if ($newPassword !== $newPasswordConfirm) {
                $this->addErrorMessage('Zadaná hesla se neshodují.');
                header('Location: ' . BASE_URL . $redirectUrl);
                exit;
            }

            // Striktní kontrola komplexnosti hesla (politika síly hesel) pomocí regulárního výrazu (regex).
            // Vyžaduje minimálně 8 znaků, jedno velké písmeno, jedno malé písmeno a minimálně jednu číslici.
            $passwordRegex = '/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/';
            if (!preg_match($passwordRegex, $newPassword)) {
                $this->addErrorMessage('Zadané heslo nesplňuje podmínky a je slabé.');
                header('Location: ' . BASE_URL . $redirectUrl);
                exit;
            }
            
            // Předání nového hesla do modelu (model User provede bezpečné zahešování přes BCRYPT)
            if ($userModel->updatePassword($id, $newPassword)) {
                $this->addSuccessMessage('Změna hesla byla úspěšná.');
                header('Location: ' . BASE_URL . $redirectUrl);
                exit;
            } else {
                $this->addErrorMessage('Nastala interní chyba systému. Změny se nepodařilo uložit.');
                header('Location: ' . BASE_URL . $redirectUrl);
                exit;
            }
        }
    }
}