<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Santa's Cookie Collection Log </title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(to bottom, #fff8e1, #ffe082);
        color: #333;
        margin: 0;
        padding: 20px;
    }
    h1 {
        text-align: center;
        color: #c62828;
        text-shadow: 1px 1px gold;
        margin-bottom: 30px;
    }
    form {
        background-color: #fff;
        border: 3px solid #c62828;
        border-radius: 10px;
        padding: 20px;
        max-width: 600px;
        margin: 0 auto 30px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    label {
        font-weight: bold;
        color: #2e7d32;
    }
    textarea, select, input[type="file"], input[type="date"] {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-sizing: border-box;
        resize: vertical;
    }
    input[type="submit"] {
        background-color: #c62828;
        color: white;
        padding: 10px 15px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
    }
    input[type="submit"]:hover {
        background-color: #b71c1c;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
    th {
        background-color: #2e7d32;
        color: white;
        padding: 10px;
        text-align: left;
    }
    td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        vertical-align: middle;
    }
    tr:hover {
        background-color: #f9fbe7;
    }
    .actions a {
        color: #c62828;
        text-decoration: none;
        font-weight: bold;
        margin-right: 10px;
    }
    .actions a:hover {
        text-decoration: underline;
    }
   
    .message {
        max-width: 600px;
        margin: 10px auto;
        text-align: center;
        padding: 10px;
        border-radius: 6px;
    }
    .success { background-color: #d4edda; color: #155724; }
    .error { background-color: #f8d7da; color: #721c24; }
</style>
</head>
<body>

<h1>🎅 Santa's Cookie Collection Log 🍪</h1>

<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cookie";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

// Create table if not exists
$sql = "CREATE TABLE IF NOT EXISTS cookies (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name TEXT NOT NULL,
    type TEXT,
    notes TEXT,
    rating INT,
    date_baked DATE,
    image VARCHAR(255)
)";
mysqli_query($conn, $sql);

$message = "";

// Handle new record
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create'])) {
    $name = htmlspecialchars($_POST['name']);
    $type = htmlspecialchars($_POST['type']);
    $notes = htmlspecialchars($_POST['notes']);
    $rating = intval($_POST['rating']);
    $date_baked = $_POST['date_baked'];
    $imagePath = "";

    if (!empty($name) && !empty($type) && $rating > 0 && !empty($date_baked)) {
        $sql = "INSERT INTO cookies (name, type, notes, rating, date_baked, image) 
                VALUES ('$name', '$type', '$notes', '$rating', '$date_baked', '$imagePath')";
        if (mysqli_query($conn, $sql)) {
            $message = "<div class='message success'> New cookie added successfully!</div>";
        } else {
            $message = "<div class='message error'>Error adding cookie.</div>";
        }
    } else {
        $message = "<div class='message error'>Please fill in all fields.</div>";
    }
}

// Delete record
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM cookies WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        $message = "<div class='message success'>Cookie deleted successfully!</div>";
    } else {
        $message = "<div class='message error'>Error deleting cookie.</div>";
    }
}
?>

<?php echo $message; ?>

<form action="" method="post" enctype="multipart/form-data">
    <input type="hidden" name="create" value="1">
    
    <label>Cookie Name:</label>
    <textarea name="name" rows="2" placeholder="e.g. Gingerbread Men"></textarea>

    <label>Cookie Type:</label>
    <textarea name="type" rows="2" placeholder="e.g. Sugar Cookie, Shortbread, Peppermint Bark"></textarea>

    <label>Special Notes:</label>
    <textarea name="notes" rows="3" placeholder="Describe the cookie... taste, shape, who loved it, etc."></textarea>

    <label>Rating (1–5 Stars):</label>
    <select name="rating">
        <option value="">Select</option>
        <?php for ($i=1; $i<=5; $i++) echo "<option value='$i'>$i ⭐</option>"; ?>
    </select>

    <label>Date Baked:</label>
    <input type="date" name="date_baked">

   

    <input type="submit" value="Add Cookie ">
</form>

<table>
    <tr>
        <th>#</th>
        <th>Picture</th>
        <th>Name</th>
        <th>Type</th>
        <th>Notes</th>
        <th>Rating</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>
    <?php
    $sql = "SELECT * FROM cookies ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    $r = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$r}</td>
                <td>";
        if ($row['image']) {
            echo "<img src='{$row['image']}' class='cookie-pic'>";
        } else {
            echo "🎁";
        }
        echo "</td>
                <td>{$row['name']}</td>
                <td>{$row['type']}</td>
                <td>{$row['notes']}</td>
                <td>{$row['rating']} ⭐</td>
                <td>{$row['date_baked']}</td>
                <td class='actions'>
                    <a href='?id={$row['id']}'>Delete</a>
                </td>
              </tr>";
        $r++;
    }
    ?>
</table>

</body>
</html>
