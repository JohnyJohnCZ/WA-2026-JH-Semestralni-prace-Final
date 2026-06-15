<?php

// Načtení základní třídy Controller, která poskytuje sdílené metody pro správu notifikací a uploadů
require_once "Controller.php";

/**
 * Třída RentalController řídí kompletní životní cyklus rezervací a pronájmů vozidel.
 * Zpracovává klientské požadavky na vyhledávání volných vozů v časovém rozmezí,
 * validuje termíny zápůjček a poskytuje administrativní rozhraní pro správu transakcí.
 */
class RentalController extends Controller {

    /**
     * Klientský přehled: Zobrazí historii a aktuální stav výpůjček přihlášeného uživatele.
     * Provádí chronologické roztřídění záznamů na minulé, probíhající a budoucí.
     */
    public function index() {
        // Kontrola autentizace uživatele před přístupem k osobním datům
        if (!isset($_SESSION['user_id'])) {
            $this->addErrorMessage('Pro zobrazení výpůjček a rezervací musíte být přihlášeni.');
            header('Location: ' . BASE_URL . '/index.php?url=auth/login');
            exit;
        }

        // Načtení databázových a aplikačních modelů
        require_once '../app/models/Database.php';
        require_once '../app/models/Rental.php';

        $database = new Database();
        $db = $database->getConnection();

        // Extrakce dat specifických pouze pro aktuálně autentizovaného klienta
        $rentalModel = new Rental($db);
        $rentals = $rentalModel->getByUserId($_SESSION['user_id']);

        // Inicializace polí pro chronologickou segmentaci
        $pastRentals = [];
        $currentRentals = [];
        $futureRentals = [];

        $now = new DateTime();

        // Algoritmus pro rozřazení zápůjček na základě porovnání časových razítek
        foreach ($rentals as $rental) {
            $from = new DateTime($rental['rented_from']);
            $until = new DateTime($rental['rented_until']);

            if ($from > $now) {
                $futureRentals[] = $rental; // Rezervace plánované v budoucnu
            } elseif ($until < $now) {
                $pastRentals[] = $rental;   // Již uzavřené a ukončené zápůjčky
            } else {
                $currentRentals[] = $rental; // Aktuálně probíhající pronájmy
            }
        }

        // Příznak definující, že se renderuje klientské (nikoliv administrátorské) zobrazení
        $adminView = false;
        
        // Načtení šablony uživatelského rozhraní
        require_once '../app/views/rentals/rentals_list.php';
    }

    /**
     * Administrátorský přehled: Zobrazí kompletní historii a harmonogram všech rezervací v systému.
     * Přístupné pouze uživatelům s nejvyšším oprávněním.
     */
    public function adminList() {
        // Striktní autorizační kontrola administrátorských práv v $_SESSION
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        require_once '../app/models/Database.php';
        require_once '../app/models/Rental.php';

        $database = new Database();
        $db = $database->getConnection();

        // Načtení globálního datasetu všech existujících zápůjček napříč uživateli
        $rentalModel = new Rental($db);
        $rentals = $rentalModel->getAll();

        $pastRentals = [];
        $currentRentals = [];
        $futureRentals = [];

        $now = new DateTime();

        // Chronologická segmentace globálního datasetu
        foreach ($rentals as $rental) {
            $from = new DateTime($rental['rented_from']);
            $until = new DateTime($rental['rented_until']);

            if ($from > $now) {
                $futureRentals[] = $rental;
            } elseif ($until < $now) {
                $pastRentals[] = $rental;
            } else {
                $currentRentals[] = $rental;
            }
        }

        // Aktivace administrátorských prvků (např. tlačítek pro editaci/mazání) v šabloně
        $adminView = true;
        
        require_once '../app/views/rentals/rentals_list.php';
    }

    /**
     * Zobrazení úvodního kroku rezervačního průvodce – výběr požadovaného termínu a kategorie.
     */
    public function create() {
        if (!isset($_SESSION['user_id'])) {
            $this->addErrorMessage('Pro rezervaci auta se musíte nejprve přihlásit.');
            header('Location: ' . BASE_URL . '/index.php?url=auth/login');
            exit;
        }

        require_once '../app/models/Database.php';
        require_once '../app/models/Category.php';

        $database = new Database();
        $db = $database->getConnection();

        // Načtení dostupných tříd vozidel (např. SUV, Sedan) pro dynamické plnění formuláře
        $categoryModel = new Category($db);
        $categories = $categoryModel->getAll();

        require_once '../app/views/rentals/rental_create_pick_date.php';
    }

