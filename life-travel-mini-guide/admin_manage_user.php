
<?php
session_start();

// Protect the admin dashboard
//  if (
//     !isset($_SESSION["is_admin"]) ||
//     $_SESSION["is_admin"] !== true ||
//     !isset($_SESSION["adminUsername"]) ||
//     $_SESSION["adminUsername"] !== "yashica_3011"
// ) {
//     header("Location: login.php");
//     exit();
// }

// Database connection
$conn = new PDO(
    "mysql:host=localhost;dbname=life-travel-guide;charset=utf8mb4",
    "root",
    ""
);

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Count all registered users
$stmt = $conn->query("SELECT COUNT(*) FROM users");
$totalUsers = $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | Life & Travel Mini Guide</title>

<link href="style.css" rel="stylesheet">



</head>

<body>

<header>

    <h1>Life & Travel</h1>

    <p>Your little guide to a beautiful life and memorable journeys</p>

</header>

<nav>

    <a href="index.php">Home</a>

   

    <a href="logout.php">Logout</a>

</nav>

<div class="container">

    <div class="welcome">

        <h2>Welcome, Administrator!</h2>

        <p>
            You are now in the administration panel of Life & Travel Mini Guide.
            Manage registered users and keep travel information updated.
        </p>

    </div>

    <div class="stats">

        <div class="stat-card">

            <h3>Total Registered Users</h3>

            <div class="number">
                <?php echo $totalUsers; ?>
            </div>

        </div>

    </div>

    <h2 class="section-title">Administration Panel</h2>

    <div class="dashboard-grid">

        <div class="dashboard-card">

            <div class="symbol">👥</div>

            <h3>Manage Users</h3>

            <p>
                View all registered users and their details,
                excluding passwords.
            </p>

            <a href="dashboard.php">Dashboard</a>

    </div>

        <div class="dashboard-card">

            <div class="symbol">➕</div>

            <h3>Add New Destination</h3>

            <p>
                Publish a new destination with descriptions
                and attractive photographs.
            </p>

            <a href="add_trip.php">Add Destination</a>

        </div>

    </div>

</div>

<footer>

    © 2026 Life & Travel Mini Guide | Admin Panel

</footer>
<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    background: linear-gradient(135deg, #e9e3f7, #fff9f0);
  
    font-family: 'Libre Baskerville', serif;
    color: #263451;
}

/* Header */

header {
    text-align: center;
    padding: 30px 15px 20px;
}

header h1 {
    font-family: 'Great Vibes', cursive;
    font-size: 55px;
}

header p {
    font-size: 13px;
    margin-top: 5px;
}

/* Navigation */

nav {
    display: flex;
    justify-content: left;
    flex-wrap: wrap;
    gap: 12px;
    padding: 15px;
    margin: 10px auto 35px;
    width: 90%;
    max-width: 850px;
    background: rgba(255,255,255,0.55);
    border-radius: 40px;
}

nav a {
    text-decoration: none;
    color: #263451;
    padding: 10px 30px;
    border-radius: 25px;
    font-size: 25px;
    font-family:'Great vibe' , cursive;
}

nav a:hover,
nav a.active {
    background: #263451;
    color: white;
}

/* Main Container */

.container {
    width: 90%;
    max-width: 1050px;
    margin: auto;
}

/* Welcome Section */

.welcome {
    text-align: center;
    margin-bottom: 35px;
}

.welcome h2 {
    font-size: 27px;
    margin-bottom: 12px;
}

.welcome p {
    font-size: 13px;
    color: #666;
    line-height: 1.8;
}

/* Statistics */

.stats {
    display: flex;
    justify-content: center;
    margin-bottom: 35px;
}

.stat-card {
    width: 260px;
    padding: 25px;
    text-align: center;
    background: rgba(255,255,255,0.85);
    border-radius: 18px;
    box-shadow: 0 6px 20px rgba(38,52,81,0.10);
}

.stat-card h3 {
    font-size: 13px;
    margin-bottom: 15px;
}

.stat-card .number {
    font-size: 35px;
    font-weight: bold;
}

/* Dashboard Cards */

.section-title {
    text-align: center;
    font-size: 21px;
    margin-bottom: 25px;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 22px;
}

.dashboard-card {
    background: rgba(255,255,255,0.85);
    padding: 28px 20px;
    border-radius: 18px;
    text-align: center;
    box-shadow: 0 6px 20px rgba(38,52,81,0.10);
    transition: 0.3s;
}

.dashboard-card:hover {
    transform: translateY(-5px);
}

.dashboard-card .symbol {
    font-size: 35px;
    margin-bottom: 15px;
}

.dashboard-card h3 {
    font-size: 16px;
    margin-bottom: 12px;
}

.dashboard-card p {
    font-size: 11px;
    line-height: 1.7;
    color: #777;
    margin-bottom: 20px;
}

.dashboard-card a {
    display: inline-block;
    background: #263451;
    color: white;
    text-decoration: none;
    padding: 11px 20px;
    border-radius: 25px;
    font-size: 11px;
}

.dashboard-card a:hover {
    background: #405477;
}

/* Footer */

footer {
    text-align: center;
    padding: 35px 15px;
    margin-top: 30px;
    color: #777;
    font-size: 11px;
}

@media(max-width: 500px) {

    header h1 {
        font-size: 45px;
    }

    .welcome h2 {
        font-size: 22px;
    }

}

</style>

</body>
</html>
