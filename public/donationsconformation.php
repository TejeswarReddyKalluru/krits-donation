<?php
// Database configuration
#include db_config.php
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Retrieve JSON data from the request body
$data = json_decode(file_get_contents("php://input"), true);

// Assign the received data to variables
$amount = $data['amount'];
$plate = $data['plate'] ? 100 : 0; // Assign 100 if selected, otherwise 0
$citizenship = $data['citizenship'];
$title = $data['title'];
$name = $data['name'];
$birthdate = $data['birthdate'];
$email = $data['email'];
$whatsapp = $data['whatsapp'];
$alternate_mobile = $data['alternate_mobile'];
$pan = $data['pan'];
$address = $data['address'];
$pin = $data['pin'];
$state = $data['state'];
$city = $data['city'];

// SQL to insert data into the donations table
$sql = "INSERT INTO donations (
            amount, plate, citizenship, title, name, birthdate, email, whatsapp, 
            alternate_mobile, pan, address, pin, state, city
        ) VALUES (
            :amount, :plate, :citizenship, :title, :name, :birthdate, :email, :whatsapp, 
            :alternate_mobile, :pan, :address, :pin, :state, :city
        )";

try {
    // Prepare statement
    $stmt = $conn->prepare($sql);

    // Bind parameters
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':plate', $plate);
    $stmt->bindParam(':citizenship', $citizenship);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':birthdate', $birthdate);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':whatsapp', $whatsapp);
    $stmt->bindParam(':alternate_mobile', $alternate_mobile);
    $stmt->bindParam(':pan', $pan);
    $stmt->bindParam(':address', $address);
    $stmt->bindParam(':pin', $pin);
    $stmt->bindParam(':state', $state);
    $stmt->bindParam(':city', $city);

    // Execute statement
    $stmt->execute();
    echo "Donation details have been successfully saved!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

// Close the connection
$conn = null;
?>
