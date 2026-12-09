<?php
$pdo = new PDO("mysql:host=localhost;dbname=workout;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$category = $_GET['category'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$search = $_GET['search'] ?? '';
$sort = $_GET['sort'] ?? 'name';
$dir = $_GET['dir'] ?? 'asc';
$allowed_sorts = ['name', 'category', 'price', 'created_at'];                 

if (!in_array($sort , $allowed_sorts )) {
    $sort = 'name';                    
}

$dir = strtoupper($dir);
if ($dir !== 'ASC' && $dir !== 'DESC') {
    $dir = 'ASC';
}
$where = []; $params = [];

if ($category !== '') { $where[] = "category = :category"; $params['category'] = $category; }

if ($min_price !== '') { $where[] = "price >= :min_price"; $params['min_price'] = $min_price; }

if ($max_price !== '') { $where[] = "price <= :max_price"; $params['max_price'] = $max_price; }

if ($search !== '') { $where[] =  "name LIKE :search"; $params['search'] = "%$search%"; }
$sql = "SELECT * FROM products";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY $sort $dir";

$stmt = $pdo->prepare($sql);          // the one query
$stmt->execute($params);              // values sent separately
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f8;
        margin: 0;
        padding: 30px;
        color: #222;
    }

    h2 { margin-top: 0; }

    form {
        background: #fff;
        padding: 16px;
        border-radius: 8px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        margin-bottom: 24px;
    }

    label { font-weight: bold; font-size: 14px; }

    input, select {
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }

    button {
        padding: 9px 18px;
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 4px;
        font-size: 14px;
        cursor: pointer;
    }
    button:hover { background: #1d4ed8; }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }

    th {
        background: #2563eb;
        color: #fff;
        text-align: left;
        padding: 12px;
    }

    td {
        padding: 10px 12px;
        border-bottom: 1px solid #eee;
    }

    tr:nth-child(even) td { background: #f9fafb; }
    tr:hover td { background: #eef3ff; }
</style>
</head>
<body>
    <form method="GET">
        <label>Category:</label>
        <input type="text" name="category" placeholder="category">
        <label>Min Price:</label>
        <input type="number" name="min_price" step="0.01">
        <label>Max Price:</label>
        <input type="number" name="max_price" step="0.01">
        <label>Search:</label>
        <input type="text" name="search" placeholder="product name">
        <label>Sort by:</label>
        <select name="sort">
            <option value="name">Name</option>
            <option value="category">Category</option>
            <option value="price">Price</option>
            <option value="created_at">Date added</option>
        </select>
            <select name="dir">
            <option value="asc">Ascending</option>
            <option value="desc">Descending</option>
        </select>

        <button type="submit">Filter</button>

    </form>
    <table border="1" cellpadding="6">
    <tr>
        <th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Date added</th>
    </tr>
    <?php foreach ($products as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['Product_id']) ?></td>
            <td><?= htmlspecialchars($p['Name']) ?></td>
            <td><?= htmlspecialchars($p['Category']) ?></td>
            <td><?= htmlspecialchars($p['Price']) ?></td>
            <td><?= htmlspecialchars($p['Created_at']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<p>Rows found: <?= count($products) ?></p>
</body>
</html>