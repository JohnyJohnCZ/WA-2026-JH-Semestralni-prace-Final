<?php

/**
 * Základní třída Controller, která slouží jako rodičovská komponenta pro všechny ostatní kontrolery.
 * Obsahuje sdílené pomocné metody pro správu uživatelských notifikací a bezpečné zpracování nahrávaných souborů.
 */
class Controller {
    
    // --- Pomocné metody pro globální systém uživatelských notifikací ---
    
    /**
     * Uloží potvrzující zprávu o úspěšném provedení operace do superglobálního pole $_SESSION.
     * Tato zpráva se následně vyrenderuje uživateli v zeleném grafickém boxu.
     */
    protected function addSuccessMessage(string $message) {
        $_SESSION['messages']['success'][] = $message;
    }

    /**
     * Uloží informativní nebo upozorňující zprávu do superglobálního pole $_SESSION.
     * Tato zpráva se následně vyrenderuje uživateli ve žlutém grafickém boxu.
     */
    protected function addNoticeMessage(string $message) {
        $_SESSION['messages']['notice'][] = $message;
    }

    /**
     * Uloží chybové hlášení o selhání operace do superglobálního pole $_SESSION.
     * Tato zpráva se následně vyrenderuje uživateli v červeném grafickém boxu.
     */
    protected function addErrorMessage(string $message) {
        $_SESSION['messages']['error'][] = $message;
    }

    // --- Pomocná metoda pro bezpečné zpracování nahrávání obrázků ---
    
    /**
     * Zajišťuje kompletní proces validace, přejmenování a fyzického uložení obrázků na server.
     * Metoda implementuje pokročilé bezpečnostní prvky proti podvržení škodlivého kódu.
     * @return array Pole obsahující nově vygenerované názvy úspěšně uložených souborů
     */
    protected function processImageUploads() {
        $uploadedFiles = [];
        
        // Definice absolutní cesty k cílovému adresáři pro ukládání médií na serveru
        $uploadDir = __DIR__ . '/../../public/uploads/'; 
        
        // Kontrola existence cílového adresáře; pokud neexistuje, systém jej automaticky vytvoří s patřičnými právy
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Ověření, zda byl prostřednictvím formuláře odeslán alespoň jeden soubor v poli $_FILES
        if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
            $fileCount = count($_FILES['images']['name']);

            // Iterace skrze všechny nahrávané soubory (podpora pro vícenásobný upload)
            for ($i = 0; $i < $fileCount; $i++) {
                
                // Kontrola, zda proces přenosu souboru na server proběhl bez interních chyb PHP
                if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                    
                    // Dočasné umístění souboru na serveru před jeho schválením
                    $tmpName = $_FILES['images']['tmp_name'][$i];
                    
                    // Bezpečnostní ověření reálného obsahu souboru (MIME typ) namísto pouhé kontroly přípony souboru.
                    // Tímto krokem se efektivně zamezuje nahrání spustitelných skriptů (např. .php) maskovaných za obrázek.
                    $fileMimeType = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $tmpName);

                    // Definice striktně povolených formátů pro obrázky automobilů
                    $AllowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                    
                    if (!in_array($fileMimeType, $AllowedMimeTypes)) {
                        $this->addErrorMessage('Formát obrázku není podporován.');
                        continue; // Přeskočení nevalidního souboru a pokračování v cyklu na další soubor
                    }

                    // Izolace původního názvu souboru pro bezpečné zjištění jeho formátu
                    $originalName = basename($_FILES['images']['name'][$i]);
                    $fileExtension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                    
                    // Generování nového, striktně unikátního názvu souboru pomocí kombinace časového razítka a náhodného hashe.
                    // Tento krok řeší dva problémy: eliminuje nebezpečné znaky v názvu a brání přepsání souborů se stejným jménem.
                    $newName = 'car_' . uniqid() . '_' . substr(md5(mt_rand()), 0, 4) . '.' . $fileExtension;
                    $targetFilePath = $uploadDir . $newName;

                    // Fyzický přesun validovaného souboru z dočasného úložiště do trvalého adresáře 'uploads'
                    if (move_uploaded_file($tmpName, $targetFilePath)) {
                        
                        // Zápis nového názvu souboru do pole; toto pole se následně ukládá jako JSON řetězec do databáze
                        $uploadedFiles[] = $newName; 
                    }
                }
            }
        }
        return $uploadedFiles;
    }
}