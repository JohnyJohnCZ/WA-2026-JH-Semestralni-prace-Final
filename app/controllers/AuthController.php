<?php

require_once "Controller.php";

class AuthController extends Controller {

    // Zobrazení formuláře pro registraci nového uživatele
    public function register() {
        // Pokud je uživatel již přihlášen, není důvod zobrazovat registrační formulář
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/index.php');
        }

        // Načtení registračního pohledu
        require_once '../app/views/auth/register.php';
    }

    // Zpracování odeslaného registračního formuláře
    public function storeUser() {
        // Metoda se provede pouze při odeslání formuláře metodou POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Přihlášený uživatel nemůže vytvářet další účet
            if (isset($_SESSION['user_id'])) {
                header('Location: ' . BASE_URL . '/index.php');
            }
            
            // Načtení a základní sanitizace textových vstupů proti vložení HTML kódu
            $username = htmlspecialchars($_POST['username'] ?? '');
            $email = htmlspecialchars($_POST['email'] ?? '');
            $firstName = htmlspecialchars($_POST['first_name'] ?? '');
            $lastName = htmlspecialchars($_POST['last_name'] ?? '');
            $phone = htmlspecialchars($_POST['phone'] ?? '');
            $licenceNumber = htmlspecialchars($_POST['licence_number']);

            // Hesla se načítají v původní podobě, aby nedošlo ke změně speciálních znaků
            $password = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirm'] ?? '';

            // Kontrola vyplnění všech povinných polí
            if (
                empty($username)
                || empty($email)
                || empty($firstName)
                || empty($lastName)
                || empty($password)
                || empty($phone)
                || empty($licenceNumber)
            ) {
                $this->addErrorMessage('Vyplňte prosím všechna povinná pole.');
                header('Location: ' . BASE_URL . '/index.php?url=auth/register');
                exit;
            }

            // Ověření shody zadaného hesla a jeho potvrzení
            if ($password !== $passwordConfirm) {
                $this->addErrorMessage('Zadaná hesla se neshodují.');
                header('Location: ' . BASE_URL . '/index.php?url=auth/register');
                exit;
            }

            // Regulární výraz ověřující minimální bezpečnostní požadavky hesla:
            // alespoň jedno malé písmeno, jedno velké písmeno, jedna číslice a délka minimálně 8 znaků
            $passwordRegex = '/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/';

            if (!preg_match($passwordRegex, $password)) {
                $this->addErrorMessage('Zadané heslo nesplňuje podmínky a je slabé.');
                header('Location: ' . BASE_URL . '/index.php?url=auth/register');
                exit;
            }

            // Inicializace databázového připojení a modelu uživatele
            require_once '../app/models/Database.php';
            require_once '../app/models/User.php';
            
            $db = (new Database())->getConnection();
            $userModel = new User($db);

            // Pokus o vytvoření nového uživatelského účtu
            if ($userModel->register($username, $email, $password, $firstName, $lastName, $phone, $licenceNumber)) {

                // Registrace proběhla úspěšně
                $this->addSuccessMessage('Registrace byla úspěšná. Nyní se můžete přihlásit.');
                header('Location: ' . BASE_URL . '/index.php?url=auth/login');
                exit;

            } else {

                // Registrace selhala, typicky z důvodu již existujícího e-mailu
                $this->addErrorMessage('Uživatel s tímto e-mailem již existuje.');
                header('Location: ' . BASE_URL . '/index.php?url=auth/register');
                exit;
            }
        }
    }

    // Zobrazení přihlašovacího formuláře
    public function login() {

        // Přihlášený uživatel je přesměrován na hlavní stránku
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/index.php');
        }

        // Načtení přihlašovacího pohledu
        require_once '../app/views/auth/login.php';
    }

    // Zpracování přihlášení uživatele
    public function authenticate() {

        // Přihlášení je možné pouze prostřednictvím POST požadavku
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Již přihlášený uživatel nemá přístup k přihlašovacímu formuláři
            if (isset($_SESSION['user_id'])) {
                header('Location: ' . BASE_URL . '/index.php');
            }

            // Načtení údajů z formuláře
            $email = htmlspecialchars($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            require_once '../app/models/Database.php';
            require_once '../app/models/User.php';
            
            $db = (new Database())->getConnection();
            $userModel = new User($db);

            // Vyhledání uživatele podle e-mailové adresy
            $user = $userModel->getByEmail($email);

            // Ověření existence uživatele a správnosti hesla pomocí hashované hodnoty uložené v databázi
            if ($user && password_verify($password, $user['password'])) {
                
                // Uložení základních informací o přihlášeném uživateli do session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['is_admin'] = $user['admin'];

                // Složení celého jména pro zobrazení v uživatelském rozhraní
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];

                $this->addSuccessMessage('Vítejte zpět, ' . $_SESSION['user_name'] . '!');
                header('Location: ' . BASE_URL . '/index.php');
                exit;
                
            } else {

                // Bezpečnostní opatření – uživateli není sděleno, zda byl chybný e-mail nebo heslo
                $this->addErrorMessage('Nesprávný e-mail nebo heslo.');
                header('Location: ' . BASE_URL . '/index.php?url=auth/login');
                exit;
            }
        }
    }

    // Odhlášení aktuálně přihlášeného uživatele
    public function logout() {

        // Odstranění uživatelských dat uložených v session
        unset($_SESSION['user_id']);
        unset($_SESSION['is_admin']);
        unset($_SESSION['user_name']);
        
        $this->addSuccessMessage('Byli jste úspěšně odhlášeni.');
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }

}