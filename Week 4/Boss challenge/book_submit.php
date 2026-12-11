<?php
require 'db.php';
header('Content-Type: application/json');

function fail(array $errors, int $code = 422) {
    http_response_code($code);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    fail(['Invalid request.'], 405);
}

$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$email   = trim($_POST['email'] ?? '');
$car     = trim($_POST['car_model'] ?? '');
$service = (int)($_POST['service_id'] ?? 0);
$branch  = (int)($_POST['branch_id'] ?? 0);
$date    = $_POST['booking_date'] ?? '';
$slot    = $_POST['slot'] ?? '';

$errors = [];

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    $errors[] = 'Please enter your name.';
}
if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
    $errors[] = 'Enter a valid 10-digit mobile number.';
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email is not valid.';
}
if (mb_strlen($car) > 100) {
    $errors[] = 'Car model is too long.';
}

$slotOk = in_array($slot, ['10:00', '12:00', '14:00', '16:00'], true);
if (!$slotOk) {
    $errors[] = 'Choose a time slot.';
}

$d = DateTime::createFromFormat('Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date) {
    $errors[] = 'Choose a valid date.';
} else {
    $d->setTime(0, 0);
    $today = new DateTime('today');
    if ($d < $today) {
        $errors[] = 'The date cannot be in the past.';
    } elseif ($d > (clone $today)->modify('+60 days')) {
        $errors[] = 'Bookings are open for the next 60 days only.';
    } elseif ($d->format('N') == 7) {
        $errors[] = 'Branches are closed on Sundays.';
    } elseif ($slotOk && $date === date('Y-m-d') && $slot <= date('H:i')) {
        $errors[] = 'That time has already passed today.';
    }
}

$stmt = $pdo->prepare("SELECT COUNT(*) FROM services WHERE Service_id = ?");
$stmt->execute([$service]);
if (!$stmt->fetchColumn()) {
    $errors[] = 'Choose a valid service.';
}
$stmt = $pdo->prepare("SELECT COUNT(*) FROM branches WHERE Branch_id = ?");
$stmt->execute([$branch]);
if (!$stmt->fetchColumn()) {
    $errors[] = 'Choose a valid branch.';
}

if ($errors) {
    fail($errors);
}

try {
    $pdo->beginTransaction();

    // max 3 bookings per branch, date and slot (lock the rows while counting)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings
                           WHERE Branch_id = ? AND Booking_date = ? AND Slot = ? AND Status <> 'Cancelled'
                           FOR UPDATE");
    $stmt->execute([$branch, $date, $slot]);
    if ($stmt->fetchColumn() >= 3) {
        $pdo->rollBack();
        fail(['That slot is full. Please pick another time.']);
    }

    $stmt = $pdo->prepare("INSERT INTO bookings
        (Customer_name, Phone, Email, Car_model, Service_id, Branch_id, Booking_date, Slot)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $phone, $email === '' ? null : $email, $car === '' ? null : $car,
                    $service, $branch, $date, $slot]);
    $id = $pdo->lastInsertId();

    $pdo->commit();
    echo json_encode(['ok' => true, 'message' => "Thank you! Your booking #$id is received. We will confirm it shortly."]);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fail(['Could not save your booking. Please try again.'], 500);
}