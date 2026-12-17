
<?php
session_start();

// Check whether the administrator is logged in
// if (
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

// Search functionality
$search = trim($_GET["search"] ?? "");

// Fetch registered users
$sql = "SELECT * FROM users";

if ($search !== "") {
    $sql .= " WHERE username LIKE :search
              OR full_name LIKE :search
              OR email LIKE :search";
}

$sql .= " ORDER BY username ASC";

$stmt = $conn->prepare($sql);

if ($search !== "") {
    $stmt->execute([
        ":search" => "%" . $search . "%"
    ]);
} else {
    $stmt->execute();
}

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Users | Life & Travel Mini Guide</title>

<link href="style.css" rel="stylesheet">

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
    justify-content: center;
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
    padding: 10px 18px;
    border-radius: 25px;
    font-size: 12px;
}

nav a:hover,
nav a.active {
    background: #263451;
    color: white;
}

/* Main Container */

.container {
    width: 94%;
    max-width: 1200px;
    margin: auto;
}

.page-heading {
    text-align: center;
    margin-bottom: 25px;
}

.page-heading h2 {
    font-size: 25px;
    margin-bottom: 12px;
}

.page-heading p {
    color: #777;
    font-size: 12px;
}

/* User Count */

.user-count {
    text-align: center;
    margin-bottom: 25px;
    background: rgba(255,255,255,0.85);
    padding: 20px;
    border-radius: 15px;
}

.user-count strong {
    font-size: 30px;
    display: block;
    margin-top: 8px;
}

/* Search */

.search-box {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 25px;
}

.search-box input {
    width: 350px;
    max-width: 70%;
    padding: 12px 15px;
    border: 1px solid #d4cde2;
    border-radius: 25px;
    outline: none;
    font-family: inherit;
}

.search-box button {
    padding: 12px 20px;
    background: #263451;
    color: white;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-family: inherit;
}

/* Table */

.table-container {
    width: 100%;
    overflow-x: auto;
    background: rgba(255,255,255,0.85);
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(38,52,81,0.10);
}

table {
    width: 100%;
    min-width: 1000px;
    border-collapse: collapse;
}

th, td {
    padding: 15px 12px;
    text-align: center;
    border-bottom: 1px solid #e8e3ef;
    font-size: 12px;
}

th {
    background: #263451;
    color: white;
}

tr:hover td {
    background: #f4f0fa;
}

/* Profile Image */

.profile-img {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #d4cde2;
}

.no-image {
    color: #999;
    font-size: 11px;
}

/* Empty Result */

.no-users {
    text-align: center;
    padding: 30px;
    color: #777;
    font-size: 13px;
}

/* Footer */

footer {
    text-align: center;
    padding: 35px 15px;
    margin-top: 30px;
    color: #777;
    font-size: 11px;
}

@media(max-width: 600px) {

    header h1 {
        font-size: 45px;
    }

    .page-heading h2 {
        font-size: 21px;
    }

}

</style>

</head>

<body>

<header>

   <span class="brand-script"> <h1>Life & Travel</h1></span>

    <p>Your little guide to a beautiful life and memorable journeys</p>

</header>

<nav>

    <a href="index.php">Home</a>

    <a href="dashboard.php">Dashboard</a>

   

   

    <a href="logout.php">Logout</a>

</nav>

<div class="container">

    <div class="page-heading">

        <h2>Registered Users</h2>

        <p>
            View and manage the members of Life & Travel Mini Guide.
        </p>

    </div>

    <div class="user-count">

        Total Registered Users

        <strong><?php echo count($users); ?></strong>

    </div>


    <!-- Users Table -->

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>Profile Picture</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Nationality</th>
                    <th>Date of Birth</th>
                    <th>Address</th>

                </tr>

            </thead>

            <tbody>

                <?php if (count($users) > 0) { ?>

                    <?php foreach ($users as $user) { ?>

                        <tr>

                            <td>

                                <?php if (!empty($user["profile_image"])) { ?>

                                    <img
                                        src="<?php echo htmlspecialchars($user["profile_image"]); ?>"
                                        
                                        class="profile-img"
                                        alt="Profile Picture"
                                    >

                                <?php } else { ?>

                                    <span class="no-image">No Image</span>

                                <?php } ?>

                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["username"] ?? ""); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["full_name"] ?? ""); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["email"] ?? ""); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["phone"] ?? ""); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["nationality"] ?? ""); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["date_of_birth"] ?? ""); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["address"] ?? ""); ?>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>

                        <td colspan="8" class="no-users">
                            No registered users found.
                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<footer>

    © 2026 Life & Travel Mini Guide | Admin Panel

</footer>

</body>
</html>
