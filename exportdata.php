<?php
// $host = 'localhost';
// $db = 'takeitda_oc4db';
// $user = 'root';
// $pass = 'kartik@123'; // Replace with your DB password
// $charset = 'utf8mb4';

// $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
// $options = [
//     PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
//     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
// ];

// try {
//     $pdo = new PDO($dsn, $user, $pass, $options);

//     // Prepare the CSV file
//     $filename = 'product_export_' . date('Y-m-d_H-i-s') . '.csv';
//     header('Content-Type: text/csv');
//     header("Content-Disposition: attachment; filename=\"$filename\"");
//     // $output = fopen('php://output', 'w');
//     $outputFilePath = "/opt/homebrew/var/www/omnimart_v/$filename";
//     $output = fopen($outputFilePath, 'w');


//     // Define the CSV headers (from your import header + some optional ones)
//     $headers = [
//         'id', 'category_id', 'subcategory_id', 'childcategory_id', 'tax_id', 'brand_id',
//         'name', 'slug', 'sku', 'tags', 'video', 'sort_details',
//         'specification_name', 'specification_description', 'is_specification',
//         'details', 'photo', 'discount_price', 'previous_price', 'stock',
//         'meta_keywords', 'meta_description', 'status', 'is_type', 'date', 'item_type',
//         'file', 'link', 'file_type', 'created_at', 'updated_at',
//         'category', 'subcategory', 'childcategory', 'brand'
//     ];
//     fputcsv($output, $headers);

//     // Fetch product data with joins
//     // $sql = "
//     //     SELECT 
//     //         p.product_id AS id,
//     //         c.category_id,
//     //         NULL AS subcategory_id,
//     //         NULL AS childcategory_id,
//     //         p.tax_class_id AS tax_id,
//     //         p.manufacturer_id AS brand_id,
//     //         pd.name,
//     //         REPLACE(LOWER(pd.name), ' ', '-') AS slug,
//     //         p.sku,
//     //         pd.tag AS tags,
//     //         '' AS video,
//     //         '' AS sort_details,
//     //         '' AS specification_name,
//     //         '' AS specification_description,
//     //         '' AS is_specification,
//     //         pd.description AS details,
//     //         p.image AS photo,
//     //         p.price AS discount_price,
//     //         '' AS previous_price,
//     //         p.quantity AS stock,
//     //         pd.meta_keyword AS meta_keywords,
//     //         pd.meta_description,
//     //         p.status,
//     //         '' AS is_type,
//     //         p.date_available AS date,
//     //         '' AS item_type,
//     //         '' AS file,
//     //         '' AS link,
//     //         '' AS file_type,
//     //         p.date_added AS created_at,
//     //         p.date_modified AS updated_at,
//     //         cd.name AS category,
//     //         NULL AS subcategory,
//     //         NULL AS childcategory,
//     //         NULL AS brand
//     //     FROM oc4_product p
//     //     LEFT JOIN oc4_product_description pd ON pd.product_id = p.product_id AND pd.language_id = 1
//     //     LEFT JOIN oc4_product_to_category c ON c.product_id = p.product_id
//     //     LEFT JOIN oc4_category_description cd ON cd.category_id = c.category_id AND cd.language_id = 1
//     // ";
//    $sql = "
//         SELECT 
//             p.product_id AS id,

//             -- Category IDs
//             c_parent.category_id AS category_id,
//             c_child.category_id AS subcategory_id,
//             c.category_id AS childcategory_id,

//             p.tax_class_id AS tax_id,
//             p.manufacturer_id AS brand_id,
//             pd.name,
//             REPLACE(LOWER(pd.name), ' ', '-') AS slug,
//             p.sku,
//             pd.tag AS tags,
//             '' AS video,
//             '' AS sort_details,
//             '' AS specification_name,
//             '' AS specification_description,
//             '' AS is_specification,
//             pd.description AS details,
//             p.image AS photo,
//             p.price AS discount_price,
//             '' AS previous_price,
//             p.quantity AS stock,
//             pd.meta_keyword AS meta_keywords,
//             pd.meta_description,
//             p.status,
//             '' AS is_type,
//             p.date_available AS date,
//             '' AS item_type,
//             '' AS file,
//             '' AS link,
//             '' AS file_type,
//             p.date_added AS created_at,
//             p.date_modified AS updated_at,

//             -- Category Names
//             cd_parent.name AS category,
//             cd_child.name AS subcategory,
//             cd_grandchild.name AS childcategory,

//             -- Brand Name
//             m.name AS brand

//         FROM oc4_product p
//         LEFT JOIN oc4_product_description pd ON pd.product_id = p.product_id AND pd.language_id = 1
//         LEFT JOIN oc4_product_to_category pc ON pc.product_id = p.product_id
//         LEFT JOIN oc4_category c ON c.category_id = pc.category_id

