<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'participant') {
    header("Location: ../login.php");
    exit();
}
$participant_name = $_SESSION['name'];
include("../config/db.php");

// Get current year
$currentYear = date("Y");

// Handle year filtering
$filterYear = isset($_GET['year']) ? $_GET['year'] : $currentYear;

// Fetch conferences for selected year
$query = "SELECT * FROM conferences WHERE YEAR(event_date) = '$filterYear' ORDER BY event_date DESC";
$result = mysqli_query($conn, $query);

// Get all distinct years for dropdown
$yearQuery = "SELECT DISTINCT YEAR(event_date) AS year FROM conferences ORDER BY year DESC";
$yearResult = mysqli_query($conn, $yearQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f2f2f2; }
        .header {
            background-color: white;
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 50px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }
        .header img { height: 40px; }
        .header h2 { color: black; }
        .dashboard-container { display: flex; }
        .sidebar {
            width: 260px; background-color: #1a252f; color:white;
            padding: 20px; border-right: 1px solid #ddd;
            height: calc(100vh - 75px);
        }
        .sidebar h4 { font-size:25px; }
        .sidebar ul { list-style-type: none; padding:20px 0; }
        .sidebar ul li { margin-bottom: 15px; }
        .sidebar ul li a {
            text-decoration: none; color: white; font-weight: bold;
        }
        .main-content { flex: 1; padding: 20px; }
        .main-content h3 {
            margin-bottom: 20px; color: #333;
        }
        .conference-card {
            background-color: #fff;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .conference-card h4 { margin-bottom: 10px; }
        .conference-card a {
            display: inline-block; margin-top: 10px; color: white;
            background-color: rgb(23, 41, 76); padding: 6px 12px;
            border-radius: 4px; text-decoration: none;
        }
        .conference-card a:hover {
            background-color: #0056b3;
        }
        .conference-card img {
            width: 100%; height: 180px;
            object-fit: cover; border-radius: 6px; margin-bottom: 10px;
        }
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .filter-form {
            margin-bottom: 20px;
        }
        .filter-form select {
            padding: 5px 10px;
            font-size: 16px;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div>
        <img src="../assests/Images/vcmt_logo.jpeg" alt="Header Image">
    </div>
    <h2>Welcome, <?php echo htmlspecialchars($participant_name); ?>!</h2>
</div>

<!-- Dashboard Content -->
<div class="dashboard-container">

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="participant.php"><h4>User Dashboard</h4></a>
        <hr/>
        <ul>
            <li><a href="participant.php">📋 View Available Conferences</a></li>
            <li><a href="../events/participants/view_comments.php">📋 View Review Comments</a></li>
            <li><a href="../events/participants/submit_finalpaper.php">📝 Submit Final Paper</a></li>
            <li><a href="../events/participants/make_payment.php">💳 Make Payment</a></li>
            <li><a href="/RESEARCH_VCMT/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h3>Available Conferences (<?php echo $filterYear; ?>)</h3>

        <form class="filter-form" method="get" action="">
            <label for="year">Filter by Year: </label>
            <select name="year" id="year" onchange="this.form.submit()">
                <?php while ($yearRow = mysqli_fetch_assoc($yearResult)) {
                    $year = $yearRow['year'];
                    $selected = ($filterYear == $year) ? "selected" : "";
                    echo "<option value='$year' $selected>$year</option>";
                } ?>
            </select>
        </form>

        <div class="card-container">
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                $imagePath = !empty($row['image']) ? "../uploads/conference_images/" . $row['image'] : '../assests/Images/campus.jpg';
                echo "
                <div class='conference-card'>
                    <img src='{$imagePath}' alt='Conference Image'>
                    <h4>{$row['title']}</h4>
                    <p>{$row['description']}</p>
                    <a href='../events/participants/submit.php?conf_id={$row['id']}'>Submit Paper</a>
                </div>";
            }
            ?>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
</body>
</html>
