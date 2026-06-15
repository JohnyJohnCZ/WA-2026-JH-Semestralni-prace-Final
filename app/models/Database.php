<?php

/**
 * Třída Database zajišťuje konfiguraci a vytvoření stabilního připojení k databázovému serveru.
 * Využívá moderní a bezpečné rozhraní PDO (PHP Data Objects).
 */
class Database {
    // Konfigurační parametry pro připojení k databázovému serveru
    private $host = "localhost";
    private $db_name = "wa_2026_jh_semestralni-prace";
    private $username = "root";
    private $password = "";
    
    // Veřejná vlastnost nesoucí aktivní instanci databázového připojení
    public $conn;

    /**
     * Vytvoří a vrátí objekt připojení k databázi.
     * @return PDO|null Instance třídy PDO při úspěchu, nebo null při selhání
     */
    public function getConnection() {
        
        // Inicializační reset vlastnosti na hodnotu null před každým novým pokusem o připojení,
        // čímž se zajistí čistý stav před vstupem do bloku try-catch.
        $this->conn = null;
        
        try {
            /**
             * VYSVĚTLENÍ - Konstruktor PDO):
             * Vytváří se nová instance vestavěné PHP třídy PDO. 
             * Prvním parametrem je tzv. DSN (Data Source Name), který specifikuje databázový ovladač (mysql),
             * adresu serveru (host) a název schématu (dbname). 
             * Následuje uživatelské jméno a přístupové heslo.
             */
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            
            /**
             * Nastavení chování při chybách – ATTR_ERRMODE se přepne na ERRMODE_EXCEPTION.
             * To znamená, že jakákoliv syntaktická nebo strukturální chyba v SQL dotazech
             * kdekoli v aplikaci nevyvolá pouze tiché selhání, ale vyhodí objektovou výjimku (PDOException),
             * kterou můžeme v modelech zachytávat pomocí bloků try-catch.
             */
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch (PDOException $exception) {
            // V případě selhání (např. špatné heslo nebo vypnutý SQL server) se zachytí výjimka
            // a vypíše se systémové hlášení o chybě.
            echo "Chyba připojení: " . $exception->getMessage();
        }
        
        // Návrat objektu reprezentujícího aktivní spojení s databází
        return $this->conn;
    }
}