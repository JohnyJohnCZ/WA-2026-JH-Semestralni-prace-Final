<?php

// Načtení základní třídy Controller, která poskytuje sdílené metody (např. pro notifikace)
require_once "Controller.php";

/**
 * Třída CommentController zpracovává uživatelské recenze a komentáře k vozidlům.
 * Komentáře jsou navázány na konkrétní zápůjčky (rezervace), čímž je zajištěno,
 * že vozidlo může hodnotit pouze zákazník, který si jej reálně pronajal.
 */
class CommentController extends Controller {

    /**
     * Výchozí metoda kontroleru. Jelikož samostatný přehled všech komentářů
     * na této adrese neexistuje, metoda provádí bezpečnostní přesměrování na hlavní stranu.
     */
    public function index() {
        $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
        header('Location: ' . BASE_URL . '/index.php');
    }

    /**
     * Zobrazení formuláře pro přidání nového komentáře k provedené zápůjčce.
     * @param int $rentalId Identifikátor zápůjčky, ke které se komentář váže
     */
    public function create(int $rentalId) {
        // Kontrola přítomnosti identifikačního znaku zápůjčky
        if (!$rentalId) {
            $this->addErrorMessage('Nebylo zadáno ID.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Ověření autorizace: Systém zkontroluje, zda aktuálně přihlášený uživatel
        // je skutečně autorem (vlastníkem) dané rezervace vozidla.
        require_once '../app/models/Database.php';
        require_once '../app/models/Rental.php';
        $database = new Database();
        $db = $database->getConnection();
        $rentalModel = new Rental($db);
        $rental = $rentalModel->getById($rentalId);
        
        if (!isset($_SESSION['user_id']) || $rental['user'] != $_SESSION['user_id']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Pokud ověření proběhlo úspěšně, načte se pohled s formulářem pro vytvoření komentáře
        require_once '../app/views/comments/comment_create.php';
    }

    /**
     * Zpracování odeslaných dat z formuláře pro nový komentář a zápis do databáze.
     */
    public function store() {
        // Verifikace odeslání dat protokolem HTTP POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Ošetření vstupních proměnných proti útoku XSS (Cross-Site Scripting)
            $rentalId = htmlspecialchars($_POST['rental_id'] ?? '');
            $contents = htmlspecialchars($_POST['contents'] ?? '');

            // Opakovaná bezpečnostní kontrola identity uživatele před samotným zápisem do DB
            require_once '../app/models/Database.php';
            require_once '../app/models/Rental.php';
            $database = new Database();
            $db = $database->getConnection();
            $rentalModel = new Rental($db);
            $rental = $rentalModel->getById($rentalId);
            
            if (!isset($_SESSION['user_id']) || $rental['user'] != $_SESSION['user_id']) {
                $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }

            // Načtení příslušného modelu a inicializace zápisu
            require_once '../app/models/Comment.php';

            // Volání metody modelu pro vykonání SQL dotazu INSERT
            $commentModel = new Comment($db);
            $isSaved = $commentModel->create($rentalId, $contents);

            // Vyhodnocení stavu uložení a přesměrování uživatele na přehled rezervací
            if ($isSaved) {
                $this->addSuccessMessage('Komentář byl úspěšně odeslán.');
                header('Location: ' . BASE_URL . '/index.php?url=rental');
                exit;
            } else {
                $this->addErrorMessage('Nastala chyba. Nepodařilo se uložit komentář do databáze.');
                header('Location: ' . BASE_URL . '/index.php?url=rental');
                exit;
            }
            
        } else {
            // Ochrana před neoprávněným přímým přístupem přes adresní řádek
            $this->addNoticeMessage('Pro přidání komentáře je nutné odeslat formulář.');
            header('Location: ' . BASE_URL . '/index.php');
        }
    }

    /**
     * Zobrazení formuláře pro editaci stávajícího komentáře.
     */
    public function edit($id = null) {
        // Kontrola, zda bylo předáno ID komentáře, který se má upravovat
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID komentáře k úpravě.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Načtení potřebných modelových vrstev
        require_once '../app/models/Database.php';
        require_once '../app/models/Comment.php';
        $database = new Database();
        $db = $database->getConnection();
        $commentModel = new Comment($db);
        $comment = $commentModel->getById($id);
        
        // Kontrola integrity - ověření, zda komentář v databázi reálně existuje
        if (!$comment) {
            $this->addErrorMessage('Požadovaný komentář nebyl v databázi nalezen.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }
        
        // Ochrana soukromí dat - úpravu smí provádět pouze ten uživatel, který komentář vytvořil
        if (!isset($_SESSION['user_id']) || $comment['user_id'] != $_SESSION['user_id']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }
            
        // Načtení pohledu s editačním rozhraním
        require_once '../app/views/comments/comment_edit.php';
    }

    /**
     * Zpracování aktualizovaného obsahu komentáře (HTTP POST) a jeho uložení.
     */
    public function update($id = null) {
        // Ověření přítomnosti ID před zahájením operace UPDATE
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID komentáře k aktualizaci.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Ověření vlastnictví komentáře před povolením změny v databázi
            require_once '../app/models/Database.php';
            require_once '../app/models/Comment.php';
            $database = new Database();
            $db = $database->getConnection();
            $commentModel = new Comment($db);
            $comment = $commentModel->getById($id);
            
            if (!$comment) {
                $this->addErrorMessage('Požadovaný komentář nebyl v databázi nalezen.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }
            if (!isset($_SESSION['user_id']) || $comment['user_id'] != $_SESSION['user_id']) {
                $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }
            
            // Sanitizace nového textového obsahu recenze
            $contents = htmlspecialchars($_POST['contents']);

            // Volání modelu pro aktualizaci záznamu v DB
            $isUpdated = $commentModel->update(
                $id,
                $contents
            );

            // Informování uživatele o výsledku operace a přesměrování
            if ($isUpdated) {
                $this->addSuccessMessage('Komentář byl úspěšně upraven.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            } else {
                $this->addErrorMessage('Nastala chyba. Změny se nepodařilo uložit.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }
            
        } else {
            $this->addNoticeMessage('Pro úpravu komentáře je nutné odeslat formulář.');
        }
    }

    /**
     * Smazání vybraného komentáře z databáze na základě jeho ID.
     */
    public function delete(int $id) {
        // Kontrola, zda bylo předáno ID mazaného záznamu
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID komentáře.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Ověření oprávnění - mazat komentář smí pouze jeho autor
        require_once '../app/models/Database.php';
        require_once '../app/models/Comment.php';
        $database = new Database();
        $db = $database->getConnection();
        $commentModel = new Comment($db);
        $comment = $commentModel->getById($id);
        
        if (!$comment) {
            $this->addErrorMessage('Požadovaný komentář nebyl v databázi nalezen.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }
        if (!isset($_SESSION['user_id']) || $comment['user_id'] != $_SESSION['user_id']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Provedení SQL dotazu DELETE prostřednictvím modelu
        $isDeleted = $commentModel->delete($id);

        // Nastavení zpětné vazby pro uživatele
        if ($isDeleted) {
            $this->addSuccessMessage('Komentář byl trvale smazán.');
        } else {
            $this->addErrorMessage('Záznam se nepodařilo smazat.');
        }

        header('Location: ' . BASE_URL . '/index.php');
    }
}