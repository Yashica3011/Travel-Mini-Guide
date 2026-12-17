
<?php
session_start();

// Check whether the user is logged in
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = new PDO(
    "mysql:host=localhost;dbname=life-travel-guide;charset=utf8mb4",
    "root",
    ""
);

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get the logged-in user's details
$username = $_SESSION["username"];

$sql = "SELECT username, full_name, phone, email, profile_image
        FROM users WHERE username = ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$username]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit();
}
// Get all destinations or search for a particular destination
$search = trim($_GET["search"] ?? "");

if ($search !== "") {

    $sql = "SELECT * FROM trips
            WHERE title LIKE ?
            OR location LIKE ?
            OR category LIKE ?
            OR description LIKE ?
            ORDER BY trip_id DESC";

    $stmt = $conn->prepare($sql);

    $searchTerm = "%" . $search . "%";

    $stmt->execute([
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $searchTerm
    ]);

} else {

    $sql = "SELECT * FROM trips ORDER BY trip_id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

}

$destinations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Welcome | Life & Travel Mini Guide</title>

<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
   background: linear-gradient(
               -90deg,
        #be81df 0%,
        #f7f1f5 43%,
        #edae50 100%
            );
    font-family: 'Libre Baskerville', serif;
    color: #263451;
}

/* Header */

header {
    text-align: center;
    padding: 30px 15px 15px;
}

header h1 {
    font-family: 'Great Vibes', cursive;
    font-size: 55px;
}

header p {
    font-size: 13px;
    margin-top: 5px;
}
/* Search Bar */

.search-container {
    width: 90%;
    max-width: 650px;
    margin: 15px auto 20px;
}

.search-form {
    display: flex;
    align-items: center;
    background: rgba(255,255,255,0.85);
    border: 1px solid #ded6eb;
    border-radius: 35px;
    padding: 7px 8px 7px 20px;
    box-shadow: 0 5px 15px rgba(38,52,81,0.08);
}

.search-form input {
    flex: 1;
    min-width: 0;
    border: none;
    outline: none;
    background: transparent;
    padding: 12px 8px;
    font-family: 'Libre Baskerville', serif;
    font-size: 13px;
    color: #263451;
}

.search-form input::placeholder {
    color: #999;
}

.search-form button {
    border: none;
    background: #263451;
    color: white;
    padding: 12px 22px;
    border-radius: 25px;
    cursor: pointer;
    font-family: 'Libre Baskerville', serif;
}

.search-form button:hover {
    background: #405477;
}
/* Navigation bar */

nav {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    padding: 15px;
    margin: 10px auto 35px;
    width: 90%;
    max-width: 700px;
    background: rgba(255,255,255,0.55);
    border-radius: 40px;
}

nav a,
.profile-button {
    text-decoration: none;
    color: #263451;
    padding: 10px 20px;
    border-radius: 25px;
    font-size: 13px;
    font-family: inherit;
    border: none;
    background: transparent;
    cursor: pointer;
}

nav a:hover,
.profile-button:hover,
nav a.active {
    background: #263451;
    color: white;
}

/* Profile dropdown */

.profile-menu {
    position: relative;
}

.profile-card {
    display: none;
    position: absolute;
    top: 48px;
    right: 0;
    width: 200px;
    padding: 22px;
    background: white;
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(38,52,81,0.18);
    z-index: 100;
    text-align: center;
}

.profile-card.show {
    display: block;
}

.profile-card img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #e9e3f7;
    margin-bottom: 12px;
}

.profile-card h3 {
    margin-bottom: 15px;
    font-size: 18px;
}

.profile-details {
    text-align: left;
    font-size: 12px;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.profile-details p {
    margin-top: 9px;
}

.profile-details strong {
    color: #263451;
}

/* Empty body area for now */

/* Destination section */

main {
    width: 90%;
    max-width: 1200px;
    margin: 0 auto 40px;
    min-height: 250px;
}

.section-heading {
    text-align: center;
    margin-bottom: 30px;
}

.section-heading h2 {
    font-size: 28px;
    margin-bottom: 12px;
}

.section-heading p {
    font-size: 13px;
    color: #777;
    line-height: 1.8;
}

/* Destination grid */

.destination-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 2fr));
    gap: 25px;
}

/* Destination card */


/* Destination grid */

.destination-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 25px;
    align-items: stretch;
}

/* Destination card */

.destination-card {
    width: 100%;
    min-height: 370px;
    display: flex;
    flex-direction: column;
    background: rgba(255,255,255,0.95);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(38,52,81,0.10);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.destination-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(38,52,81,0.16);
}

/* Photograph - upper half */

.destination-card img {
    width: 100%;
    height: 165px;
    object-fit: cover;
    display: block;
    flex-shrink:0;
}

/* Destination information - lower half */

