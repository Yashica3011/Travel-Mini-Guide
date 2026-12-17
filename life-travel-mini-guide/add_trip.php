<?php
session_start();

// Allow only the one authorized administrator
// if (
//     !isset($_SESSION["is_admin"]) ||
//     $_SESSION["is_admin"] !== true ||
//     ($_SESSION["adminUsername"] ?? "") !== "yashica_3011"
// ) {
//     header("Location: login.php");
//     exit();
// }

$message = "";
$messageType = "";

try {
    // Database connection
    $conn = new PDO(
        "mysql:host=localhost;dbname=life-travel-guide;charset=utf8mb4",
        "root",
        ""
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $trip_Id = trim($_POST["trip_id"] ?? "");
        $title = trim($_POST["title"] ?? "");
        $location = trim($_POST["location"] ?? "");
        $category = trim($_POST["category"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $budget = trim($_POST["estimated_budget"] ?? "");

        $destination = "";
        $imageName = "";

        // Check required fields
        if ($trip_Id === "" || $title === "" || $location === "" || $description === "") {
            $message = "Please fill in all required fields.";
            $messageType = "error";
        } elseif (!isset($_FILES["image"]) || $_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
            $errCode = $_FILES["image"]["error"] ?? -1;
            $message = "Image upload failed (error code: " . $errCode . "). Please choose a file and try again.";
            $messageType = "error";
        } else {
            $allowedExtensions = ["jpg", "jpeg", "png", "webp"];
            $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExtensions, true)) {
                $message = "Only JPG, JPEG, PNG, and WEBP images are allowed.";
                $messageType = "error";
            } else {
                // Save directly in the current directory without creating any new folder
                $imageName = uniqid("trip_", true) . "." . $ext;
                $destination = __DIR__ . DIRECTORY_SEPARATOR . $imageName;

                if (!move_uploaded_file($_FILES["image"]["tmp_name"], $destination)) {
                    $message = "Image upload failed. Please try again.";
                    $messageType = "error";
                } else {
                    try {
                        // Save destination details in database
                        $sql = "INSERT INTO trips
                            (trip_id, title, location, category, description,
                             estimated_budget, image)
                            VALUES (?, ?, ?, ?, ?, ?, ?)";

                        $stmt = $conn->prepare($sql);

                        $stmt->execute([
                            $trip_Id,
                            $title,
                            $location,
                            $category,
                            $description,
                            $budget,
                            $imageName
                        ]);

                        $message = "Destination added successfully!";
                        $messageType = "success";
                    } catch (PDOException $e) {
                        // Remove uploaded image if database save fails
                        if ($destination !== "" && file_exists($destination)) {
                            unlink($destination);
                        }

                        throw $e;
                    }
                }
            }
        }
    }
} catch (Throwable $e) {
    $message = "Something went wrong: " . $e->getMessage();
    $messageType = "error";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Add Destination | Life & Travel Mini Guide</title>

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

.container {
    width: 90%;
    max-width: 650px;
    margin: auto;
    padding: 32px;
    background: rgba(255,255,255,0.88);
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(38,52,81,0.10);
}

.container h2 {
    text-align: center;
    font-size: 25px;
    margin-bottom: 12px;
}

.subtitle {
    text-align: center;
    color: #777;
    font-size: 12px;
    line-height: 1.7;
    margin-bottom: 25px;
}

label {
    display: block;
    font-size: 13px;
    margin: 17px 0 8px;
}

input,
select,
textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #d4cde2;
    border-radius: 9px;
    outline: none;
    font-family: inherit;
    font-size: 13px;
    color: #263451;
    background: white;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #263451;
}

textarea {
    min-height: 130px;
    resize: vertical;
    line-height: 1.7;
}

input[type="file"] {
    background: #faf8fd;
}


.message {
    padding: 12px;
    margin-bottom: 18px;
    border-radius: 8px;
    text-align: center;
    font-size: 12px;
}

.success {
    background: #e5f4e8;
    color: #246b36;
}

.error {
    background: #fce8e6;
    color: #a12622;
}

.submit-button {
    width: 100%;
    padding: 14px;
    margin-top: 25px;
    background: #263451;
    color: white;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-family: inherit;
    font-size: 13px;
}

.submit-button:hover {
    background: #405477;
}

.back-link {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #263451;
    text-decoration: none;
    font-size: 12px;
}

footer {
    text-align: center;
    padding: 30px 15px;
    color: #777;
    font-size: 11px;
}

@media(max-width: 500px) {
    header h1 {
        font-size: 45px;
    }

    .container {
        padding: 22px;
    }
}

</style>

</head>

<body>

<header>
    <h1>Life & Travel</h1>
    <p>Your little guide to a beautiful life and memorable journeys</p>
</header>

<nav>
    <a href="../index.php">Home</a>
    <a href="dashboard.php">Dashboard</a>

    <a href="add_trip.php" class="active">Add Destination</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

    <h2>Add a New Destination</h2>

    <p class="subtitle">
        Share a beautiful place with the visitors of Life & Travel Mini Guide.
    </p>

    <?php if ($message !== "") { ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <form method="POST" action="add_trip.php" enctype="multipart/form-data">
        <label>Destination ID*</label>
        <input type="text"
                name="trip_id"
                required>
        <label>Destination Name *</label>
        <input
            type="text"
            name="title"
            placeholder="Example: Manali"
            maxlength="150"
            required
        >

        <label>Location *</label>
        <input
            type="text"
            name="location"
            placeholder="Example: Himachal Pradesh, India"
            maxlength="150"
            required
        >

        <label>Destination Category</label>
       <div class ="checkbox-group">
            <label><input type="checkbox" name="category[]" value="Mountains"> Mountains</label>
           <label><input type="checkbox" name="category[]" value="Beaches"> Beaches</label>
            <label><input type="checkbox" name="category[]" value="Historical Places"> Historical Places</label>
            <label><input type="checkbox" name="category[]" value="Adventure"> Adventure</label>
            <label><input type="checkbox" name="category[]" value="Nature"> Nature</label>
            <label><input type="checkbox" name="category[]" value="Religious Places"> Religious Places</label>
            <label><input type="checkbox" name="category[]" value="Other"> Other</label>
        </div>

        <label>Destination Description *</label>
        <textarea
            name="description"
            placeholder="Write about the destination, attractions, activities, food and travel tips..."
            required
        ></textarea>

        <label>Estimated Budget</label>
        <input
            type="text"
            name="estimated_budget"
            placeholder="Example: ₹5,000 - ₹8,000 per person"
        >

        <label>Destination Photograph *</label>
        <input
            type="file"
            name="image"
            accept=".jpg,.jpeg,.png,.webp"
            required
        >

        <button type="submit" class="submit-button">
            Add Destination
        </button>

    </form>

    <a href="dashboard.php" class="back-link">
        ← Back to Admin Dashboard
    </a>

</div>

<footer>
    © 2026 Life & Travel Mini Guide
</footer>

</body>
</html>