<?php

$pdo = new PDO("mysql:host=localhost;dbname=workout;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$json = file_get_contents(__DIR__ . '/enquiries.json');

if ($json === false) {
    exit("Could not read enquiries.json");
}


$records = json_decode($json, true);

if (!is_array($records)) {
    exit("Invalid JSON file");
}

$inserted   = 0;
$duplicates = 0;
$bad        = 0;


$stmt = $pdo->prepare(
    "INSERT INTO enquiries (id, name, email, phone, service, budget, message, status, created_at)
     VALUES (:id, :name, :email, :phone, :service, :budget, :message, :status, :created_at)"
);


foreach ($records as $r) {

  
    if (!is_array($r)) {
        $bad++;
        continue;
    }

    $id    = $r['id']    ?? '';
    $name  = $r['name']  ?? '';
    $email = $r['email'] ?? '';


    if ($id === '' || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $bad++;
        continue;
    }

    try {
        $stmt->execute([
            'id'         => $id,
            'name'       => $name,
            'email'      => $email,
            'phone'      => $r['phone']      ?? '',
            'service'    => $r['service']    ?? '',
            'budget'     => $r['budget']     ?? '',
            'message'    => $r['message']    ?? '',
            'status'     => $r['status']     ?? 'New',
            'created_at' => $r['created_at'] ?? date('Y-m-d H:i:s'),
        ]);
        $inserted++;

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $duplicates++;      
        } else {
            $bad++;            
        }
    }
}

echo "<h3>Migration finished</h3>";
echo "Total records: " . count($records) . "<br>";
echo "Inserted: $inserted<br>";
echo "Duplicates skipped: $duplicates<br>";
echo "Bad rows skipped: $bad<br>";
?>