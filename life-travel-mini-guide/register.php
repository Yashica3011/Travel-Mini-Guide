<?php
session_start();

// DATABASE CONNECTION
$host = "localhost";
$dbname = "life-travel-guide";
$dbUsername = "root";
$dbPassword = "";

try {

    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbUsername,
        $dbPassword
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    die("Database connection failed: " . $e->getMessage());

}
// MESSAGE VARIABLES
$message = "";
$messageType = "";

// REGISTRATION PROCESS
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = $_POST["date_of_birth"] ?? "";
    $gender = $_POST["gender"] ?? "";
    $nationality = trim($_POST["nationality"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $profile_image = $_POST["profile_image"] ?? "";


    if ($username==""||
        $full_name == "" ||
        $email == "" ||
        $password == "" ||
        $confirm_password == ""||$phone ==""||$gender ==""||$city ==""
    ) {
        $message = "Please fill in all required fields.";
        

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
      

    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
       
    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
        

    } else {

        try {
            // CHECK IF EMAIL ALREADY EXISTS
            $check = $conn->prepare(
                "SELECT username FROM users WHERE email = ?"
            );

            $check->execute([$email]);

            if ($check->fetch()) {

                $message = "This email is already registered.";
                $messageType = "error";

            } 
            //CHECK IF USERNAME ALREADY EXIST
            $checkusername = $conn->prepare(
                "SELECT username FROM users WHERE username= ?"
            );
            $checkusername->execute([$username]);
            if ($checkusername->fetch()){
                $message="This username is already taken.Please choose another username";
               
            }

            else {

                // HASH THE PASSWORD
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // INSERT USER DETAILS
                $sql = "INSERT INTO users
                    (username,full_name, email, phone, password,
                     date_of_birth, gender, nationality, city,profile_image)
                    VALUES (?,?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $conn->prepare($sql);

                $stmt->execute([
                    $username,
                    $full_name,
                    $email,
                    $phone,
                    $hashedPassword,
                    $dob ,
                    $gender ,
                    $nationality ,
                    $city, 
                    $profile_image
                ]);

                $message = "Congratulations! Your account has been created successfully.";
                $messageType = "success";
            }

        } catch (PDOException $e) {

          
        if (strpos($e->getMessage(), 'email') !== false) {
            $message = "This email is already registered.";
        }
        elseif (strpos($e->getMessage(), 'username') !== false) {
            $message = "This username is already taken. Please choose another.";
        }
            else {
                $message = "Registration failed. Please check your database table.";
            }

            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Registration | Life & Travel Mini Guide</title>

    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Libre+Baskerville&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styleregister.css">
</head>

<body>

<!-- HEADER -->
<header>

    <div class="logo">
        <span class="plane">✈</span>

        <div>
            <h2>Life & Travel</h2>
            <p>Mini Guide</p>
        </div>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="user.php" class="active">User</a>
        <a href="admin_login.php">Admin</a>
    </nav>

</header>

<!-- HEADING -->
<section class="heading">

    <h1>Welcome, Traveller!</h1>

    <h2>Create Your Account</h2>

    <p>Join us and begin your journey of exploration.</p>

</section>

<!-- REGISTRATION FORM -->
<div class="registration-card">

    <h3>User Registration</h3>

    <?php if ($message != ""): ?>
        <div class="<?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form action="register.php" method="POST">

        <div class="form-row">
            <div class="form-group">
    <label>Username</label>
    <input
        type="text"
        name="username"
        placeholder="Choose a username"
        required
        minlength="3"
        maxlength="50"
    >
    </div>

            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="full_name"
                       maxlength="100" required>
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email"
                       maxlength="150" required>
            </div>

        </div>

        <div class="form-row">

            <div class="form-group">
                <label>Phone Number *</label>
                <input type="tel" name="phone" maxlength="20" required>
            </div>

            <div class="form-group">
                <label>Date of Birth *</label>
                <input type="date" name="date_of_birth" required>
            </div>

        </div>

        <div class="form-row">

            <div class="form-group">
                <label>Gender *</label>
                
                <select name="gender" required >
                    <option value="">Select Gender</option>
                    <option value="Female">Female</option>
                    <option value="Male">Male</option>
                    <option value="Other">Other</option>
                    <option value="Prefer not to say">Prefer not to say</option>
                </select>
                
            </div>

            <div class="form-group">
                <label>Nationality *</label>
                <input type="text" name="nationality"
                       maxlength="100" required>
            </div>

        </div>
        <div class="form-row">

        <div class="form-group">
            <label>City *</label>
            <input type="text" name="city" maxlength="100" required>
        </div>
             <div class="form-group">
                <label>Upload Profile Picture</label>

    <input type="file"
           name="profile_image"
           accept="jpeg,png,webp">
    </div>
    </div>
        <div class="form-row">

            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password"
                       minlength="8" required>
            </div>

            <div class="form-group">
                <label>Confirm Password *</label>
                <input type="password" name="confirm_password"
                       minlength="8" required>
            </div>

        </div>

        <button type="submit" class="register-button">
            Create My Account
        </button>

    </form>

    <a href="user.php" class="back-link">
        ← Back to User Portal
    </a>

</div>

</body>
</html>
