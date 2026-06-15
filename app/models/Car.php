<?php

/**
 * Třída Car reprezentuje datový model pro automobily.
 * Zajišťuje veškerou přímou komunikaci s databází (CRUD operace a filtrování dostupnosti).
 * Využívá knihovnu PDO pro bezpečné provádění databázových dotazů.
 */
class Car {
    
    // Zapouzdřená instance databázového ovladače PDO
    private PDO $db;

    /**
     * Konstruktor třídy – injektuje aktivní připojení k databázi.
     */
    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Vytvoření nového záznamu automobilu v databázi.
     * @return bool True při úspěšném zápisu, False při selhání
     */
    public function create(
        string $model,
        string $spz,
        int $year,
        float $price,
        int $category,
        string $description,
        array $images,
        int $userId
    ): bool {
        // SQL dotaz využívající pojmenované zástupné symboly (placeholders) pro bezpečné vkládání dat
        $sql = "INSERT INTO cars (model, spz, year, price, category, description, images, created_by, updated_by)
                VALUES (:model, :spz, :year, :price, :category, :description, :images, :created_by, :updated_by)";
        
        // Příprava dotazu (Prepared Statement) – klíčový prvek ochrany proti SQL Injection útokům
        $stmt = $this->db->prepare($sql);

        // Navázání reálných hodnot na zástupné symboly a spuštění dotazu
        return $stmt->execute([
            ':model' => $model,
            ':spz' => $spz,
            ':year' => $year,
            ':price' => $price,
            ':category' => $category,
            ':description' => $description,
            // Pole názvů obrázků se do textového sloupce DB ukládá serializované ve formátu JSON
            ':images' => json_encode($images),
            ':created_by' => $userId,
            ':updated_by' => $userId
        ]);
    }

    /**
     * Načtení kompletního seznamu vozidel včetně názvu jejich kategorie.
     * Využívá spojení tabulek (JOIN).
     */
    public function getAll() {
        $sql = "
            SELECT
                cars.*,
                categories.name AS category_name
            FROM cars
            JOIN categories ON cars.category = categories.id
            ORDER BY id DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        
        // Vrací vícerozměrné pole jako seznam asociativních polí reprezentujících jednotlivé řádky
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Vyhledání informací o jednom konkrétním vozidle na základě jeho ID.
     */
    public function getById(int $id) {
        $sql = "
            SELECT
                cars.*,
                categories.name AS category_name
            FROM cars
            JOIN categories ON cars.category = categories.id
            WHERE cars.id = :id
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        
        // Využívá se fetch() namísto fetchAll(), protože výstupem je pouze jeden řádek dat,
        // případně hodnota Boolean (false), pokud záznam s daným ID neexistuje.
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Komplexní dotaz pro vyhledání všech vozidel v dané kategorii, která jsou volná v zadaném časovém rozmezí.
     */
    public function getAvailable(DateTime $startDate, DateTime $endDate, int $category) {
        /**
         * VYSVĚTLENÍ LOGIKY:
         * Poddotaz (Subquery) vybere ID všech aut z tabulky 'rentals', u kterých dochází k časovému překryvu.
         * Časový překryv nastává, pokud začátek stávající zápůjčky je dříve než požadovaný konec nového termínu
         * A ZÁROVEŇ konec stávající zápůjčky je později než požadovaný začátek nového termínu.
         * Hlavní dotaz pak pomocí 'NOT IN' vybere pouze ta auta, která v tomto konfliktním poddotazu nefigurují.
         */
        $sql = "
            SELECT
                cars.*,
                categories.name AS category_name
            FROM cars
            JOIN categories ON cars.category = categories.id
            WHERE 
                cars.id NOT IN (
                    SELECT car
                    FROM rentals
                    WHERE rented_from < :end_date
                        AND rented_until > :start_date
                )
                AND category = :category
            ORDER BY id DESC
        ";
        $stmt = $this->db->prepare($sql);

        // Formátování objektů DateTime na textový standard databáze MySQL (Y-m-d)
        $stmt->execute([
            ':start_date' => $startDate->format('Y-m-d'),
            ':end_date' => $endDate->format('Y-m-d'),
            ':category' => $category
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Kontrola, zda konkrétní vozidlo nemá v zadaném rozmezí žádnou kolidující rezervaci.
     * Používá se jako poslední pojistka před zápisem nové rezervace.
     * @return bool True, pokud je auto zcela volné, jinak False
     */
    public function isAvailable(int $carId, DateTime $startDate, DateTime $endDate) {
        $sql = "
            SELECT COUNT(*) as collisions
            FROM rentals
            WHERE car = :car_id
                AND rented_from < :end_date
                AND rented_until > :start_date
        ";
        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':car_id' => $carId,
            ':start_date' => $startDate->format('Y-m-d'),
            ':end_date' => $endDate->format('Y-m-d')
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // Pokud je počet kolizí roven 0, auto je dostupné ke schválení rezervace
        return $result['collisions'] == 0;
    }

    /**
     * Aktualizace stávajících dat automobilu podle jeho primárního klíče (ID).
     */
    public function update(
        int $id,
        string $model,
        string $spz,
        int $year,
        float $price,
        int $category,
        string $description,
        array $images,
        int $userId
    ) {
        $sql = "UPDATE cars 
                SET model = :model, 
                    spz = :spz, 
                    year = :year, 
                    price = :price, 
                    category = :category, 
                    description = :description, 
                    images = :images, 
                    updated_by = :updated_by
                WHERE id = :id";
                
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':model' => $model,
            ':spz' => $spz,
            ':year' => $year,
            ':price' => $price,
            ':category' => $category,
            ':description' => $description,
            ':images' => json_encode($images),
            ':updated_by' => $userId
        ]);
    }

    /**
     * Trvalé odstranění záznamu automobilu z databáze na základě jeho ID.
     */
    public function delete(int $id) {
        $sql = "DELETE FROM cars WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        
        return $stmt->execute([':id' => $id]);
    }
}