.destination-info {
    padding: 22px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.destination-info h3 {
    font-size: 16px;
    margin-bottom: 8px;
}

.destination-location {
    font-size: 18px;
    color: #777;
    margin-bottom: 10px;
    line-height: 1.6;
}

.destination-category {
    display: inline-block;
    align-self: flex-start;
    background: #e9e3f7;
    color: #263451;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 15px;
    margin-bottom: 10px;
}

.destination-description {
    font-size: 13px;
    line-height: 1.8;
    color: #555;
    margin-bottom: 12px;
    overflow-wrap: anywhere;

    /* Show only three lines */
    display: block;
    overflow: visible;
}

.destination-budget {
    font-size: 11px;
    font-weight: bold;
    color: #263451;
    padding-top: 10px;
    margin-top: auto;
    border-top: 1px solid #eee;

    overflow:visible;
}

.no-destinations {
    text-align: center;
    background: rgba(255,255,255,0.75);
    padding: 35px 20px;
    border-radius: 15px;
    font-size: 13px;
    line-height: 1.8;
    color: #777;
}

/* Responsive layout */

@media (max-width: 1100px) {
    .destination-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 800px) {
    .destination-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 520px) {
    .destination-grid {
        grid-template-columns: 1fr;
    }

    .destination-card {
        min-height: 0;
    }

    .destination-card img {
        height: 200px;
    }
}


/* Footer */

footer {
    text-align: center;
    padding: 25px;
    font-size: 11px;
    color: #777;
}

@media (max-width: 480px) {
    header h1 {
        font-size: 45px;
    }

    nav {
        gap: 5px;
    }

    nav a,
    .profile-button {
        padding: 10px 13px;
        font-size: 12px;
    }

    .profile-card {
        right: -70px;
        width: 280px;
    }
}

</style>
</head>

<body>

<!-- Website Header -->

<header>
    <h1>Life & Travel</h1>

    <p>
        Your little guide to a beautiful life and memorable journeys
    </p>
</header>


<!-- Search Bar -->

<div class="search-container">

    <form class="search-form" method="GET" action="welcome.php">

        <input
            type="search"
            name="search"
            placeholder="Search destinations, trips, places..."
            value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
        >

        <button type="submit">Search</button>

    </form>

</div>


<!-- Navigation Bar -->

<nav>

    <a href="index.php" class="active">Home</a>

    <div class="profile-menu">

        <button
            type="button"
            class="profile-button"
            onclick="toggleProfile()">
            Profile
        </button>

        <!-- Profile Details -->

        <div class="profile-card" id="profileCard">

            <?php if (!empty($user["profile_image"])) { ?>

                <img
                    src="<?php echo htmlspecialchars($user["profile_image"]); ?>"
                    alt="Profile Picture">

            <?php } else { ?>

                <p>No profile picture uploaded</p>

            <?php } ?>

            <h3>
                <?php echo htmlspecialchars($user["full_name"]); ?>
            </h3>

            <div class="profile-details">

                <p>
                    <strong>Username:</strong>
                    <?php echo htmlspecialchars($user["username"]); ?>
                </p>

                <p>
                    <strong>Phone:</strong>
                    <?php echo htmlspecialchars($user["phone"]); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($user["email"]); ?>
                </p>

            </div>

        </div>

    </div>

    <a href="logout.php">Logout</a>

</nav>

<!-- Body section will be designed later -->

<!-- Destination Body Section -->

<main>


    <?php if (count($destinations) > 0) { ?>

        <div class="destination-grid">

            <?php foreach ($destinations as $destination) { ?>

                <div class="destination-card">

                    <?php if (!empty($destination["image"])) { ?>

                        <img
                            src="<?php echo htmlspecialchars(basename($destination["image"])); ?>"
                            alt="<?php echo htmlspecialchars($destination["title"]); ?>"
                        >

                    <?php } ?>

                    <div class="destination-info">

                        <h3>
                            <?php echo htmlspecialchars($destination["title"]); ?>
                        </h3>

                        <p class="destination-location">
                            <strong>Location:</strong>
                            <?php echo htmlspecialchars($destination["location"]); ?>
                        </p>

                        <?php if (!empty($destination["category"])) { ?>

                            <span class="destination-category">
                                <?php echo htmlspecialchars($destination["category"]); ?>
                            </span>

                        <?php } ?>

                        <p class="destination-description">
                            <?php echo nl2br(htmlspecialchars($destination["description"])); ?>
                        </p>

                        <?php if (!empty($destination["estimated_budget"])) { ?>

                            <p class="destination-budget">
                                Estimated Budget:
                                <?php echo htmlspecialchars($destination["estimated_budget"]); ?>
                            </p>

                        <?php } ?>

                    </div>

                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="no-destinations">

            <?php if ($search !== "") { ?>

                No destinations found for
                "<?php echo htmlspecialchars($search); ?>".
                Try searching for another destination.

            <?php } else { ?>

                No destinations have been added yet.
                Please visit again soon!

            <?php } ?>

        </div>

    <?php } ?>

</main>

<footer>
    © 2026 Life & Travel Mini Guide
</footer>

<script>

function toggleProfile() {

    const profile = document.getElementById("profileCard");

    profile.classList.toggle("show");

}

// Close profile card when clicking outside it

document.addEventListener("click", function(event) {

    const menu = document.querySelector(".profile-menu");
    const profile = document.getElementById("profileCard");

    if (!menu.contains(event.target)) {
        profile.classList.remove("show");
    }

});

</script>

</body>
</html>
