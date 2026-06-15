<?php

// Načtení základní třídy Controller, ze které tento kontroler dědí své vlastnosti a metody
require_once "Controller.php";

/**
 * Třída CarController se stará o kompletní logiku správy automobilů (CRUD operace).
 * Komunikuje s databází přes modely a předává zpracovaná data do příslušných HTML šablon (views).
 */
class CarController extends Controller {

    /**
     * Výchozí metoda pro zobrazení přehledu všech automobilů.
     * Načte data z databáze a předá je do příslušného zobrazení.
     */
    public function index() {
        // Načtení souborů s třídami pro práci s databází a modelem automobilu
        require_once '../app/models/Database.php';
        require_once '../app/models/Car.php';

        // Inicializace databázového připojení
        $database = new Database();
        $db = $database->getConnection();

        // Vytvoření instance modelu Car a získání pole všech záznamů z databáze
        $carModel = new Car($db);
        $cars = $carModel->getAll(); 
        
        // Načtení šablony, která se postará o vyrenderování HTML tabulky nebo seznamu aut
        require_once '../app/views/cars/cars_list.php';
    }

    /**
     * Zobrazení formuláře pro přidání nového automobilu do systému.
     * Metoda obsahuje bezpečnostní ověření uživatelských práv.
     */
    public function create() {
        // Kontrola přístupových práv - operaci smí provést pouze přihlášený uživatel s rolí administrátora
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Načtení modelů pro databázi a kategorie, které jsou potřeba pro výběrové pole ve formuláři
        require_once '../app/models/Database.php';
        require_once '../app/models/Category.php';

        $database = new Database();
        $db = $database->getConnection();

        // Získání seznamu všech kategorií vozidel pro dynamické vykreslení v HTML formuláři
        $categoryModel = new Category($db);
        $categories = $categoryModel->getAll();

        // Načtení šablony s prázdným formulářem pro zadání nového auta
        require_once '../app/views/cars/car_create.php';
    }

    /**
     * Zpracování dat odeslaných z formuláře pro vytvoření nového automobilu.
     * Provádí validaci, čištění dat, nahrávání souborů a zápis do databáze.
     */
    public function store() {
        // Ověření, zda byla data na server odeslána správnou HTTP metodou POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Bezpečnostní kontrola identity a oprávnění administrátora před samotným zápisem do DB
            if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
                $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }
            $userId = $_SESSION['user_id'];

            // Ošetření textových vstupů proti XSS útoku (Cross-Site Scripting) pomocí funkce htmlspecialchars
            $model = htmlspecialchars($_POST['model'] ?? '');
            $spz = htmlspecialchars($_POST['spz'] ?? '');
            $description = htmlspecialchars($_POST['description'] ?? '');
            
            // Explicitní přetypování číselných hodnot na příslušné datové typy pro zajištění datové integrity
            $year = (int)($_POST['year'] ?? 0);
            $price = (float)($_POST['price'] ?? 0);
            $category = (int)($_POST['category'] ?? 0);
            
            // Volání interní metody kontroleru pro bezpečné zpracování a uložení nahraných obrázků vozidla
            $uploadedImages = $this->processImageUploads(); 

            // Načtení potřebných databázových a aplikačních modelů
            require_once '../app/models/Database.php';
            require_once '../app/models/Car.php';

            $database = new Database();
            $db = $database->getConnection();

            // Předání očištěných dat do metody modelu Car, která provede SQL dotaz INSERT
            $carModel = new Car($db);
            $isSaved = $carModel->create(
                $model,
                $spz,
                $year,
                $price,
                $category,
                $description,
                $uploadedImages,
                $userId
            );

