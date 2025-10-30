<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "gold_project";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['image'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $tags = $_POST['tags'];
    $file = $_FILES['image'];

    if ($file['error'] == 0) {

        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Generate unique file name
        $filename = time() . '_' . basename($file['name']);
        $target_path = $upload_dir . $filename;

        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $target_path)) {

            // Get image info
            $image_info = getimagesize($target_path);
            $width = $image_info[0];
            $height = $image_info[1];
            $mime = $image_info['mime'];

            switch ($mime) {
                case 'image/jpeg': $src = imagecreatefromjpeg($target_path); break;
                case 'image/png':  $src = imagecreatefrompng($target_path); break;
                case 'image/gif':  $src = imagecreatefromgif($target_path); break;
                default: die("Unsupported image type.");
            }

            // Different sizes
            $sizes = [
                'small'  => [150, 150],
                'medium' => [400, 400],
                'large'  => [800, 800],
            ];

            $resized_paths = [];

            foreach ($sizes as $label => $dim) {
                list($w, $h) = $dim;
                $dst = imagecreatetruecolor($w, $h);

                // Maintain transparency for PNG & GIF
                if ($mime == 'image/png' || $mime == 'image/gif') {
                    imagecolortransparent($dst, imagecolorallocatealpha($dst, 0, 0, 0, 127));
                    imagealphablending($dst, false);
                    imagesavealpha($dst, true);
                }

                // Resize image
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $width, $height);

                // Save resized image
                $resized_name = $upload_dir . $label . '_' . $filename;
                switch ($mime) {
                    case 'image/jpeg': imagejpeg($dst, $resized_name); break;
                    case 'image/png':  imagepng($dst, $resized_name); break;
                    case 'image/gif':  imagegif($dst, $resized_name); break;
                }

                imagedestroy($dst);
                $resized_paths[$label] = $resized_name;
            }

            imagedestroy($src);

            // Save data into database
            $sql = "INSERT INTO gold_items (name, price, tags, image_small, image_medium, image_large)
                    VALUES ('$name', '$price', '$tags', 
                            '{$resized_paths['small']}', 
                            '{$resized_paths['medium']}', 
                            '{$resized_paths['large']}')";

            if (mysqli_query($conn, $sql)) {
                echo "<h3>✅ Image uploaded and resized successfully!</h3>";
            } else {
                echo " Database error: " . mysqli_error($conn);
            }

        } else {
            echo " Failed to move uploaded file.";
        }
    } else {
        echo " Error uploading file.";
    }
}
?>
