<?php
session_start();
$title = 'Add Customer';

// Assuming database connection is required here, matching customers.php structure
require_once __DIR__ . '/functions/connectdb.php';

$error = '';

// Insert customer logic
if (isset($_POST['insert'])) {
    
    $full_name = trim($_POST['name']);
    $areacode = trim($_POST['areacode']); 
    $phone = trim($_POST['phone']); 
    
    // Split the name into first and last
    $name_parts = explode(' ', $full_name, 2);
    $fname = $name_parts[0] ?? '';
    $lname = $name_parts[1] ?? '';

    if (!isset($mysqli) || !($mysqli instanceof mysqli)) {
        $error = "Database connection error. Cannot add customer.";
    } elseif (empty($fname)) {
        $error = "Name is a required field.";
    } else {
        // SQL: INSERT query includes cus_fname, cus_lname, cus_areacode, and cus_phone
        // ID and Balance are omitted as they are system-managed.
        $sql = "INSERT INTO customer (cus_fname, cus_lname, cus_areacode, cus_phone) VALUES (?, ?, ?, ?)";
        
        $stmt = $mysqli->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param('ssss', $fname, $lname, $areacode, $phone);
            
            if ($stmt->execute()) {
                $_SESSION['action'] = 'AddCustomer';
                $_SESSION['msg'] = "Customer **" . htmlspecialchars($full_name) . "** added successfully!";
                // Redirect to the customer list page on success
                header("Location: customers.php");
                exit();
            } else {
                $error = "Error adding customer: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error = "Failed to prepare database statement: " . $mysqli->error;
        }
    }
}
?>

<!doctype html>
<html lang="en">
<?php include __DIR__ . '/components/head.php'; ?>

<body>
    <?php include __DIR__ . '/components/nav-bar.php'; ?>

    <div class="container-fluid">
        <div class="row">

            <?php include __DIR__ . '/components/side-bar.php'; ?>

            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap 
                align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Add New Customer</h1>
                </div>

                <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= htmlspecialchars($error) ?>
                </div>
                <?php endif; ?>

                <div class="col-md-6">
                    <form method="post" action="addCustomer-form.php">

                        <div class="form-group">
                            <label for="id">Customer ID</label>
                            <input type="text" class="form-control" id="id" value="New (Auto-Assigned)" disabled>
                        </div>

                        <div class="form-group">
                            <label for="name">Name (e.g., John Smith)</label>
                            <input type="text" class="form-control" name="name" id="name" required>
                        </div>

                        <div class="form-group">
                            <label for="areacode">Area Code</label>
                            <input type="text" class="form-control" name="areacode" id="areacode" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" class="form-control" name="phone" id="phone" required>
                        </div>

                        <div class="form-group">
                            <label for="balance">Balance</label>
                            <input type="text" class="form-control" id="balance" value="$0.00" disabled>
                        </div>

                        <a href="customers.php" class="btn btn-secondary">Cancel</a>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" name="insert" class="btn btn-primary">Save Customer</button>

                    </form>
                </div>

            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script>
    feather.replace();
    </script>
</body>

</html>