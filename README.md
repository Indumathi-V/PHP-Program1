# Product Discount Calculator – PHP Practical

## Objective

Complete the Product Discount Calculator using PHP and the `$_POST` array. The application accepts a product description, list price, and discount percentage, then displays the discount amount and final price.

## Requirements

- Use the supplied `index.html` and `display_discount.php` starter files.
- Do not change the three input `name` attributes in `index.html`:
  - `product_description`
  - `list_price`
  - `discount_percent`
- Implement the PHP statements in `display_discount.php` as described below.
- Keep the result labels and display order shown in the starter file.
- Format monetary values with a currency symbol, thousands separators where needed, and exactly two decimal places. Format the discount percentage with a `%` sign.
- Replace the heading **This page is under construction** with **Product Discount Calculator**.

## Practical tasks

1. Start Apache using XAMPP. Place the project folder inside `xampp/htdocs/` and open `http://localhost/product-discount-starter/`.
2. Enter valid values in the three text boxes and click **Calculate Discount**.
3. In `display_discount.php`, use `$_POST` to retrieve the product description, list price, and discount percentage.
4. Display these three input values first, without applying number formatting.
5. Calculate the discount amount and discount price:

   - `discount amount = list price * discount percent / 100`
   - `discount price = list price - discount amount`

6. Display the calculated values.
7. Apply currency formatting to the list price, discount amount, and discount price. Apply percentage formatting to the discount percentage.
8. Correct the page heading and test the completed application.

## Example

Input:

| Field | Value |
|---|---:|
| Product Description | Laptop |
| List Price | 50000 |
| Discount Percent | 10 |

Expected displayed values (currency symbol shown as `$`):

| Output | Value |
|---|---:|
| Product Description | Laptop |
| List Price | $50,000.00 |
| Standard Discount | 10% |
| Discount Amount | $5,000.00 |
| Discount Price | $45,000.00 |

## Run locally

1. Install XAMPP (or another PHP environment) and start Apache.
2. Copy this folder into the web server document root, such as `C:\xampp\htdocs\`.
3. Open `http://localhost/product-discount-starter/` in a browser.
4. Complete the PHP file and submit the form to check the result.

## Automated evaluation with GitHub Actions

GitHub Actions runs the test script whenever code is pushed or a pull request is opened against the repository. The tests check that:

- The form contains the required input names and submits using POST.
- The result page uses the submitted values.
- The page heading has been corrected.
- The discount amount and discount price are calculated correctly for multiple inputs.
- Monetary values have two decimal places and the percentage includes `%`.

To run the tests on your computer, install PHP 8.1 or later and execute:

```bash
php tests/test_product_discount.php
```

A successful run prints `All Product Discount Calculator tests passed.` The starter files are intentionally incomplete, so the tests are expected to fail until the practical is implemented.

## Submission

Commit and push your completed files to your GitHub repository. Check the **Actions** tab and confirm that the **PHP Product Discount Tests** workflow passes. If a test fails, read the error message, correct your PHP code, and push again.
