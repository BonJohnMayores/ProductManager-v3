<?php
// Start session for handling messages and actions, matching orders.php
session_start();

$title = 'Customers';

// Use require_once and __DIR__ for file inclusion, matching orders.php
require_once __DIR__ . '/functions/connectdb.php';

// Include necessary components, matching orders.php
include __DIR__ . '/components/head.php';
include __DIR__ . '/components/nav-bar.php';
include __DIR__ . '/components/side-bar.php';

$message = '';
$error = '';

// Check for successful customer addition message (Post/Redirect/Get pattern)
if (isset($_SESSION['action']) && $_SESSION['action'] === 'AddCustomer') {
    $message = $_SESSION['msg'] ?? '';
    unset($_SESSION['msg'], $_SESSION['action']);
}

// --- 2. Fetch Customer Data for Display ---
$customers = [];

if (!isset($mysqli) || !($mysqli instanceof mysqli)) {
    if (empty($error)) {
        $error = "Database connection error. Cannot fetch customer list.";
    }
} else {
    try {
        // SQL to fetch all required customer fields with aliases
        $sql_fetch = "
            SELECT 
                cus_code AS id, 
                CONCAT(cus_fname, ' ', cus_lname) AS name,
                cus_areacode AS areacode,
                cus_phone AS phone,
                cus_balance AS balance
            FROM customer 
            ORDER BY cus_code DESC
        ";
        
        $result = $mysqli->query($sql_fetch); 

        if ($result && $result->num_rows > 0) {
            $customers = $result->fetch_all(MYSQLI_ASSOC);
            $result->free();
        } elseif (!$result) {
             $error = "Query error: " . $mysqli->error;
        }
    } catch (Exception $e) {
        $error = "Database query failed: " . $e->getMessage();
    }
}
?>
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
    <div
        class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Customer List</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <a href="addCustomer-form.php" class="btn btn-sm btn-primary d-flex align-items-center">
                <span data-feather="plus" class="me-1"></span> Add New Customer
            </a>
        </div>
    </div>

    <?php if (!empty($message)): ?>
    <div class="alert alert-success" role="alert"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover table-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Area Code</th>
                    <th>Phone</th>
                    <th class="text-right">Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($customers)): ?>
                <tr>
                    <td colspan="5" class="text-center">No customers found.</td>
                </tr>
                <?php else: ?>
                <?php foreach ($customers as $customer): ?>
                <tr>
                    <td><?= htmlspecialchars($customer['id']) ?></td>
                    <td><?= htmlspecialchars($customer['name']) ?></td>
                    <td><?= htmlspecialchars($customer['areacode'] ?? '') ?></td>
                    <td><?= htmlspecialchars($customer['phone'] ?? '') ?></td>
                    <td class="text-right">$<?= number_format((float)($customer['balance'] ?? 0), 2) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<script>
feather.replace();
</script>