<?php

/**
 * Třída Rental slouží jako datový model pro správu zápůjček a rezervací vozidel.
 * Zajišťuje CRUD operace nad tabulkou 'rentals' a zprostředkovává vazby
 * mezi automobily (cars) a jejich nájemci (users).
 */
class Rental {
    
    // Instance ovladače databázového připojení PDO
    private PDO $db;

    /**
     * Konstruktor třídy – injektuje sdílené databázové spojení.
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Vytvoření nového záznamu o pronájmu automobilu.
     * @param int $carId ID pronajímaného vozidla
     * @param int $userId ID zákazníka
     * @param DateTime $rentedFrom Objekt s datem začátku pronájmu
     * @param DateTime $rentedUntil Objekt s datem konce pronájmu
     * @return bool True při úspěšném vložení, False při selhání
     */
    public function create(
        int $carId,
        int $userId,
        DateTime $rentedFrom,
        DateTime $rentedUntil
    ): bool {
        $sql = "INSERT INTO rentals (car, user, rented_from, rented_until)
                VALUES (:car, :user, :rented_from, :rented_until)";
        
        $stmt = $this->db->prepare($sql);

        /**
         * VYSVĚTLENÍ - Práce s datovými typy:
         * Na úrovni PHP aplikace pracujeme s daty jako s plnohodnotnými objekty třídy DateTime.
         * To nám dává jistotu, že předaná data jsou validní. Relační databáze (MySQL) však
         * vyžaduje specifický textový formát. Proto při navazování parametrů do SQL dotazu
         * voláme metodu format('Y-m-d'), která objekt převede na standardizovaný řetězec (ROK-MĚSÍC-DEN).
         */
        return $stmt->execute([
            ':car' => $carId,
            ':user' => $userId,
            ':rented_from' => $rentedFrom->format('Y-m-d'),
            ':rented_until' => $rentedUntil->format('Y-m-d')
        ]);
    }

    /**
     * Načtení kompletního přehledu všech existujících zápůjček v systému.
     * Vhodné pro administrátorské rozhraní.
     */
    public function getAll() {
        // Dotaz využívá vícenásobné spojení tabulek (JOIN) pro agregaci jmen uživatelů a detailů o vozidlech
        $sql = "
            SELECT
                rentals.*,
                cars.model AS car_model,
                cars.spz AS car_spz,
                users.first_name as user_first_name,
                users.last_name as user_last_name
            FROM rentals
            JOIN users ON rentals.user = users.id
            JOIN cars ON rentals.car = cars.id
            ORDER BY id DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Výběr historie nebo aktuálních rezervací jednoho konkrétního uživatele.
     * @param int $userId Identifikátor klienta
     */
    public function getByUserId(int $userId) {
        $sql = "
            SELECT
                rentals.*,
                cars.model AS car_model,
                cars.spz AS car_spz,
                users.first_name as user_first_name,
                users.last_name as user_last_name
            FROM rentals
            JOIN users ON rentals.user = users.id
            JOIN cars ON rentals.car = cars.id
            WHERE user = :user
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Vyhledání všech rezervačních termínů svázaných s jedním konkrétním automobilem.
     * @param int $carId Identifikátor vozidla
     */
    public function getByCarId(int $carId) {
        $sql = "
            SELECT
                rentals.*,
                cars.model AS car_model,
                cars.spz AS car_spz,
                users.first_name as user_first_name,
                users.last_name as user_last_name
            FROM rentals
            JOIN users ON rentals.user = users.id
            JOIN cars ON rentals.car = cars.id
            WHERE car = :car
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':car' => $carId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Načtení detailních informací o jedné specifické rezervaci podle jejího ID.
     */
    public function getById(int $id) {
        $sql = "
            SELECT 
                rentals.*,
                cars.model AS car_model,
                cars.spz AS car_spz,
                users.first_name as user_first_name,
                users.last_name as user_last_name
            FROM rentals
            JOIN users ON rentals.user = users.id
            JOIN cars ON rentals.car = cars.id
            WHERE rentals.id = :id
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        // Využívá se fetch(), protože dotaz vrací nanejvýš jeden konkrétní řádek z databáze
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Aktualizace časového rozsahu nebo přiřazených entit u stávající rezervace.
     */
    public function update(
        int $id,
        int $carId,
        int $userId,
        DateTime $rentedFrom,
        DateTime $rentedUntil
    ) {
        $sql = "UPDATE rentals 
                SET car = :car, 
                    user = :user, 
                    rented_from = :rented_from, 
                    rented_until = :rented_until
                WHERE id = :id";
                
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':car' => $carId,
            ':user' => $userId,
            ':rented_from' => $rentedFrom->format('Y-m-d'),
            ':rented_until' => $rentedUntil->format('Y-m-d')
        ]);
    }

    /**
     * Trvalé odstranění (storno) záznamu rezervace z databáze na základě jejího ID.
     */
    public function delete(int $id) {
        $sql = "DELETE FROM rentals WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([':id' => $id]);
    }
}