<?php

/**
 * Třída Category reprezentuje datový model pro kategorie automobilů.
 * Zajišťuje CRUD operace nad tabulkou 'categories' v databázi.
 * Komunikace probíhá bezpečně pomocí Prepared Statements skrze ovladač PDO.
 */
class Category {
    
    // Instance databázového připojení PDO
    private PDO $db;

    /**
     * Konstruktor třídy – injektuje aktivní databázové připojení.
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Načtení všech dostupných kategorií seřazených abecedně podle názvu.
     * @return array Pole asociativních polí s daty kategorií
     */
    public function getAll() {
        // Příprava a exekuce SQL dotazu SELECT s řazením ASC (vzestupně)
        $stmt = $this->db->prepare("SELECT * FROM categories ORDER BY name ASC");
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Vyhledání konkrétní kategorie na základě jejího unikátního ID.
     */
    public function getById(int $id) {
        $sql = "SELECT * FROM categories WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        // Vrací jeden řádek jako asociativní pole, nebo false při neúspěchu
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Trvalé smazání kategorie z databáze na základě předaného ID.
     * Implementuje ochranný mechanismus proti pádu aplikace při integritním omezení.
     * @return bool True při úspěšném smazání, False při chybě (např. kvůli cizím klíčům)
     */
    public function delete(int $id) {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        /**
         * VYSVĚTLENÍ - Ochrana databázové integrity:
         * Pokud se uživatel pokusí smazat kategorii, ke které je v databázi stále přiřazeno
         * alespoň jedno auto, databázový stroj (např. MySQL pod InnoDB) operaci zablokuje,
         * protože by vznikly neplatné cizí klíče (Foreign Key Constraint Violation).
         * Blok try-catch tuto výjimku (PDOException) zachytí. Aplikace díky tomu neskončí
         * kritickou chybou 500, ale metoda pouze vrátí 'false', na což pak kontroler
         * zareaguje zobrazením srozumitelné červené hlášky pro uživatele.
         */
        try {
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Aktualizace názvu existující kategorie identifikované pomocí jejího ID.
     */
    public function update(
        int $id,
        string $name
    ) {
        $sql = "UPDATE categories 
                SET name = :name
                WHERE id = :id";
                
        $stmt = $this->db->prepare($sql);

        // Mapování parametrů na zástupné symboly a vykonání SQL dotazu UPDATE
        return $stmt->execute([
            ':id' => $id,
            ':name' => $name
        ]);
    }

    /**
     * Vytvoření a vložení nové kategorie do databáze.
     */
    public function create(string $name) {
        $sql = "INSERT INTO categories (name)
                VALUES (:name)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $name
        ]);
    }
}