//         -- Category Descriptions
//         LEFT JOIN oc4_category_description cd_grandchild ON cd_grandchild.category_id = c.category_id AND cd_grandchild.language_id = 1
//         LEFT JOIN oc4_category c_child ON c_child.category_id = c.parent_id
//         LEFT JOIN oc4_category_description cd_child ON cd_child.category_id = c_child.category_id AND cd_child.language_id = 1
//         LEFT JOIN oc4_category c_parent ON c_parent.category_id = c_child.parent_id
//         LEFT JOIN oc4_category_description cd_parent ON cd_parent.category_id = c_parent.category_id AND cd_parent.language_id = 1

//         -- Brand
//         LEFT JOIN oc4_manufacturer m ON m.manufacturer_id = p.manufacturer_id
//     ";

//     $stmt = $pdo->query($sql);

//     // Write each row
//     while ($row = $stmt->fetch()) {
//         // Reorder the row to match headers
//         $orderedRow = [];
//         foreach ($headers as $header) {
//             $orderedRow[] = isset($row[$header]) ? $row[$header] : '';
//         }
//         fputcsv($output, $orderedRow);
//     }

//     fclose($output);

// } catch (PDOException $e) {
//     echo "Database error: " . $e->getMessage();
//     exit;
// }

$host = 'localhost';
$db = 'takeitda_oc4db';
$user = 'root';
$pass = 'kartik@123';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // 👇 Fix: Disable ONLY_FULL_GROUP_BY
    $pdo->exec("SET SESSION sql_mode = (SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''))");

    $filename = 'product_export_' . date('Y_m_d_H_i_s') . '.csv';
    header('Content-Type: text/csv');
    header("Content-Disposition: attachment; filename=\"$filename\"");
    $outputFilePath = "/opt/homebrew/var/www/omnimart_v/$filename";
    $output = fopen($outputFilePath, 'w');

    $headers = [
        'id', 'category_id', 'subcategory_id', 'childcategory_id', 'tax_id', 'brand_id',
        'name', 'slug', 'sku', 'tags', 'video', 'sort_details',
        'specification_name', 'specification_description', 'is_specification',
        'details', 'photo', 'discount_price', 'previous_price', 'stock',
        'meta_keywords', 'meta_description', 'status', 'is_type', 'date', 'item_type',
        'file', 'link', 'file_type', 'created_at', 'updated_at',
        'category', 'subcategory', 'childcategory', 'brand',
        'images' // 🔥 New column for product images
    ];
    fputcsv($output, $headers);

    $sql = "
        SELECT 
            p.product_id AS id,
            c_parent.category_id AS category_id,
            c_child.category_id AS subcategory_id,
            c.category_id AS childcategory_id,
            p.tax_class_id AS tax_id,
            p.manufacturer_id AS brand_id,
            pd.name,
            REPLACE(LOWER(pd.name), ' ', '-') AS slug,
            p.sku,
            pd.tag AS tags,
            '' AS video,
            '' AS sort_details,
            '' AS specification_name,
            '' AS specification_description,
            '' AS is_specification,
            pd.description AS details,
            p.image AS photo,
            p.price AS discount_price,
            '' AS previous_price,
            p.quantity AS stock,
            pd.meta_keyword AS meta_keywords,
            pd.meta_description,
            p.status,
            '' AS is_type,
            p.date_available AS date,
            '' AS item_type,
            '' AS file,
            '' AS link,
            '' AS file_type,
            p.date_added AS created_at,
            p.date_modified AS updated_at,
            cd_parent.name AS category,
            cd_child.name AS subcategory,
            cd_grandchild.name AS childcategory,
            m.name AS brand,
            GROUP_CONCAT(DISTINCT pi.image ORDER BY pi.sort_order SEPARATOR ',') AS images -- 🔥 Collect all product images
        FROM oc4_product p
        LEFT JOIN oc4_product_description pd ON pd.product_id = p.product_id AND pd.language_id = 1
        LEFT JOIN oc4_product_to_category pc ON pc.product_id = p.product_id
        LEFT JOIN oc4_category c ON c.category_id = pc.category_id

        LEFT JOIN oc4_category_description cd_grandchild ON cd_grandchild.category_id = c.category_id AND cd_grandchild.language_id = 1
        LEFT JOIN oc4_category c_child ON c_child.category_id = c.parent_id
        LEFT JOIN oc4_category_description cd_child ON cd_child.category_id = c_child.category_id AND cd_child.language_id = 1
        LEFT JOIN oc4_category c_parent ON c_parent.category_id = c_child.parent_id
        LEFT JOIN oc4_category_description cd_parent ON cd_parent.category_id = c_parent.category_id AND cd_parent.language_id = 1

        LEFT JOIN oc4_manufacturer m ON m.manufacturer_id = p.manufacturer_id

        LEFT JOIN oc4_product_image pi ON pi.product_id = p.product_id -- 🔥 Join for additional images

        GROUP BY p.product_id
    ";

    $stmt = $pdo->query($sql);

    while ($row = $stmt->fetch()) {
        $orderedRow = [];
        foreach ($headers as $header) {
            $orderedRow[] = isset($row[$header]) ? $row[$header] : '';
        }
        fputcsv($output, $orderedRow);
    }

    fclose($output);

} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage();
    exit;
}
