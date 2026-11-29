<!DOCTYPE html>
<html>
<head>
    <title>Form Validasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        h2 {
            color: #333;
            text-align: center;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"], input[type="email"], input[type="tel"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .error {
            color: #e74c3c;
            font-size: 0.85em;
            margin-top: 5px;
            margin-bottom: 15px;
        }
        input[type="file"] {
            margin-top: 10px;
            margin-bottom: 15px;
        }
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<?php
$name = $email = $telepon = "";
$errorname = $erroremail = $errortelepon = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi nama
    if (empty($_POST["name"])) {
        $errorname = "Nama belum diisi";
    } else {
        $name = $_POST["name"];
    }

    // Validasi email
    if (empty($_POST["email"])) {
        $erroremail = "Email belum diisi";
    } else {
        $email = $_POST["email"];
    }

    // Validasi telepon
    if (empty($_POST["telepon"])) {
        $errortelepon = "Telepon belum diisi";
    } else {
        $telepon = $_POST["telepon"];
    }

    // Jika semua valid, upload file dan simpan ke database
    if ($name && $email && $telepon) {
        // Handle upload file
        $upload_dir = "uploads";
        $file_name = "";

        if (!empty($_FILES["fileToUpload"]["name"])) {
            $file_name = basename($_FILES["fileToUpload"]["name"]);
            $target_file = $upload_dir . "/" . $file_name;
            move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);
        }

        // Simpan ke database
        include "koneksi.php";
        $simpandb = "INSERT INTO users (nama, email, telepon, file) VALUES ('$name', '$email', '$telepon', '$file_name')";
        if (mysqli_query($conn, $simpandb)) {
            echo "<p>Data sudah tersimpan!</p>";
        } else {
            echo "<p>Data tidak tersimpan: " . mysqli_error($conn) . "</p>";
        }
    }
}
?>

<h2>Form Pendaftaran</h2>
<p><span style="color:red;">* required field</span></p>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data">
    Nama: <input type="text" name="name">
    <span class="error">* <?php echo $errorname; ?></span>
    <br><br>

    Email: <input type="text" name="email">
    <span class="error">* <?php echo $erroremail; ?></span>
    <br><br>

    Telepon: <input type="text" name="telepon">
    <span class="error">* <?php echo $errortelepon; ?></span>
    <br><br>

    Select image to upload:
    <input type="file" name="fileToUpload" id="fileToUpload">
    <br><br>

    <input type="submit" name="submit" value="Submit">
    <br><br>

</form>

<?php
if ($name && $email && $telepon) {
    echo "<h2>Your Input:</h2>";
    echo $name . "<br>";
    echo $email . "<br>";
    echo $telepon . "<br>";
    if (!empty($_FILES["fileToUpload"]["name"])) {
        echo "File: " . basename($_FILES["fileToUpload"]["name"]) . "<br>";
    }
}
?>

</body>
</html>
