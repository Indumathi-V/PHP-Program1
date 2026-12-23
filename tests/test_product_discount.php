<?php
/**
 * Lightweight CLI tests for the Product Discount Calculator.
 * Run from the repository root: php tests/test_product_discount.php
 */

$projectRoot = dirname(__DIR__);
$indexHtml = file_get_contents($projectRoot . '/index.html');
$phpFile = $projectRoot . '/display_discount.php';

function failTest(string $message): void
{
    fwrite(STDERR, "FAIL: {$message}\n");
    exit(1);
}

function assertTrue(bool $condition, string $message): void
{
    if (!$condition) {
        failTest($message);
    }
}

function extractSpan(string $html, string $label): string
{
    $pattern = '/' . preg_quote($label, '/') . ':?<\/label>\s*<span>(.*?)<\/span>/is';
    if (!preg_match($pattern, $html, $matches)) {
        failTest("Could not find the output field '{$label}'.");
    }
    return trim(strip_tags($matches[1]));
}

function numericValue(string $value): float
{
    $clean = str_replace([',', '$', '₹', '€', '£', '%', ' '], '', $value);
    if (!is_numeric($clean)) {
        failTest("Expected a formatted numeric value, received '{$value}'.");
    }
    return (float) $clean;
}

function assertMoney(string $actual, float $expected, string $field): void
{
    assertTrue(
        preg_match('/^-?\d{1,3}(?:,\d{3})*\.\d{2}$/', str_replace(['$', '₹', '€', '£'], '', $actual)) === 1,
        "{$field} must be formatted with exactly two decimal places (received '{$actual}')."
    );
    assertTrue(abs(numericValue($actual) - $expected) < 0.005,
        "{$field}: expected {$expected}, received '{$actual}'.");
}

// Check the supplied HTML form contract.
assertTrue(stripos($indexHtml, 'method="post"') !== false, 'The form must submit using POST.');
foreach (['product_description', 'list_price', 'discount_percent'] as $inputName) {
    assertTrue(strpos($indexHtml, 'name="' . $inputName . '"') !== false,
        "The form must contain an input named '{$inputName}'.");
}
assertTrue(stripos($indexHtml, 'action="display_discount.php"') !== false,
    'The form action must be display_discount.php.');
assertTrue(is_file($phpFile), 'display_discount.php was not found.');

$cases = [
    ['Laptop', '50000', '10', 50000.00, 10.00, 5000.00, 45000.00],
    ['Notebook', '1250.50', '20', 1250.50, 20.00, 250.10, 1000.40],
    ['USB Drive', '999', '0', 999.00, 0.00, 0.00, 999.00],
    ['Monitor', '8000', '100', 8000.00, 100.00, 8000.00, 0.00],
];

foreach ($cases as $caseNumber => $case) {
    [$description, $listPrice, $percent, $expectedList, $expectedPercent,
        $expectedDiscount, $expectedFinal] = $case;

    $_POST = [
        'product_description' => $description,
        'list_price' => $listPrice,
        'discount_percent' => $percent,
    ];

    ob_start();
    include $phpFile;
    $html = ob_get_clean();

    assertTrue(stripos($html, 'This page is under construction') === false,
        'The heading still says "This page is under construction".');
    assertTrue(stripos($html, 'Product Discount Calculator') !== false,
        'The result page heading must say "Product Discount Calculator".');
    assertTrue(extractSpan($html, 'Product Description') === $description,
        "Case " . ($caseNumber + 1) . ': product description was not displayed correctly.');

    $actualList = extractSpan($html, 'List Price');
    $actualPercent = extractSpan($html, 'Standard Discount');
    $actualDiscount = extractSpan($html, 'Discount Amount');
    $actualFinal = extractSpan($html, 'Discount Price');

    assertMoney($actualList, $expectedList, 'List Price');
    assertTrue(strpos($actualPercent, '%') !== false,
        'Standard Discount must include the percentage sign.');
    assertTrue(abs(numericValue($actualPercent) - $expectedPercent) < 0.005,
        "Standard Discount: expected {$expectedPercent}%, received '{$actualPercent}'.");
    assertMoney($actualDiscount, $expectedDiscount, 'Discount Amount');
    assertMoney($actualFinal, $expectedFinal, 'Discount Price');
}

echo "All Product Discount Calculator tests passed.\n";