    /**
     * Vyhodnocení dostupnosti vozidel na základě zadaných časových parametrů (HTTP POST).
     */
    public function searchAvailable() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_SESSION['user_id'])) {
                $this->addErrorMessage('Pro rezervaci auta se musíte nejprve přihlásit.');
                header('Location: ' . BASE_URL . '/index.php?url=auth/login');
                exit;
            }
            $userId = $_SESSION['user_id'];

            // Vstupní filtrace a ošetření textových řetězců proti zranitelnosti typu Cross-Site Scripting (XSS)
            $startDate = new DateTime(htmlspecialchars($_POST['start_date']));
            $endDate = new DateTime(htmlspecialchars($_POST['end_date']));
            $category = (int)($_POST['category'] ?? 0);

            // Validace časové logiky: Ukončení zápůjčky nesmí předcházet jejímu začátku
            if ($endDate <= $startDate) {
                $this->addNoticeMessage('Datum konce rezervace musí být po datu začátku rezervace.');
                header('Location: ' . BASE_URL . '/index.php?url=rental/create');
                exit;
            }

            require_once '../app/models/Database.php';
            require_once '../app/models/Car.php';

            $database = new Database();
            $db = $database->getConnection();

            // Vyhledání vozidel splňujících zadaná kritéria a nemajících kolidující rezervaci
            $carModel = new Car($db);
            $cars = $carModel->getAvailable($startDate, $endDate, $category);

            // Zpětná vazba v případě, že je celá kapacita zvolené kategorie vyčerpána
            if (empty($cars)) {
                $this->addNoticeMessage('Pro zvolené časové období a kategorii neexistují volná auta.');
                header('Location: ' . BASE_URL . '/index.php?url=rental/create');
                exit;
            }

            // Výpočet celkové délky pronájmu pro kalkulaci ceny
            $daysAmount = date_diff($startDate, $endDate)->days;

            // Načtení druhého kroku průvodce – výběr konkrétního vozu ze seznamu dostupných
            require_once '../app/views/rentals/rental_create_pick_car.php';

        } else {
            $this->addNoticeMessage('Pro rezervaci auta je nutné odeslat formulář.');
            header('Location: ' . BASE_URL . '/index.php');
        }
    }

    /**
     * Druhý krok rezervačního procesu: Výběr konkrétního vozu a rekapitulace před potvrzením.
     */
    public function pickCar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_SESSION['user_id'])) {
                $this->addErrorMessage('Pro rezervaci auta se musíte nejprve přihlásit.');
                header('Location: ' . BASE_URL . '/index.php?url=auth/login');
                exit;
            }
            $userId = $_SESSION['user_id'];

            $startDate = new DateTime(htmlspecialchars($_POST['start_date']));
            $endDate = new DateTime(htmlspecialchars($_POST['end_date']));
            $selectedCarId = htmlspecialchars($_POST['selected_car']);

            require_once '../app/models/Database.php';
            require_once '../app/models/Car.php';

            $database = new Database();
            $db = $database->getConnection();

            $carModel = new Car($db);
            $selectedCar = $carModel->getById($selectedCarId);

            $daysAmount = date_diff($startDate, $endDate)->days;

            // Načtení rekapitulačního pohledu (přehled ceny, parametrů vozidla a termínu)
            require_once '../app/views/rentals/rental_create_recap.php';

        } else {
            $this->addNoticeMessage('Pro rezervaci auta je nutné odeslat formulář.');
            header('Location: ' . BASE_URL . '/index.php');
        }
    }

    /**
     * Finální odeslání a zápis nové rezervace do databáze.
     */
    public function confirmReservation() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_SESSION['user_id'])) {
                $this->addErrorMessage('Pro rezervaci auta se musíte nejprve přihlásit.');
                header('Location: ' . BASE_URL . '/index.php?url=auth/login');
                exit;
            }
            $userId = $_SESSION['user_id'];

            $startDate = new DateTime(htmlspecialchars($_POST['start_date']));
            $endDate = new DateTime(htmlspecialchars($_POST['end_date']));
            $carId = htmlspecialchars($_POST['selected_car']);

            require_once '../app/models/Database.php';
            require_once '../app/models/Rental.php';
            require_once '../app/models/Car.php';
            
            $database = new Database();
            $db = $database->getConnection();

            $carModel = new Car($db);

            // Verifikace stavu: Kontrola, zda nedošlo ke kolizi (např. jiný uživatel dokončil rezervaci téhož vozu dříve)
            $stillAvailable = $carModel->isAvailable($carId, $startDate, $endDate);
            if (!$stillAvailable) {
                $this->addErrorMessage('Nastala chyba. Auto již není dostupné k rezervaci.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }
            
            /**
             * POZNÁMKA K BEZPEČNOSTI A KONKURENTNÍMU PŘÍSTUPU (Race Condition):
             * Mezi ověřením dostupnosti (isAvailable) a samotným zápisem (create) existuje úzké časové okno.
             * V izolovaném prostředí bez vysoké zátěže je stávající kontrola dostačující. 
             * V produkčním prostředí s vysokou konkurencí zápisů by bylo vhodné implementovat 
             * databázové transakce (START TRANSACTION) s patřičnou izolační úrovní, případně unikátní indexy.
             */
            
            $rentalModel = new Rental($db);
            $isSaved = $rentalModel->create(
                $carId,
                $userId,
                $startDate,
                $endDate
            );

            if ($isSaved) {
                $this->addSuccessMessage('Rezervace byla úspěšně vytvořena.');
                header('Location: ' . BASE_URL . '/index.php?url=rental');
                exit;
            } else {
                $this->addErrorMessage('Nastala chyba. Nepodařilo se vytvořit rezervaci.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }

        } else {
            $this->addNoticeMessage('Pro rezervaci auta je nutné odeslat formulář.');
            header('Location: ' . BASE_URL . '/index.php');
        }
    }

    /**
     * Administrátorská funkce: Trvalé odstranění rezervace z databázového úložiště.
     */
    public function delete(int $id) {
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID rezervace ke smazání.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        require_once '../app/models/Database.php';
        require_once '../app/models/Rental.php';

        $database = new Database();
        $db = $database->getConnection();
        $rentalModel = new Rental($db);

        $rental = $rentalModel->getById($id);

        if (!$rental) {
            $this->addErrorMessage('Výpůjčka nebyla nalezena, pravděpodobně již byla smazána.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        $isDeleted = $rentalModel->delete($id);

        if ($isDeleted) {
            $this->addSuccessMessage('Rezervace nebo výpůjčka byla trvale smazána z databáze.');
        } else {
            $this->addErrorMessage('Nastala chyba. Záznam se nepodařilo smazat.');
        }

        header('Location: ' . BASE_URL . '/index.php?url=rental/adminList');
    }

    /**
     * Administrátorská funkce: Načtení editačního formuláře pro změnu parametrů existující rezervace.
     */
    public function edit($id = null) {
        if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
            $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }
        
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID rezervace k úpravě.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        require_once '../app/models/Database.php';
        require_once '../app/models/Rental.php';
        require_once '../app/models/Car.php';
        require_once '../app/models/User.php';

        $database = new Database();
        $db = $database->getConnection();

        // Načtení doplňkových číselníků (auta, uživatelé) pro potřeby přeřazení rezervace administrátorem
        $carModel = new Car($db);
        $cars = $carModel->getAll();

        $userModel = new User($db);
        $users = $userModel->getAll();

        $rentalModel = new Rental($db);
        $rental = $rentalModel->getById($id);

        if (!$rental) {
            $this->addErrorMessage('Požadovaná rezervace nebyla v databázi nalezena.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        require_once '../app/views/rentals/rental_edit.php';
    }

    /**
     * Zpracování a validace upravených rezervačních dat (HTTP POST) zaslaných administrátorem.
     */
    public function update($id = null) {
        if (!$id) {
            $this->addErrorMessage('Nebylo zadáno ID rezervace k aktualizaci.');
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
                $this->addErrorMessage('K provedení této akce nemáte oprávnění.');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
            }
            
            // Explicitní přetypování vstupních identifikátorů na celá čísla
            $user = (int)($_POST['user'] ?? 0);
            $car = (int)($_POST['car'] ?? 0);
            
            $startDate = new DateTime(htmlspecialchars($_POST['start_date']));
            $endDate = new DateTime(htmlspecialchars($_POST['end_date']));
            
            // Validace logické správnosti časového intervalu
            if ($endDate <= $startDate) {
                $this->addNoticeMessage('Datum konce rezervace musí být po datu začátku rezervace.');
                header('Location: ' . BASE_URL . '/index.php?url=rental/edit/' . $id);
                exit;
            }
                
            require_once '../app/models/Database.php';
            require_once '../app/models/Rental.php';
            
            $database = new Database();
            $db = $database->getConnection();
            
            $rentalModel = new Rental($db);
            $isUpdated = $rentalModel->update(
                $id,
                $car,
                $user,
                $startDate,
                $endDate
            );

            if ($isUpdated) {
                $this->addSuccessMessage('Rezervace byla úspěšně upravena.');
                header('Location: ' . BASE_URL . '/index.php?url=rental/adminList');
                exit;
            } else {
                $this->addErrorMessage('Nastala chyba. Změny se nepodařilo uložit.');
            }
            
        } else {
            $this->addNoticeMessage('Pro úpravu rezervace je nutné odeslat formulář.');
        }
    }
}