            // Vyhodnocení úspěšnosti databázové operace a následné přesměrování s notifikací
            if ($isSaved) {
                $this->addSuccessMessage('Auto bylo úspěšně uloženo do databáze.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            } else {
                $this->addErrorMessage('Nastala chyba. Nepodařilo se uložit auto do databáze.');
            }
            
        } else {
            // Pokud se někdo pokusí přistoupit k této URL přímo bez odeslání formuláře, je přesměrován zpět
            $this->addNoticeMessage('Pro přidání auta je nutné odeslat formulář.');
            header('Location: ' . BASE_URL . '/index.php');
        }
    }

    /**
     * Odstranění vybraného automobilu z databáze na základě předaného identifikátoru (ID).
     */
    public function delete($id = null) {
        // Kontrola oprávnění - mazání záznamů je povoleno pouze administrátorovi systému
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Ověření, zda bylo v URL adrese korektně předáno ID záznamu
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID auta ke smazání.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Inicializace připojení k databázi a načtení modelu
        require_once '../app/models/Database.php';
        require_once '../app/models/Car.php';

        $database = new Database();
        $db = $database->getConnection();
        $carModel = new Car($db);

        // Ověření, zda automobil s daným ID v databázi skutečně existuje
        $car = $carModel->getById($id);

        if (!$car) {
            $this->addErrorMessage('Auto nebylo nalezeno, pravděpodobně již bylo smazáno.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Volání metody modelu, která provede SQL dotaz DELETE nad konkrétním ID
        $isDeleted = $carModel->delete($id);

        // Nastavení stavové zprávy pro uživatele podle výsledku smazání
        if ($isDeleted) {
            $this->addSuccessMessage('Auto bylo trvale smazáno z databáze.');
        } else {
            $this->addErrorMessage('Nastala chyba. Auto se nepodařilo smazat.');
        }

        header('Location: ' . BASE_URL . '/index.php');
    }

    /**
     * Zobrazení formuláře pro úpravu stávajícího automobilu.
     * Načte stávající data auta a naplní jimi editační formulář.
     */
    public function edit($id = null) {
        // Kontrola přihlášení a administrátorských práv
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }
        
        // Kontrola existence ID parametru pro jednoznačnou identifikaci upravovaného vozu
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID auta k úpravě.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Načtení databázových komponent a modelů pro auta i kategorie
        require_once '../app/models/Database.php';
        require_once '../app/models/Car.php';
        require_once '../app/models/Category.php';

        $database = new Database();
        $db = $database->getConnection();

        // Načtení kategorií pro zachování možnosti změny kategorie ve formuláři
        $categoryModel = new Category($db);
        $categories = $categoryModel->getAll();

        // Načtení aktuálních dat o konkrétním upravovaném automobilu
        $carModel = new Car($db);
        $car = $carModel->getById($id); 

        // Ověření integrity dat pro případ, že by ID v URL bylo podvržené nebo neexistující
        if (!$car) {
            $this->addErrorMessage('Požadované auto nebylo v databázi nalezeno.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Načtení šablony editačního formuláře, do které se automaticky dosadí stávající data z proměnné $car
        require_once '../app/views/cars/car_edit.php';
    }

    /**
     * Zpracování dat odeslaných z editačního formuláře (HTTP POST).
     * Aktualizuje stávající záznam v databázi.
     */
    public function update($id = null) {
        // Kontrola přítomnosti ID identifikátoru před zahájením operace update
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID auta k aktualizaci.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Kontrola, zda byla data korektně odeslána přes formulářový POST požadavek
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Verifikace administrátorského oprávnění uživatele
            if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
                $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }

            $userId = $_SESSION['user_id'];

            require_once '../app/models/Database.php';
            require_once '../app/models/Car.php';

            $database = new Database();
            $db = $database->getConnection();
            $carModel = new Car($db);

            // Načtení původního stavu dat pro porovnání nebo zachování nezměněných hodnot
            $car = $carModel->getById($id);
            
            // Sanitizace textových vstupů proti útokům typu XSS inject
            $model = htmlspecialchars($_POST['model'] ?? '');
            $spz = htmlspecialchars($_POST['spz'] ?? '');
            $description = htmlspecialchars($_POST['description'] ?? '');
            
            // Typová konverze číselných parametrů formuláře
            $year = (int)($_POST['year'] ?? 0);
            $price = (float)($_POST['price'] ?? 0);
            $category = (int)($_POST['category'] ?? 0);
            
            // Zpracování nově nahraných obrázků ze vstupního pole $_FILES
            $uploadedImages = $this->processImageUploads();
            
            // Pokud uživatel nenahrál žádné nové soubory, načtou se a zachovají původní obrázky z databáze
            if (empty($uploadedImages)) {
                $uploadedImages = json_decode($car['images'] ?? '[]', true) ?: [];
            }

            // Volání metody modelu, která provede SQL dotaz UPDATE nad vybraným ID
            $isUpdated = $carModel->update(
                $id,
                $model,
                $spz,
                $year,
                $price,
                $category,
                $description,
                $uploadedImages,
                $userId
            );

            // Přesměrování uživatele s informací o výsledku uložení změn
            if ($isUpdated) {
                $this->addSuccessMessage('Auto bylo úspěšně upraveno.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            } else {
                $this->addErrorMessage('Nastala chyba. Změny se nepodařilo uložit.');
            }
            
        } else {
            $this->addNoticeMessage('Pro úpravu auta je nutné odeslat formulář.');
        }
    }

    /**
     * Zobrazení detailních informací o konkrétním automobilu včetně komentářů a historie výpůjček.
     */
    public function show($id = null) {
        // Kontrola přítomnosti ID parametru v požadavku
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID auta ke zobrazení.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Načtení databázových tříd a modelů pro auta, komentáře a správu dat
        require_once '../app/models/Database.php';
        require_once '../app/models/Car.php';
        require_once '../app/models/Comment.php';

        $database = new Database();
        $db = $database->getConnection();

        // Získání detailních informací o vozidle z databáze
        $carModel = new Car($db);
        $car = $carModel->getById($id); 

        // Validace existence záznamu v databázi před pokusem o zobrazení detailu
        if (!$car) {
            $this->addErrorMessage('Požadované auto nebylo v databázi nalezeno.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Načtení všech uživatelských komentářů, které jsou k tomuto vozidlu přidruženy
        $commentModel = new Comment($db);
        $comments = $commentModel->getByCar($id);

        // Doplňující byznys logika: Pokud je uživatel administrátor, načtou se i historické záznamy o rezervacích vozu
        if (isset($_SESSION['user_id']) && $_SESSION['is_admin']) {
            require_once '../app/models/Rental.php';

            $rentalModel = new Rental($db);
            $rentals = $rentalModel->getByCarId($id); 
            // Proměnná $rentals zůstává díky scopu v PHP dostupná i pro následně inkludovanou šablonu
        }

        // Načtení HTML šablony detailu auta, která využije připravená data z proměnných $car, $comments a $rentals
        require_once '../app/views/cars/car_show.php';
    }
    
    
}