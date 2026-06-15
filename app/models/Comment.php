<?php

/**
 * Třída Comment slouží jako datový model pro správu uživatelských komentářů a recenzí.
 * Zajišťuje bezpečné SQL dotazy nad tabulkou 'comments' pomocí knihovny PDO.
 * Logika modelu propojuje komentáře s tabulkami uživatelů a pronájmů.
 */
class Comment {
    
    // Instance databázového rozhraní PDO
    private PDO $db;

    /**
     * Konstruktor třídy – zajišťuje závislost na databázovém připojení.
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Načtení všech schválených komentářů vztahujících se ke konkrétnímu automobilu.
     * @param int $carId Identifikátor vozidla
     * @return array Výsledný dataset propojených tabulek
     */
    public function getByCar(int $carId) {
        /**
         * VYSVĚTLENÍ - Relační propojení tabulek:
         * Samotná tabulka 'comments' neobsahuje přímou vazbu na auto ani na uživatele. 
         * Obsahuje pouze cizí klíč 'relevant_rental' (ID zápůjčky). 
         * Pomocí prvního JOINu se propojíme na tabulku 'rentals', abychom zjistili, ke kterému autu se zápůjčka vázala.
         * Pomocí druhého JOINu se z tabulky 'rentals' propojíme na tabulku 'users', abychom získali 
         * reálné jméno a příjmení autora komentáře.
         */
        $sql = "
            SELECT
                comments.*,
                rentals.user,
                rentals.rented_from,
                rentals.rented_until,
                users.first_name as user_first_name,
                users.last_name as user_last_name
            FROM comments
            JOIN rentals ON comments.relevant_rental = rentals.id
            JOIN users ON rentals.user = users.id
            WHERE car = :car
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':car' => $carId]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Výběr jednoho specifického komentáře na základě jeho ID.
     * Používá se pro editační účely a ověření oprávnění.
     */
    public function getById(int $id) {
        // Dotaz rozšiřuje předchozí logiku o dodatečný JOIN na tabulku 'cars' pro získání názvu modelu vozu
        $sql = "
            SELECT
                comments.*,
                rentals.user,
                rentals.rented_from,
                rentals.rented_until,
                users.first_name as user_first_name,
                users.last_name as user_last_name,
                users.id as user_id,
                cars.model as car_model
            FROM comments
            JOIN rentals ON comments.relevant_rental = rentals.id
            JOIN users ON rentals.user = users.id
            JOIN cars ON rentals.car = cars.id
            WHERE comments.id = :id
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        // Vrací asociativní pole jednoho konkrétního záznamu
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Vložení nového komentáře (hodnocení) do databáze.
     * @return bool Stav úspěšnosti provedení SQL dotazu
     */
    public function create(
        int $rentalId,
        string $contents,
    ): bool {
        $sql = "INSERT INTO comments (relevant_rental, contents)
                VALUES (:relevant_rental, :contents)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':relevant_rental' => $rentalId,
            ':contents' => $contents
        ]);
    }

    /**
     * Aktualizace textového obsahu stávajícího komentáře.
     */
    public function update(
        int $id,
        string $contents
    ) {
        $sql = "UPDATE comments 
                SET contents = :contents
                WHERE id = :id";
                
        $stmt = $this->db->prepare($sql);

        // Navázání identifikátoru a nového obsahu na zástupné symboly
        return $stmt->execute([
            ':id' => $id,
            ':contents' => $contents
        ]);
    }

    /**
     * Odstranění komentáře z databáze na základě jeho primárního klíče (ID).
     */
    public function delete(int $id) {
        $sql = "DELETE FROM comments WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        // Zachycení případných neočekávaných databázových výjimek pro udržení stability běhu skriptu
        try {
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}