<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include 'db_config.php';

$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$dateFilter = isset($_GET['date']) ? $_GET['date'] : '';

if (isset($_GET['clear'])) {
    $filter = '';
    $dateFilter = '';
}

$sql = "SELECT * FROM visitors WHERE 1=1";
$params = [];
$types = "";

if (!empty($filter)) {
    $sql .= " AND category = ?";
    $params[] = $filter;
    $types .= "s";
}

if (!empty($dateFilter)) {
    $sql .= " AND DATE(visit_time) = ?";
    $params[] = $dateFilter;
    $types .= "s";
}

$sql .= " ORDER BY visit_time DESC";

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel Dashboard - QR Logbook</title>
<link rel="stylesheet" href="assets/styles.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
/* === CLEAN WHITE ADMIN DASHBOARD STYLES === */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #ffffff;
    color: #000000;
    min-height: 100vh;
    position: relative;
}

/* === MAIN LAYOUT === */
.admin-dashboard {
    display: flex;
    gap: 20px;
    padding: 20px;
    min-height: 100vh;
    position: relative;
    z-index: 1;
}

/* === SIDEBAR === */
.sidebar {
    background: #ffffff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 25px;
    width: 250px;
    height: fit-content;
    position: sticky;
    top: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.sidebar h2 {
    font-size: 1.4rem;
    font-weight: 600;
    color: #333333;
    margin-bottom: 20px;
    text-align: center;
}

.filter-btn {
    background: #007bff;
    color: white;
    padding: 12px 15px;
    border: none;
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    margin-bottom: 10px;
    width: 100%;
    transition: all 0.3s ease;
}

.filter-btn:hover {
    background: #0056b3;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
}

.filter-btn.active {
    background: #0056b3;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
    transform: translateY(-1px);
}

.sidebar input[type="date"] {
    margin-top: 15px;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ced4da;
    background: #ffffff;
    color: #333333;
    width: 100%;
    margin-bottom: 15px;
    transition: all 0.3s ease;
}

.sidebar input[type="date"]:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
}

/* === TABLE CONTAINER === */
.table-container {
    flex: 1;
    background: #ffffff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 25px;
    overflow-x: auto;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

/* === TABLE STYLES === */
table {
    border-collapse: collapse;
    width: 100%;
    min-width: 800px;
    background: transparent;
}

thead {
    background: #f8f9fa;
}

th {
    padding: 15px 12px;
    text-align: left;
    color: #333333;
    font-weight: 600;
    font-size: 0.9rem;
    border-bottom: 2px solid #dee2e6;
}

td {
    padding: 12px;
    border-bottom: 1px solid #dee2e6;
    color: #333333;
    background: transparent;
    transition: all 0.3s ease;
}

tbody tr {
    transition: all 0.3s ease;
}

tbody tr:hover {
    background: #f8f9fa;
    transform: none;
    box-shadow: none;
}

tbody tr:nth-child(even) {
    background: #f8f9fa;
}

tbody tr:nth-child(even):hover {
    background: #e9ecef;
}

/* === TEXT SELECTION STYLES === */
::selection {
    background: #007bff;
    color: #ffffff;
}

::-moz-selection {
    background: #007bff;
    color: #ffffff;
}

/* === TABLE TEXT SELECTION === */
table ::selection {
    background: #007bff;
    color: #ffffff;
}

table ::-moz-selection {
    background: #007bff;
    color: #ffffff;
}

/* === SPECIFIC CELL SELECTION === */
td::selection {
    background: #007bff;
    color: #ffffff;
}

td::-moz-selection {
    background: #007bff;
    color: #ffffff;
}

/* === RIGHT PANEL === */
.right-panel {
    display: flex;
    flex-direction: column;
    gap: 15px;
    width: 250px;
    position: sticky;
    top: 20px;
    height: fit-content;
}

.right-panel a, 
.right-panel button {
    display: block;
    padding: 12px 15px;
    border-radius: 6px;
    border: none;
    font-weight: 500;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    transition: all 0.3s ease;
}

.logout-btn {
    background: #dc3545;
    color: white;
}

.logout-btn:hover {
    background: #c82333;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
}

.export-btn {
    background: #28a745;
    color: white;
}

.export-btn:hover {
    background: #218838;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
}

/* === RESPONSIVE DESIGN === */
@media (max-width: 1200px) {
    .admin-dashboard {
        flex-direction: column;
        gap: 15px;
    }
    
    .sidebar, .right-panel {
        width: 100%;
        position: static;
    }
    
    .table-container {
        overflow-x: auto;
    }
    
    table {
        min-width: 600px;
    }
}

@media (max-width: 768px) {
    .admin-dashboard {
        padding: 15px;
    }
    
    .sidebar, .table-container, .right-panel {
        padding: 20px;
    }
    
    table {
        min-width: 500px;
    }
    
    th, td {
        padding: 10px 8px;
        font-size: 0.85rem;
    }
}

</style>
</head>
<body>


    <div class="admin-dashboard">
        <div class="sidebar">
            <h2>Visitor Records</h2>
            <form method="get" action="">
                <button class="filter-btn <?php echo (empty($filter) && empty($dateFilter)) ? 'active' : ''; ?>" type="submit" name="clear" value="1">Show All</button>
                <button class="filter-btn <?php echo ($filter === 'Student') ? 'active' : ''; ?>" type="submit" name="filter" value="Student">Student</button>
                <button class="filter-btn <?php echo ($filter === 'Teacher') ? 'active' : ''; ?>" type="submit" name="filter" value="Teacher">Teacher</button>
                <button class="filter-btn <?php echo ($filter === 'Visitor') ? 'active' : ''; ?>" type="submit" name="filter" value="Visitor">Visitors</button>
                
                <input type="date" name="date" value="<?php echo htmlspecialchars($dateFilter); ?>">
                <button class="filter-btn" type="submit">Filter by Date</button>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Purpose</th>
                        <th>Category</th>
                        <th>Visit Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['contact_number']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['purpose']); ?></td>
                                <td><?php echo htmlspecialchars($row['category']); ?></td>
                                <td><?php echo htmlspecialchars($row['visit_time']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 30px; color: #6c757d; font-style: italic;">
                                No visitor records found
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="right-panel">
            <a href="logout.php" class="logout-btn">Logout</a>
            <a href="qr_display.php" class="export-btn">📱 QR Code</a>
            <a href="export_csv.php" class="export-btn">Export to CSV</a>
            <a href="export_pdf.php" class="export-btn">Export to PDF</a>
        </div>
    </div>

    <script>
        document.querySelectorAll('tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.01)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });

        document.querySelectorAll('.filter-btn, .logout-btn, .export-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
    </script>
</body>
</html>
