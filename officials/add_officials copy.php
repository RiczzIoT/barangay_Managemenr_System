<?php
include '../includes/connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $position = $_POST['position'];
    $contact_number = $_POST['contact_number'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    // Handle file upload
    //$target_dir = "../officials_dat/";
    //$target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
    //$uploadOk = 1;
    //$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    //$check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
    //if ($check !== false) {
    //    $uploadOk = 1;
    //} else {
    //    echo "File is not an image.";
    //    $uploadOk = 0;
    //}

    // Check if file already exists
    //if (file_exists($target_file)) {
    //    echo "Sorry, file already exists.";
    //    $uploadOk = 0;
    //}

    // Check file size
    //if ($_FILES["profile_picture"]["size"] > 500000) {
    //    echo "Sorry, your file is too large.";
    //    $uploadOk = 0;
    //}

    // Allow certain file formats
    //if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
    //    echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
    //    $uploadOk = 0;
    //}

    // Check if $uploadOk is set to 0 by an error
    //if ($uploadOk == 0) {
    //    echo "Sorry, your file was not uploaded.";
    //} else {
    //    if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
    //        $profile_picture = basename($_FILES["profile_picture"]["name"]);

            $sql = "INSERT INTO barangay_officials (full_name, position, contact_number, email, address /*profile_picture*/)
                    VALUES ('$full_name', '$position', '$contact_number', '$email', '$address' /*'$profile_picture'*/)";

            if ($conn->query($sql) === TRUE) {
                echo "New official added successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
        //} else {
        //    echo "Sorry, there was an error uploading your file.";
        //}
    }

    mysqli_close($conn);
//}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Barangay Official</title>
</head>
<body>
    <h2>Add Barangay Official</h2>
    <form method="post" action="add_officials.php" enctype="multipart/form-data">
        Full Name: <input type="text" name="full_name" required><br>
        Position: 
        <select name="position" required>
            <option value="Punong Barangay">Punong Barangay</option>
            <option value="Barangay Kagawad">Barangay Kagawad</option>
            <option value="Barangay Secretary">Barangay Secretary</option>
            <option value="Barangay Treasurer">Barangay Treasurer</option>
            <option value="SK Chairman">SK Chairman</option>
        </select><br>
        Contact Number: <input type="text" name="contact_number"><br>
        Email: <input type="email" name="email"><br>
        Address: <input type="text" name="address"><br>
        <!--Profile Picture: <input type="file" name="profile_picture" accept="image/*" required><br> -->
        <input type="submit" value="Add Official">
    </form>
</body>
</html>
