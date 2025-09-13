<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'convenor') {
    header("Location: ../../login.php");
    exit();
}

include("../../config/db.php");

$convenor_id = $_SESSION['user_id'];

$sql = "SELECT * FROM conferences WHERE convenor_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $convenor_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Convenor Conferences</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .card {
            background-color: #fff;
            border-radius: 10px;
            width: 300px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: 0.3s;
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-content {
            padding: 15px;
        }

        .card-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #17294c;
        }

        .view-more {
            background-color: #17294c;
            color: white;
            padding: 8px 12px;
            border: none;
            cursor: pointer;
            margin-top: 10px;
            border-radius: 5px;
        }

        .extra-info {
            display: none;
            margin-top: 10px;
            font-size: 14px;
            line-height: 1.5;
            color: #444;
        }

        .extra-info p {
            margin: 5px 0;
        }
    </style>
</head>
<body>

<h1>Convenor Conferences</h1>

<?php if ($result->num_rows > 0): ?>
    <div class="card-container">
        <?php while ($row = $result->fetch_assoc()): 
          $imagePath = "../../uploads/conference_images/" . htmlspecialchars($row['image']);
          $imgSrc = (!empty($row['image']) && file_exists($imagePath)) 
              ? $imagePath 
              : "../../assests/Images/img3.jpg";
          ?>
            <div class="card">
                <!-- Placeholder image or replace with dynamic one -->
               <img src="<?php echo $imgSrc; ?>" alt="Conference Image">
                <div class="card-content">
                    <div class="card-title"><?= htmlspecialchars($row['title']) ?></div>
                    <button class="view-more" onclick="toggleDetails(this)">View More</button>
                    <div class="extra-info">
                        <p><strong>Description:</strong> <?= htmlspecialchars($row['description']) ?></p>
                        <p><strong>Date:</strong> <?= htmlspecialchars($row['event_date']) ?></p>
                        <p><strong>Time:</strong> <?= htmlspecialchars($row['event_time']) ?></p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($row['location']) ?></p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <p style="text-align:center;">No conferences found for you.</p>
<?php endif; ?>

<script>
    function toggleDetails(button) {
        const extraInfo = button.nextElementSibling;
        if (extraInfo.style.display === "block") {
            extraInfo.style.display = "none";
            button.textContent = "View More";
        } else {
            extraInfo.style.display = "block";
            button.textContent = "View Less";
        }
    }
</script>

</body>
</html>
