<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use InvalidArgumentException;
use PDO;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Throwable;

final class ProductImportService
{
    public const MODE_MERGE = 'merge';
    public const MODE_REPLACE = 'replace';

    private const LEGACY_HEADERS = [
        'artikelnummer', 'produkt', 'einheit', 'preis', 'kategorien', 'bemerkung',
    ];
    private const CATALOG_HEADERS = [
        'sku', 'name', 'kategorie', 'unterkategorie', 'preis', 'einheit',
        'eigenschaften', 'herkunft', 'allergene', 'spuren', 'generelle informationen', 'image',
    ];

    public function __construct(
        private readonly PDO $pdo,
        private readonly ProductRepository $productRepository,
        private readonly CategoryRepository $categoryRepository,
    ) {
    }

    public function read(string $filePath, bool $swapAllergenColumns = false): array
    {
        $reader = IOFactory::createReader('Xlsx');
        $spreadsheet = $reader->load($filePath);

        try {
            $sheet = $spreadsheet->getSheetByName('Artikel') ?? $spreadsheet->getActiveSheet();
            $columns = [];
            $errors = [];
            $lastColumn = Coordinate::columnIndexFromString($sheet->getHighestDataColumn(1));
            for ($i = 1; $i <= $lastColumn; $i++) {
                $column = Coordinate::stringFromColumnIndex($i);
                $header = $this->lower((string) $sheet->getCell($column . '1')->getValue());
                if ($header === '') {
                    continue;
                }
                if (isset($columns[$header])) {
                    $errors[] = 'Spaltenname "' . $header . '" kommt mehrfach vor.';
                }
                $columns[$header] = $column;
            }

            $catalog = isset($columns['sku']) || isset($columns['unterkategorie']);
            foreach ($catalog ? self::CATALOG_HEADERS : self::LEGACY_HEADERS as $required) {
                if (!isset($columns[$required])) {
                    $errors[] = 'Spalte "' . $required . '" fehlt.';
                }
            }
            if ($errors !== []) {
                return ['rows' => [], 'errors' => $errors];
            }

            $rows = [];
            $seen = [];
            $lastRow = $sheet->getHighestDataRow();
            $headers = $catalog ? self::CATALOG_HEADERS : self::LEGACY_HEADERS;

            for ($row = 2; $row <= $lastRow; $row++) {
                $input = [];
                $rowErrors = [];
                foreach ($headers as $header) {
                    $cell = $sheet->getCell($columns[$header] . $row);
                    if ($cell->getDataType() === DataType::TYPE_FORMULA) {
                        $rowErrors[] = 'Spalte "' . $header . '": bitte einen festen Wert statt einer Formel verwenden.';
                        continue;
                    }

                    $value = $cell->getValue();
                    if (($header === 'sku' || $header === 'artikelnummer') && is_numeric($value)
                        && !is_string($value) && $value >= 0 && $value <= 999999999999999
                        && floor((float) $value) === (float) $value) {
                        // Keep explicit Excel zero-padding; avoid scientific notation for a SKU.
                        $formatted = $cell->getFormattedValue();
                        $value = ctype_digit($formatted) ? $formatted : sprintf('%.0f', $value);
                    }
                    $input[$header] = trim((string) $value);
                }

                if ($rowErrors === [] && count(array_filter($input, static fn ($v) => $v !== '')) === 0) {
                    continue;
                }

                $article = $input[$catalog ? 'sku' : 'artikelnummer'] ?? '';
                $name = $input[$catalog ? 'name' : 'produkt'] ?? '';
                $unit = $input['einheit'] ?? '';
                $priceInput = $input['preis'] ?? '';
                $dailyPrice = $catalog && $this->lower($priceInput) === 'tagespreis';
                $price = $this->normalizePrice($priceInput);
                $remark = $input['bemerkung'] ?? '';
                $details = null;

                if ($catalog) {
                    $category = match ($input['kategorie'] ?? '') {
                        'Gmüse' => 'Gemüse',
                        'Füchte' => 'Früchte',
                        default => $input['kategorie'] ?? '',
                    };
                    $categories = $this->parseCategories($category);
                    $details = [
                        'category' => $category,
                        'subcategory' => $input['unterkategorie'] ?? '',
                        'properties' => $input['eigenschaften'] ?? '',
                        'origin' => $input['herkunft'] ?? '',
                        'allergens' => $input[$swapAllergenColumns ? 'spuren' : 'allergene'] ?? '',
                        'traces' => $input[$swapAllergenColumns ? 'allergene' : 'spuren'] ?? '',
                        'information' => $input['generelle informationen'] ?? '',
                        'image_url' => $input['image'] ?? '',
                    ];
                    foreach ($details as $value) {
                        if (mb_strlen($value) > 2000) {
                            $rowErrors[] = 'Ein Katalogfeld überschreitet 2’000 Zeichen.';
                            break;
                        }
                    }
                } else {
                    $categories = $this->parseCategories($input['kategorien'] ?? '');
                }

                if ($article === '' || mb_strlen($article) > 100) {
                    $rowErrors[] = 'Artikelnummer fehlt oder ist länger als 100 Zeichen.';
                } elseif (isset($seen[$this->lower($article)])) {
                    $rowErrors[] = 'Artikelnummer kommt mehrfach in der Datei vor.';
                } else {
                    $seen[$this->lower($article)] = true;
                }
                if ($name === '' || mb_strlen($name) > 200) {
                    $rowErrors[] = 'Produktname fehlt oder ist länger als 200 Zeichen.';
                }
                if (mb_strlen($unit) > 50) {
                    $rowErrors[] = 'Einheit ist länger als 50 Zeichen.';
                }
                if ($price === null) {
                    $rowErrors[] = $dailyPrice
                        ? 'Tagespreis: Bitte in Excel einen festen Preis eintragen.'
                        : 'Preis fehlt oder ist ungültig.';
                }
                foreach ($categories as $category) {
                    if (mb_strlen($category) > 100) {
                        $rowErrors[] = 'Kategorie "' . $category . '" ist länger als 100 Zeichen.';
                    }
                }

                $rows[] = [
                    'row' => $row,
                    'article_number' => $article,
                    'name' => $name,
                    'unit' => $unit,
                    'price' => $price,
                    'price_input' => $priceInput,
                    'remark' => $remark,
                    'categories' => $categories,
                    'catalog_details' => $details,
                    'errors' => $rowErrors,
                ];
            }

            return [
                'rows' => $rows,
                'errors' => [],
                'catalog' => $catalog,
                'swapped' => $catalog && $swapAllergenColumns,
            ];
        } finally {
            $spreadsheet->disconnectWorksheets();
        }
    }

