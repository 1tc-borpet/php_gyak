<?php
// Simple script to convert HTML to DOCX format
// First, install phpoffice/phpword via composer

require_once 'vendor/autoload.php';

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Shared\Inches;
use PhpOffice\PhpWord\Shared\RGBColor;

$phpWord = new PhpWord();

// Set document properties
$properties = $phpWord->getDocInfo();
$properties->setCreator('Event Registration Project');
$properties->setTitle('Event Registration Dokumentáció');
$properties->setSubject('Teljes Projektdokumentáció');
$properties->setKeywords('Event Registration, Laravel, Dokumentáció');
$properties->setCategory('Dokumentáció');

// Add default font
$phpWord->setDefaultFontName('Calibri');
$phpWord->setDefaultFontSize(11);

$section = $phpWord->addSection();

// Title
$section->addTitle('📋 Event Registration Projekt');
$section->addText('Teljes Projektdokumentáció', array('bold' => true, 'size' => 18, 'color' => '7F8C8D'));
$section->addTextBlock('', 1);

// Document Info
$table = $section->addTable(array('borderSize' => 6, 'borderColor' => 'CCCCCC'));
$table->addRow();
$table->addCell(2000)->addText('Dokumentum verziója:', array('bold' => true));
$table->addCell(4000)->addText('1.0');
$table->addRow();
$table->addCell(2000)->addText('Készítés dátuma:', array('bold' => true));
$table->addCell(4000)->addText('2026. január 26.');
$table->addRow();
$table->addCell(2000)->addText('Projekt típusa:', array('bold' => true));
$table->addCell(4000)->addText('Laravel webalkalmazás');
$table->addRow();
$table->addCell(2000)->addText('Státusz:', array('bold' => true));
$table->addCell(4000)->addText('Fejlesztésben');

// Add page break
$section->addPageBreak();

// 1. Projekt Áttekintése
$section->addTitle('1. Projekt Áttekintése', 1);
$section->addText('Az Event Registration egy modern, Laravel 12-re alapuló webalkalmazás, amely lehetővé teszi a felhasználók számára az események megtekintését és regisztrációt. A projekt teljes körű eseménykereté és felhasználókezelést nyújt.');

$section->addTitle('1.1 Projekt Céljai', 2);
$section->addListItem('Felhasználó-barát eseményrésztvételi platform biztosítása', 0);
$section->addListItem('Eseményadatbázis kezelése adminisztrátorok számára', 0);
$section->addListItem('Felhasználói regisztráció és hitelesítés', 0);
$section->addListItem('Események között könnyű navigáció', 0);
$section->addListItem('Felhasználói regisztrációk nyomon követése', 0);

$section->addPageBreak();

// 2. Technológiai Stack
$section->addTitle('2. Technológiai Stack', 1);

$section->addTitle('2.1 Backend', 2);
$table = $section->addTable(array('borderSize' => 6, 'borderColor' => '3498DB'));
$table->addRow();
$cell = $table->addCell(1500);
$cell->addText('Technológia', array('bold' => true, 'color' => 'FFFFFF'));
$cell->shading = array('fill' => '3498DB');

$cell = $table->addCell(1500);
$cell->addText('Verzió', array('bold' => true, 'color' => 'FFFFFF'));
$cell->shading = array('fill' => '3498DB');

$cell = $table->addCell(3000);
$cell->addText('Funkció', array('bold' => true, 'color' => 'FFFFFF'));
$cell->shading = array('fill' => '3498DB');

$backends = array(
    array('PHP', '8.2.12', 'Szerver oldali programozási nyelv'),
    array('Laravel Framework', '12.46.0', 'Web alkalmazási keretrendszer'),
    array('MySQL', '5.7+', 'Relációs adatbázis'),
    array('Laravel Sanctum', '4.2.2', 'API hitelesítés'),
    array('Laravel Breeze', '2.3.8', 'Hitelesítési sablonok'),
);

foreach ($backends as $backend) {
    $row = $table->addRow();
    $row->addCell(1500)->addText($backend[0]);
    $row->addCell(1500)->addText($backend[1]);
    $row->addCell(3000)->addText($backend[2]);
}

// Save the document
$filename = 'EVENT_REGISTRATION_DOKUMENTACIO.docx';
$writer = IOFactory::createWriter($phpWord, 'Word2007');
$writer->save($filename);

echo "✓ Word dokumentum sikeresen létrehozva: " . $filename;
?>
