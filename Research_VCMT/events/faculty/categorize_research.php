<?php

include("../../config/db.php");

session_start();

// Check if the user is logged in as a faculty
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'faculty') {
    echo "Access denied.";
    exit();
}

$faculty_id = $_SESSION['user_id'];

// Fetch all research papers of the faculty
$query = "SELECT * FROM faculty_research WHERE faculty_id = '$faculty_id' ORDER BY year DESC, type";
$result = mysqli_query($conn, $query);

// Group papers by year and type
$papers_by_year = [];
$papers_by_type = [];
while ($row = mysqli_fetch_assoc($result)) {
    $papers_by_year[$row['year']][] = $row;
    $papers_by_type[$row['type']][] = $row;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categorize Research Work</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .header {
            position: sticky;
            top: 0;
            background-color: #ffffff;
            padding: 10px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .header img {
            height: 40px;
        }

        .header h2 {
            font-size: 24px;
            color: #333;
        }

        .dashboard-container {
            display: flex;
            height: calc(100vh - 80px);
        }

        .sidebar {
            width: 300px;
            background-color: #1a252f;
            color: #fff;
            padding: 20px;
            position: sticky;
            top: 80px;
            height: calc(100vh - 80px);
            overflow-y: auto;
        }

        .sidebar h4 {
            margin-bottom: 20px;
            font-size: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding-left: 0;
        }

        .sidebar ul li {
            margin-bottom: 15px;
        }

        .sidebar ul li a {
            color: white;
            font-weight: bold;
            text-decoration: none;
        }

        .sidebar ul li a:hover {
            text-decoration: underline;
        }

        .main-content {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
        }

        h2 {
            margin-bottom: 30px;
            color: #444;
        }

        /* Filters container and smaller, horizontal layout */
        .filters-container {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            align-items: flex-start;
            margin-bottom: 30px;
            max-width: 700px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            flex: 1 1 300px;
        }

        .filter-group label {
            font-weight: bold;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .filter-group select {
            padding: 6px 8px;
            font-size: 14px;
            border-radius: 5px;
            border: 1px solid #ccc;
            width: 100%;
            box-sizing: border-box;
        }

        .filter-group input[type="submit"] {
            margin-top: 8px;
            padding: 8px 15px;
            font-size: 14px;
            border-radius: 5px;
            cursor: pointer;
            background-color: #1a252f;
            color: white;
            border: none;
            font-weight: bold;
            transition: background-color 0.3s ease;
            width: fit-content;
        }

        .filter-group input[type="submit"]:hover {
            background-color: #1a252f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: left;
            vertical-align: top;
        }

        table th {
            background-color: #1a252f;
            color: white;
            font-weight: bold;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table a {
            color: #1a252f;
            text-decoration: none;
            font-weight: bold;
        }

        table a:hover {
            text-decoration: underline;
        }

        p.no-data {
            font-size: 16px;
            color: #777;
        }

    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <img src="../../assests/Images/vcmt_logo.jpeg" alt="VCMT Logo">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h2>
</div>

<!-- Dashboard Layout -->
<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h4>Faculty Menu</h4>
        <ul>
            <li><a href="../../events/faculty/submit_paper.php">📤 Upload Research Work</a></li>
            <li><a href="../../events/faculty/categorize_research.php">🗂️ Categorize by Year/Type</a></li>
            <li><a href="../../events/faculty/recent_research.php">🕒 Recent Research</a></li>
            <li><a href="/RESEARCH_VCMT/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>Categorize Research Work</h2>

        <div class="filters-container">

            <!-- Filter by Year -->
            <form method="get" action="categorize_research.php" class="filter-group">
                <label for="year">Select Year:</label>
                <select name="year" id="year">
                    <option value="">-- All Years --</option>
                    <?php
                    $year_query = "SELECT DISTINCT year FROM faculty_research WHERE faculty_id = '$faculty_id' ORDER BY year DESC";
                    $year_result = mysqli_query($conn, $year_query);

                    while ($year_row = mysqli_fetch_assoc($year_result)) {
                        $selected = (isset($_GET['year']) && $_GET['year'] == $year_row['year']) ? "selected" : "";
                        echo "<option value='{$year_row['year']}' $selected>{$year_row['year']}</option>";
                    }
                    ?>
                </select>
                <input type="submit" value="Filter">
            </form>

            <!-- Filter by Type -->
            <form method="get" action="categorize_research.php" class="filter-group">
                <label for="type">Select Type:</label>
                <select name="type" id="type">
                    <option value="">-- All Types --</option>
                    <option value="Journal" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Journal') ? 'selected' : ''; ?>>Journal</option>
                    <option value="Conference" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Conference') ? 'selected' : ''; ?>>Conference</option>
                    <option value="Thesis" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Thesis') ? 'selected' : ''; ?>>Thesis</option>
                    <option value="Project" <?php echo (isset($_GET['type']) && $_GET['type'] == 'Project') ? 'selected' : ''; ?>>Project</option>
                </select>
                <input type="submit" value="Filter">
            </form>

        </div>

        <h3>Submitted Research Papers</h3>

        <?php
        // Filter papers by selected year or type if provided
        if (isset($_GET['year']) && $_GET['year'] != "") {
            $papers_to_display = $papers_by_year[$_GET['year']] ?? [];
        } elseif (isset($_GET['type']) && $_GET['type'] != "") {
            $papers_to_display = $papers_by_type[$_GET['type']] ?? [];
        } else {
            // Show all papers if no filter is selected
            $papers_to_display = array_merge(...array_values($papers_by_year));
        }

        if (empty($papers_to_display)) {
            echo "<p class='no-data'>No papers found for the selected filters.</p>";
        } else {
            echo "<table>
                    <tr>
                        <th>Title</th>
                        <th>Abstract</th>
                        <th>Year</th>
                        <th>Type</th>
                        <th>Download</th>
                    </tr>";

            foreach ($papers_to_display as $paper) {
                $title = htmlspecialchars($paper['title']);
                $abstract = htmlspecialchars($paper['abstract']);
                $year = htmlspecialchars($paper['year']);
                $type = htmlspecialchars($paper['type']);
                $file_path = htmlspecialchars($paper['file_path']);
                echo "<tr>
                        <td>{$title}</td>
                        <td>{$abstract}</td>
                        <td>{$year}</td>
                        <td>{$type}</td>
                        <td><a href='../uploads/{$file_path}' target='_blank' rel='noopener'>Download</a></td>
                      </tr>";
            }
            echo "</table>";
        }
        ?>

    </div>

</div>

</body>
</html>