    public function import(array $rows, string $mode): array
    {
        if (!in_array($mode, [self::MODE_MERGE, self::MODE_REPLACE], true)) {
            throw new InvalidArgumentException('Ungültiger Importmodus.');
        }
        if ($this->pdo->inTransaction() || $rows === []) {
            throw new \LogicException('Der Import benötigt nichtleere Daten und eine eigene Transaktion.');
        }
        foreach ($rows as $row) {
            if ($row['errors'] !== [] || !is_string($row['price'] ?? null)
                || $this->normalizePrice($row['price']) === null) {
                throw new \LogicException('Ein Import mit fehlerhaften Zeilen ist nicht erlaubt.');
            }
        }

        $this->pdo->beginTransaction();
        try {
            $created = 0;
            $updated = 0;
            $deleted = $mode === self::MODE_REPLACE ? $this->productRepository->deleteAll() : 0;
            $categoryCache = [];

            foreach ($rows as $row) {
                $categoryIds = [];
                foreach ($row['categories'] as $category) {
                    $categoryIds[] = $categoryCache[$category] ??=
                        $this->categoryRepository->findOrCreateId($category);
                }

                $article = $row['article_number'];
                $existing = $mode === self::MODE_MERGE
                    ? $this->productRepository->findByArticleNumber($article)
                    : null;
                $unit = $row['unit'] !== '' ? $row['unit'] : null;
                $remark = $row['catalog_details'] !== null
                    ? ($existing['remark'] ?? null)
                    : ($row['remark'] !== '' ? $row['remark'] : null);

                if ($existing === null) {
                    $id = $this->productRepository->create(
                        $row['name'], $unit, $row['price'], $remark, $categoryIds, $article,
                    );
                    $created++;
                } else {
                    $id = (int) $existing['id'];
                    $this->productRepository->update(
                        $id, $row['name'], $unit, $row['price'], $remark, $categoryIds, $article,
                    );
                    $updated++;
                }

                if ($row['catalog_details'] !== null) {
                    $this->productRepository->updateCatalogDetails($id, $row['catalog_details']);
                }
            }

            $this->pdo->commit();

            return ['created' => $created, 'updated' => $updated, 'deleted' => $deleted];
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    private function lower(string $value): string
    {
        return mb_strtolower(trim($value), 'UTF-8');
    }

    private function normalizePrice(string $price): ?string
    {
        $price = str_replace(',', '.', $price);
        if (preg_match('/^(\d+)(?:\.(\d{1,2}))?$/D', $price, $parts) !== 1) {
            return null;
        }
        $whole = ltrim($parts[1], '0') ?: '0';
        if (strlen($whole) > 8) {
            return null;
        }
        return $whole . '.' . str_pad($parts[2] ?? '', 2, '0');
    }

    private function parseCategories(string $value): array
    {
        $categories = [];
        foreach (explode(';', $value) as $part) {
            $part = trim($part);
            if ($part !== '') {
                $categories[$this->lower($part)] ??= $part;
            }
        }
        return array_values($categories);
    }
}
