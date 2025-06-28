<?php

try {
    // Old database (OpenCart)
    $oldDb = new PDO('mysql:host=localhost;dbname=takeitda_oc4db;charset=utf8', 'root', 'kartik@123');
    $oldDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // New database
    $newDb = new PDO('mysql:host=localhost;dbname=ominimart_;charset=utf8mb4', 'root', 'kartik@123');
    $newDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Fetch customers with their default address
    $stmt = $oldDb->query("
        SELECT c.*, a.address_1, a.address_2, a.city, a.postcode, a.country_id, a.company
        FROM oc4_customer c
        LEFT JOIN oc4_address a ON c.customer_id = a.customer_id AND a.`default` = 1
    ");
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Prepare insert query for new users table including salt
    $insert = $newDb->prepare("
        INSERT INTO users (
            first_name,
            last_name,
            phone,
            email,
            password,
            salt,
            ship_address1,
            ship_address2,
            ship_zip,
            ship_city,
            ship_country,
            ship_company,
            created_at,
            updated_at
        ) VALUES (
            :first_name,
            :last_name,
            :phone,
            :email,
            :password,
            :salt,
            :ship_address1,
            :ship_address2,
            :ship_zip,
            :ship_city,
            :ship_country,
            :ship_company,
            :created_at,
            :updated_at
        )
    ");

    $migrated = 0;

    foreach ($customers as $customer) {
        $insert->execute([
            ':first_name'     => $customer['firstname'],
            ':last_name'      => $customer['lastname'],
            ':phone'          => $customer['telephone'],
            ':email'          => $customer['email'],
            ':password'       => $customer['password'],
            ':salt'           => $customer['salt'],
            ':ship_address1'  => $customer['address_1'] ?? null,
            ':ship_address2'  => $customer['address_2'] ?? null,
            ':ship_zip'       => $customer['postcode'] ?? null,
            ':ship_city'      => $customer['city'] ?? null,
            ':ship_country'   => $customer['country_id'] ?? null,
            ':ship_company'   => $customer['company'] ?? null,
            ':created_at'     => $customer['date_added'],
            ':updated_at'     => null,
        ]);
        $migrated++;
    }

    echo "Migration completed. Total customers migrated: $migrated\n";

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
}
