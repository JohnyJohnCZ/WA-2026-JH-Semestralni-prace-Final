<?php

/**
 * Třída User reprezentuje datový model pro správu uživatelských účtů.
 * Zajišťuje registraci, přihlašování, aktualizace profilů a správu hesel.
 * Bezpečnost dat je zajištěna asynchronním hašováním hesel a přípravou dotazů (PDO).
 */
class User {
    
    // Instance databázového ovladače PDO
    private PDO $db;

    /**
     * Konstruktor třídy – injektuje aktivní databázové spojení.
     */
    public function __construct(PDO $db) {
        $this->db = $db;    
    }

    /**
     * Registrace nového uživatelského účtu do systému.
     * @return bool True při úspěšné registraci, False pokud e-mail již existuje nebo zápis selhal
     */
    public function register(
        string $username, 
        string $email, 
        string $password, 
        string $firstName, 
        string $lastName, 
        string $phone,
        string $licenceNumber
    ): bool {
        // Kontrola jedinečnosti e-mailové adresy v systému
        if ($this->getByEmail($email)) {
            return false; // E-mailová adresa je již registrována jiným uživatelem
        }

        /**
         * VYSVĚTLENÍ - Kryptografické zabezpečení hesel:
         * Hesla uživatelů se z bezpečnostních důvodů nikdy nesmí ukládat v otevřené (plain-text) podobě.
         * Nativní funkce password_hash() s konstantou PASSWORD_DEFAULT aktuálně využívá silný
         * algoritmus bcrypt. Ten automaticky generuje náhodnou kryptografickou sůl (salt) pro každý hash,
         * což znemožňuje prolomení databáze pomocí tzv. duhových tabulek (Rainbow Tables).
         */
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // SQL dotaz pro vložení kompletních osobních a identifikačních údajů nového klienta
        $sql = "INSERT INTO users (username, email, password, first_name, last_name, phone, licence_number, admin) 
                VALUES (:username, :email, :password, :first_name, :last_name, :phone, :licence_number, :admin)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password' => $hashedPassword, 
            ':first_name' => $firstName,
            ':last_name' => $lastName,
            ':phone' => $phone,
            ':licence_number' => $licenceNumber,
            ':admin' => 0 // Nově registrovaný uživatel má defaultně nastavenou roli běžného klienta
        ]);
    }

    /**
     * Vyhledání uživatelského záznamu na základě e-mailu.
     * Klíčová metoda pro proces autentizace (přihlašování).
     */
    public function getByEmail(string $email) {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        
        // Vrací asociativní pole s daty uživatele, nebo false při neexistenci záznamu
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Vyhledání uživatelského záznamu na základě primárního klíče (ID).
     * Slouží pro plnění profilových formulářů a ověřování práv.
     */
    public function getById(int $id) {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Načtení všech registrovaných uživatelů seřazených abecedně podle příjmení.
     */
    public function getAll() {
        $sql = "SELECT * FROM users ORDER BY last_name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Samostatná aktualizace uživatelského hesla (např. při resetu nebo změně v profilu).
     */
    public function updatePassword(int $id, string $password) {
        // Opakované bezpečné zahešování nově zadaného hesla
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE users 
                SET password = :password
                WHERE id = :id";
                
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':password' => $hashedPassword
        ]);
    }

    /**
     * Aktualizace kompletních klientských dat v profilu.
     * @return bool True při úspěšném uložení, False v případě konfliktu unikátních dat
     */
    public function update(
        int $id,
        string $username, 
        string $email, 
        string $firstName, 
        string $lastName, 
        string $phone,
        string $licenceNumber,
        bool $isAdmin
    ) {
        /**
         * VYSVĚTLENÍ - Validace unikátnosti dat při aktualizaci:
         * Před změnou e-mailu systém ověří, zda nová adresa již nepatří někomu jinému.
         * Pokud metoda getByEmail() nalezne shodu, ale nalezené ID se neshoduje s ID aktuálně 
         * upravovaného uživatele ($emailConflict['id'] != $id), znamená to, že se uživatel 
         * pokouší zadat cizí registrovaný e-mail. V takovém případě metoda vrátí 'false'.
         */
        $emailConflict = $this->getByEmail($email);
        if ($emailConflict && $emailConflict['id'] != $id) {
            return false;
        }
        
        $sql = "UPDATE users 
                SET username = :username, 
                    email = :email, 
                    first_name = :first_name, 
                    last_name = :last_name,
                    phone = :phone,
                    licence_number = :licence_number,
                    admin = :admin
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        // Terární operátor zajišťuje typovou konverzi logické hodnoty boolean na databázový formát TINYINT (1/0)
        return $stmt->execute([
            ':id' => $id,
            ':username' => $username,
            ':email' => $email,
            ':first_name' => $firstName,
            ':last_name' => $lastName,
            ':phone' => $phone,
            ':licence_number' => $licenceNumber,
            ':admin' => $isAdmin ? 1 : 0
        ]);
    }

    /**
     * Trvalé smazání uživatelského účtu z databáze na základě jeho ID.
     */
    public function delete(int $id) {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([':id' => $id]);
    }
}