<?php

/**
 * VYSVĚTLENÍ - Front Controller:
 * Tento soubor představuje jediný vstupní bod do celé aplikace. 
 * Díky přepisu URL (v souboru .htaccess) sem směřují veškeré uživatelské požadavky.
 * index.php inicializuje základní systémové komponenty, nastartuje paměť relací, 
 * definuje globální konstanty a spustí router, který následně probudí aplikaci k životu.
 */

// Nastartování relací (Sessions). Musí být zavoláno před jakýmkoliv výstupem do prohlížeče.
// Umožňuje aplikaci pamatovat si přihlášeného uživatele a přenášet jednorázové Flash zprávy.
session_start();

/**
 * VYSVĚTLENÍ - Konfigurace chybového reportingu:
 * Následující konfigurace vynucuje kompletní výpis všech chyb, varování a upozornění (E_ALL).
 * Toto nastavení je klíčové pro lokální vývoj a ladění aplikace (XAMPP/WAMP).
 * U zkoušky je důležité zmínit, že v ostrém produkčním provozu se display_errors 
 * z bezpečnostních důvodů nastavuje na 0, aby útočník při chybě neodhalil interní strukturu kódu.
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/**
 * VYSVĚTLENÍ - Dynamická detekce základní cesty:
 * Pole $_SERVER['SCRIPT_NAME'] obsahuje relativní cestu k tomuto skriptu z pohledu webového serveru.
 * Funkce dirname() z ní extrahuje pouze název nadřazeného adresáře a str_replace() sjednotí 
 * lomítka ze systémových (Windows backslash \) na webová (forward slash /).
 * Výsledná globální konstanta BASE_URL zaručuje, že veškeré odkazy, CSS styly a obrázky v šablonách 
 * budou fungovat správně, ať už je projekt spuštěn na localhostu, nebo v podadresáři školního serveru.
 */
$baseDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
define('BASE_URL', $baseDir);

/**
 * JÁDRO ARCHITEKTURY (Routing):
 * Načtení souboru hlavní řídicí třídy App (Routeru), která implementuje Front Controller.
 * Po vytvoření instance '$app = new App()' se spustí její konstruktor, 
 * rozebere URL adresu a předá řízení konkrétnímu kontroleru a jeho metodě.
 */
require_once '../core/App.php';

// Inicializace aplikace a spuštění směrovacího procesu
$app = new App();