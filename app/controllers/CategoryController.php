<?php

// Načtení základní třídy Controller, ze které tento kontroler dědí globální metody
require_once "Controller.php";

/**
 * Třída CategoryController zajišťuje správu kategorií automobilů.
 * Přístup k těmto metodám je z bezpečnostních důvodů striktně omezen pouze pro administrátory.
 */
class CategoryController extends Controller {

    /**
     * Zobrazení kompletního seznamu všech registrovaných kategorií.
     */
    public function index() {
        // Verifikace přístupových práv - přístup povolen výhradně přihlášenému administrátorovi
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Načtení databázových komponent a aplikačního modelu pro kategorie
        require_once '../app/models/Database.php';
        require_once '../app/models/Category.php';

        // Inicializace databázového připojení
        $database = new Database();
        $db = $database->getConnection();

        // Volání modelu pro získání všech záznamů o kategoriích z databáze
        $categoryModel = new Category($db);
        $categories = $categoryModel->getAll();
        
        // Inkludování šablony pro zobrazení tabulky se seznamem kategorií
        require_once '../app/views/categories/categories_list.php';
    }

    /**
     * Zobrazení formuláře pro vytvoření nové kategorie automobilů.
     */
    public function create() {
        // Kontrola uživatelského oprávnění před zobrazením editačního prvku
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Načtení HTML šablony s prázdným formulářem
        require_once '../app/views/categories/category_create.php';
    }

    /**
     * Zpracování odeslaných dat z formuláře (HTTP POST) a uložení nové kategorie.
     */
    public function store() {
        // Ověření, zda byl požadavek na server odeslán korektní metodou POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Kontrola administrátorských práv před provedením zápisu do databáze
            if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
                $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }

            // Ošetření textového vstupu proti útoku typu Cross-Site Scripting (XSS)
            $name = htmlspecialchars($_POST['name'] ?? '');

            // Načtení souborů databázového rozhraní a modelu
            require_once '../app/models/Database.php';
            require_once '../app/models/Category.php';

            // Navázání spojení s databází
            $database = new Database();
            $db = $database->getConnection();

            // Instance modelu a předání očištěných dat do SQL dotazu INSERT
            $categoryModel = new Category($db);
            $isSaved = $categoryModel->create($name);

            // Vyhodnocení stavu operace a přesměrování s patřičným hlášením
            if ($isSaved) {
                $this->addSuccessMessage('Kategorie byla úspěšně uložena do databáze.');
                header('Location: ' . BASE_URL . '/index.php?url=category');
                exit;
            } else {
                $this->addErrorMessage('Nastala chyba. Nepodařilo se uložit kategorii do databáze.');
                header('Location: ' . BASE_URL . '/index.php?url=category');
                exit;
            }
            
        } else {
            // Prevence proti přímému přístupu k URL bez odeslání dat z formuláře
            $this->addNoticeMessage('Pro přidání kategorie je nutné odeslat formulář.');
            header('Location: ' . BASE_URL . '/index.php');
        }
    }

    /**
     * Odstranění specifické kategorie na základě předaného ID identifikátoru.
     */
    public function delete(int $id) {
        // Autorizace uživatele - operaci smí provádět pouze administrátor
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Kontrola validity předaného parametru ID
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID kategorie ke smazání.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Inicializace spojení a příprava modelu
        require_once '../app/models/Database.php';
        require_once '../app/models/Category.php';

        $database = new Database();
        $db = $database->getConnection();
        $categoryModel = new Category($db);

        // Kontrola, zda kategorie s tímto ID v systému reálně existuje
        $category = $categoryModel->getById($id);

        if (!$category) {
            $this->addErrorMessage('Kategorie nebyla nalezena, pravděpodobně již byla smazána.');
            header('Location: ' . BASE_URL . '/index.php?url=category');
            exit;
        }

        // Pokus o smazání záznamu (může selhat z důvodu integrity dat, např. kvůli cizím klíčům v DB)
        $isDeleted = $categoryModel->delete($id);

        // Zobrazení výsledku uživateli (ošetření stavu, kdy na kategorii stále odkazují existující vozidla)
        if ($isDeleted) {
            $this->addSuccessMessage('Kategorie byla trvale smazána z databáze.');
        } else {
            $this->addErrorMessage('Záznam se nepodařilo smazat. Pravděpodobně je ke kategorii přiřazeno auto. Odeberte všechna auta z této kategorie a zkuste to znovu.');
        }

        header('Location: ' . BASE_URL . '/index.php?url=category');
    }

    /**
     * Zobrazení editačního formuláře pro úpravu parametrů existující kategorie.
     */
    public function edit($id = null) {
        // Validace přítomnosti ID parametru v URL adrese
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID kategorie k úpravě.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Ověření oprávnění administrátora
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }
        
        // Načtení nezbytných modelů a připojení k databázovému serveru
        require_once '../app/models/Database.php';
        require_once '../app/models/Category.php';

        $database = new Database();
        $db = $database->getConnection();

        // Načtení stávajících dat upravované kategorie pro předvyplnění formuláře
        $categoryModel = new Category($db);
        $category = $categoryModel->getById($id);

        // Ochrana před zadáním neexistujícího ID do adresního řádku prohlížeče
        if (!$category) {
            $this->addErrorMessage('Požadovaná kategorie nebyla v databázi nalezena.');
            header('Location: ' . BASE_URL . '/index.php?url=category');
            exit;
        }

        // Načtení příslušného HTML pohledu s editačním formulářem
        require_once '../app/views/categories/category_edit.php';
    }

    /**
     * Zpracování aktualizovaných dat kategorie (HTTP POST) a jejich zápis do databáze.
     */
    public function update($id = null) {
        // Kontrola přítomnosti ID před zahájením databázové operace UPDATE
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID kategorie k aktualizaci.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Kontrola, zda byla data předána metodou POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Bezpečnostní kontrola uživatelské role administrátora
            if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
                $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }
            
            // Ošetření vstupního řetězce proti XSS injektáži kódu
            $name = htmlspecialchars($_POST['name']);
                
            require_once '../app/models/Database.php';
            require_once '../app/models/Category.php';
            
            $database = new Database();
            $db = $database->getConnection();
            
            $categoryModel = new Category($db);
            $category = $categoryModel->getById($id);

            // Volání metody modelu pro vykonání SQL dotazu UPDATE nad konkrétním ID záznamu
            $isUpdated = $categoryModel->update(
                $id,
                $name
            );

            // Vyhodnocení úspěšnosti uložení změn a následné přesměrování uživatele
            if ($isUpdated) {
                $this->addSuccessMessage('Kategorie byla úspěšně upravena.');
                header('Location: ' . BASE_URL . '/index.php?url=category');
                exit;
            } else {
                $this->addErrorMessage('Nastala chyba. Změny se nepodařilo uložit.');
                header('Location: ' . BASE_URL . '/index.php?url=category');
                exit;
            }
            
        } else {
            // Informování uživatele v případě pokusu o neoprávněný přímý přístup k metodě
            $this->addNoticeMessage('Pro úpravu kategorie je nutné odeslat formulář.');
        }
    }     
}