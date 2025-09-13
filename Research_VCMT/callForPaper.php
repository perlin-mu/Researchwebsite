<?php
include("includes/header.php");
include("config/db.php");

// Fetch conferences
$query = "SELECT * FROM conferences ORDER BY event_date ASC";
$result = mysqli_query($conn, $query);
?>

<style>
    body {
        margin: 0;
        padding: 0;
        background-color: #f3f4f6;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
        max-width: 1200px;
        margin: auto;
        padding: 40px 20px;
    }

    .header {
        text-align: center;
        margin-bottom: 30px;
    }

    .header h1 {
        font-size: 2.5rem;
        color: #1f2937;
        margin-bottom: 10px;
    }

    .header p {
        font-size: 1rem;
        color: #4b5563;
    }

    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 25px;
    }

    .card {
        background-color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    .card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }

    .card-content {
        padding: 1.2rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .card-title {
        font-size: 1.2rem;
        font-weight: bold;
        color: #111827;
    }

    .card-info {
        font-size: 0.9rem;
        color: #6b7280;
    }

    .card-description {
        font-size: 0.95rem;
        color: #374151;
    }

    .register-btn {
        margin-top: 1rem;
        background-color: #3b82f6;
        color: #fff;
        padding: 0.5rem 1rem;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        transition: background-color 0.3s ease;
        width: fit-content;
    }

    .register-btn:hover {
        background-color: #2563eb;
    }
</style>

<div class="container">
    <div class="header">
        <h1>📢 Call for Papers</h1>
        <p>Explore and register for upcoming conferences and submit your research work.</p>
    </div>

    <div class="card-grid">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <?php
                    $imagePath = !empty($row['image']) 
                        ? 'uploads/conference_images/' . htmlspecialchars($row['image']) 
                        : 'assests/Images/campus.jpg';
                ?>
                <div class="card">
                    <img src="<?php echo $imagePath; ?>" alt="Conference Image">
                    <div class="card-content">
                        <div class="card-title"><?php echo htmlspecialchars($row['title']); ?></div>
                        <div class="card-info">
                            📅 <?php echo date("F j, Y", strtotime($row['event_date'])); ?><br>
                            📍 <?php echo htmlspecialchars($row['location']); ?>
                        </div>
                        <div class="card-description">
                            <?php echo htmlspecialchars($row['description']); ?>
                        </div>
                        <a class="register-btn" href="login.php">Register</a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No conferences available at the moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php include("includes/footer.php"); ?>
