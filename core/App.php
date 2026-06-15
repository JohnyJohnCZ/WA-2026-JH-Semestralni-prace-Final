<?php

/**
 * Třída App – Hlavní směrovač (Router) aplikace.
 * * VYSVĚTLENÍ - Architektonický vzor:
 * Tato třída implementuje návrhový vzor "Front Controller". Funguje jako jediný 
 * vstupní bod aplikace (přes index.php), který analyzuje HTTP požadavek, 
 * rozkládá URL adresu a na základě toho dynamicky inicializuje příslušný 
 * kontroler a spouští jeho metodu. Zajišťuje tak čisté mapování URL na kód.
 */
class App {
    
    /** @var string Výchozí kontroler, pokud není v URL specifikován */
    protected $controller = 'CarController';
    
    /** @var string Výchozí metoda kontroleru (zpravidla výchozí přehled/katalog) */
    protected $method = 'index';
    
    /** @var array Pole zachycených dynamických parametrů z URL adresy (např. ID entity) */
    protected $params = [];

    /**
     * Konstruktor třídy – zajišťuje samotný proces směrování (routing).
     */
    public function __construct() {
        // Volání interní metody pro transformaci URL řetězce na zpracovatelné pole
        $url = $this->parseUrl();

        // Cesta k adresáři, kde jsou uloženy všechny kontrolery aplikace
        $controllersPath = '../app/controllers/';

        /**
         * KROK 1: DETEKCE A INSTANCIACE KONTROLERU
         * Kontroluje se, zda je v poli $url[0] definován požadavek na kontroler a zda existuje fyzický soubor.
         * Funkce ucfirst() zajišťuje převod prvního písmene na velké (konvence pojmenování tříd, např. 'car' -> 'CarController').
         */
        if (isset($url[0]) && file_exists($controllersPath . ucfirst($url[0]) . 'Controller.php')) {
            $this->controller = ucfirst($url[0]) . 'Controller';
            // Odstranění indexu z pole, aby v něm později zbyly pouze čisté parametry
            unset($url[0]); 
        }

        // Fyzické načtení souboru třídy kontroleru do paměti skriptu
        require_once $controllersPath . $this->controller . '.php';
        
        // Dynamická instanciace – vytvoří se objekt třídy, jejíž název je uložen v řetězci $this->controller
        $this->controller = new $this->controller;

        /**
         * KROK 2: DETEKCE METODY (AKCE)
         * Kontroluje se, zda pole obsahuje index $url[1] (název akce, např. 'edit', 'delete').
         * Funkce method_exists() ověřuje, zda nově vytvořený objekt kontroleru skutečně tuto metodu obsahuje.
         */
        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]); // Odstranění indexu z pole
            }
        }

        /**
         * KROK 3: EXTRAKCE PARAMETRŮ
         * Pokud po odstranění kontroleru a metody v poli $url ještě něco zbylo, jedná se o parametry (např. ID auta).
         * Funkce array_values() reindexuje pole od nuly, což je nutné pro správné předání do finální funkce.
         */
        $this->params = $url ? array_values($url) : [];

        /**
         * FINÁLNÍ SPUŠTĚNÍ (Dispatching)
         * VYSVĚTLENÍ - Reflexe a dynamické volání:
         * Vestavěná PHP funkce call_user_func_array() je klíčem k flexibilitě celého MVC. 
         * Prvním parametrem je pole [instance_objektu, "název_metody"], druhým parametrem je pole hodnot.
         * Funkce vezme prvky z pole $this->params a předá je metodě jako samostatné argumenty.
         * Např. volání: $carController->show($id);
         */
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    /**
     * Pomocná metoda pro sanitaci a parsování URL adresy.
     * * VYSVĚTLENÍ - Bezpečnost a zpracování vstupu:
     * Metoda zpracovává surovou URL předanou serverem přes rewrite engine (soubor .htaccess do $_GET['url']).
     * 1. rtrim($url, '/') – odstraní koncová lomítka, čímž předchází vzniku prázdných prvků v poli.
     * 2. filter_var(..., FILTER_SANITIZE_URL) – odstraní z URL nelegální znaky, což je základní obranný prvek.
     * 3. explode('/', ...) – rozseká vyčištěný řetězec podle lomítek na pole podsložek.
     * * @return array Zpracované segmenty URL adresy
     */
    public function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}