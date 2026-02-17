<?php
// Initialize session
session_start();

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: index.php");
    exit;

}
include("config.php");
// Process form submission
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle file upload
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
        $allowed = ["jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png"];
        $filename = $_FILES["image"]["name"];
        $filetype = $_FILES["image"]["type"];
        $filesize = $_FILES["image"]["size"];
        // Verify file extension
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if (!array_key_exists($ext, $allowed)) {
            $message = "Error: Please select a valid file format.";
        }

        // Verify file size - 5MB maximum
        $maxsize = 5 * 1024 * 1024;
        if ($filesize > $maxsize) {
            $message = "Error: File size is larger than the allowed limit (5MB).";
        }
        // Verify MIME type of the file
        if (in_array($filetype, $allowed)) {
            // Check if file exists before uploading
            $target_dir = "uploads/";

            // Create directory if it doesn't exist
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $target_file = $target_dir . uniqid() . "_" . basename($filename);

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $message = "Success: Image uploaded successfully for state: " . htmlspecialchars($state);
            } else {
                $message = "Error: There was a problem uploading your file. Please try again.";
            }
        } else {
            $message = "Error: There was a problem with your upload. Please try again.";
        }
    } else if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $message = "Error: " . $_FILES["image"]["error"];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <title>Seed Production</title>
    <style>
        /* Base styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ff9800;
            /* Orange to match dashboard button */
            color: white;
            padding: 15px 20px;
            border-radius: 8px 8px 0 0;
        }

        .page-title {
            font-size: 18px;
            font-weight: bold;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
        }

        .back-btn,
        .logout-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            color: white;
        }

        .back-btn {
            background-color: #555;
        }

        .back-btn:hover {
            background-color: #444;
        }

        .logout-btn {
            background-color: #f44336;
        }

        .logout-btn:hover {
            background-color: #d32f2f;
        }

        .content {
            background-color: white;
            padding: 20px;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Form styles */
        .form-container {
            margin-top: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .dropdown {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            background-color: white;
        }

        .image-upload {
            border: 2px dashed #ddd;
            padding: 20px;
            text-align: center;
            border-radius: 4px;
            margin-bottom: 20px;
            position: relative;
        }

        .image-upload-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }

        .camera-button,
        .browse-button {
            display: block;
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin: 5px 0;
            text-align: center;
        }

        .camera-button {
            background-color: #2196F3;
        }

        .camera-button:hover {
            background-color: #0b7dda;
        }

        .browse-button:hover {
            background-color: #45a049;
        }

        .upload-preview {
            max-width: 100%;
            max-height: 300px;
            margin-top: 15px;
            display: none;
        }

        .submit-btn {
            background-color: #ff9800;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        .submit-btn:hover {
            background-color: #e68a00;
        }

        .message {
            padding: 10px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .success {
            background-color: #dff0d8;
            border: 1px solid #d6e9c6;
            color: #3c763d;
        }

        .error {
            background-color: #f2dede;
            border: 1px solid #ebccd1;
            color: #a94442;
        }

        /* Hide the default file input */
        .file-input {
            display: none;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .image-upload-options {
                flex-direction: column;
            }
        }

        @media (max-width: 500px) {
            .header {
                flex-direction: column;
                text-align: center;
            }

            .page-title {
                margin-bottom: 10px;
            }

            .nav-buttons {
                width: 100%;
                justify-content: center;
            }
        }

    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="custom-script.js"></script>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="page-title">Seed Production</div>
            <div class="nav-buttons">
                <a href="main.php" class="back-btn">Back to Dashboard</a>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
        <div class="content">
            <h2>Seed Production Data</h2>
            <?php if (!empty($message)): ?>
                <div class="message <?php echo strpos($message, 'Success') !== false ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            <form class="p-4 shadow rounded bg-light form-container"
                action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post"
                enctype="multipart/form-data">
                <!-- <div class="form-group">
                    <label for="state">Select State:</label>
                    <select id="state" name="state" class="dropdown" required>
                        <option value="">-- Select State --</option>
                        <option value="1">Andhra Pradesh</option>
                        <option value="2">Arunachal Pradesh</option>
                        <option value="3">Assam</option>
                        <option value="4">Bihar</option>
                        <option value="5">Chhattisgarh</option>
                        <option value="6">Goa</option>
                        <option value="7">Gujarat</option>
                        <option value="8">Haryana</option>
                        <option value="9">Himachal Pradesh</option>
                        <option value="10">Jharkhand</option>
                        <option value="11">Karnataka</option>
                        <option value="12">Kerala</option>
                        <option value="13">Madhya Pradesh</option>
                        <option value="14">Maharashtra</option>
                        <option value="15">Manipur</option>
                        <option value="16">Meghalaya</option>
                        <option value="17">Mizoram</option>
                        <option value="18">Nagaland</option>
                        <option value="19">Odisha</option>
                        <option value="20">Punjab</option>
                        <option value="21">Rajasthan</option>
                        <option value="22">Sikkim</option>
                        <option value="23">Tamil Nadu</option>
                        <option value="24">Telangana</option>
                        <option value="25">Tripura</option>
                        <option value="26">Uttar Pradesh</option>
                        <option value="27">Uttarakhand</option>
                        <option value="28">West Bengal</option>
                        <option value="29">Andaman and Nicobar Islands</option>
                        <option value="30">Chandigarh</option>
                        <option value="31">Dadra and Nagar Haveli and Daman and Diu</option>
                        <option value="32">Delhi</option>
                        <option value="33">Jammu and Kashmir</option>
                        <option value="34">Ladakh</option>
                        <option value="35">Lakshadweep</option>
                        <option value="36">Puducherry</option>
                    </select>
                </div> -->
                <div class="form-group">
                    <label for=" statelist" class="form-label">Select State</label>
                    <input class="form-control dropdown search_select" name="state" list="statelistOptions"
                        id="statelist" placeholder="Type to search state...">
                    <datalist id="statelistOptions">
                        <?php
                        $result = mysqli_query($link, "SELECT id, state FROM states");

                        $states = [];
                        if ($result) {
                            while ($row = $result->fetch_assoc()) {
                                $states[] = $row;
                            }
                        } else {
                            die("Query failed: " . $con->error);
                        }

                        // Free result set (optional)
                        $result->free();
                        //Print the data (for debugging)
                        //print_r($states);
                        foreach ($states as $state) {
                            $stateId = $state["id"];
                            $stateName = $state["state"];

                            //echo "<option value='$cropId'>$cropName</option>";
                            echo "<option value='$stateName'>";
                        }
                        ?>
                    </datalist>
                </div>
                <div class="form-group">
                    <label for=" croplist" class="form-label">Select Crop</label>
                    <input class="form-control dropdown search_select" name="crop" list="datalistOptions" id="croplist"
                        placeholder="Type to search Crop...">
                    <datalist id="datalistOptions">
                        <?php
                        $result = mysqli_query($link, "SELECT id, crop FROM app_crops");

                        $crops = [];
                        if ($result) {
                            while ($row = $result->fetch_assoc()) {
                                $crops[] = $row;
                            }
                        } else {
                            die("Query failed: " . $con->error);
                        }

                        // Free result set (optional)
                        $result->free();
                        // Print the data (for debugging)
                        //print_r($crops);
                        foreach ($crops as $crop) {
                            $cropId = $crop["id"];
                            $cropName = $crop["crop"];

                            //echo "<option value='$cropId'>$cropName</option>" -->
                            echo "<option value='$cropName'>";
                        }
                        ?>
                    </datalist>
                </div>
                <div class="form-group">
                    <label for="variety" class="form-label">Variety</label>
                    <input type="text" name="variety" id="variety" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Upload Image:</label>
                    <div class="image-upload">
                        <div class="image-upload-options">
                            <button type="button" class="camera-button" id="camera-btn">Take Photo with Camera</button>
                            <label for="file-upload" class="browse-button">Browse from Gallery</label>
                            <input type="file" id="file-upload" name="image[]" class="file-input" accept="image/*"
                                multiple required>
                        </div>
                        <div class="upload-preview" src="#" alt="Image Preview">
                        </div>
                    </div>
                    <button type="submit" class="submit-btn">Submit</button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // For the file input (gallery)
        document.getElementById('file-upload').addEventListener('change',function(e) {
            const previewContainer = document.getElementsByClassName('upload-preview')[0];
            previewContainer.style.display = 'block';
            previewContainer.src = ''; // Clear previous src
            previewContainer.alt = ''; // Clear previous alt

            // Remove any previous images if using innerHTML
            // previewContainer.innerHTML = '';

            // Or using for…of:
            const files = e.target.files;
            for(let i = 0; i < files.length; i++) {
                const file = files[i];
                const reader = new FileReader();
                reader.onload = function(event) {
                    // Create a new img element for each file
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100px';
                    img.style.maxHeight = '100px';
                    img.style.margin = '5px';
                    img.alt = 'Preview ' + (i + 1);
                    previewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            }
        }

            // const file = e.target.files[0];
        );

        // For the camera button
        document.getElementById('camera-btn').addEventListener('click',function() {
            const fileInput = document.getElementById('file-upload');

            // Use the camera if available
            if(navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                // Create camera elements if they don't exist
                if(!document.getElementById('camera-container')) {
                    const cameraContainer = document.createElement('div');
                    cameraContainer.id = 'camera-container';
                    cameraContainer.style.position = 'fixed';
                    cameraContainer.style.top = '0';
                    cameraContainer.style.left = '0';
                    cameraContainer.style.width = '100%';
                    cameraContainer.style.height = '100%';
                    cameraContainer.style.backgroundColor = 'rgba(0,0,0,0.9)';
                    cameraContainer.style.zIndex = '1000';
                    cameraContainer.style.display = 'flex';
                    cameraContainer.style.flexDirection = 'column';
                    cameraContainer.style.alignItems = 'center';
                    cameraContainer.style.justifyContent = 'center';

                    const video = document.createElement('video');
                    video.id = 'camera-preview';
                    video.style.maxWidth = '100%';
                    video.style.maxHeight = '70vh';

                    const buttonContainer = document.createElement('div');
                    buttonContainer.style.display = 'flex';
                    buttonContainer.style.gap = '10px';
                    buttonContainer.style.marginTop = '20px';

                    const captureBtn = document.createElement('button');
                    captureBtn.textContent = 'Capture';
                    captureBtn.style.padding = '10px 20px';
                    captureBtn.style.backgroundColor = '#4CAF50';
                    captureBtn.style.color = 'white';
                    captureBtn.style.border = 'none';
                    captureBtn.style.borderRadius = '4px';
                    captureBtn.style.cursor = 'pointer';

                    const cancelBtn = document.createElement('button');
                    cancelBtn.textContent = 'Cancel';
                    cancelBtn.style.padding = '10px 20px';
                    cancelBtn.style.backgroundColor = '#f44336';
                    cancelBtn.style.color = 'white';
                    cancelBtn.style.border = 'none';
                    cancelBtn.style.borderRadius = '4px';
                    cancelBtn.style.cursor = 'pointer';

                    buttonContainer.appendChild(captureBtn);
                    buttonContainer.appendChild(cancelBtn);

                    cameraContainer.appendChild(video);
                    cameraContainer.appendChild(buttonContainer);

                    document.body.appendChild(cameraContainer);

                    // Handle camera stream
                    navigator.mediaDevices.getUserMedia({
                        video: {facingMode: {ideal: "environment"}}
                    })
                        .then(function(stream) {
                            video.srcObject = stream;
                            video.play();

                            // Handle capture button
                            captureBtn.addEventListener('click',function() {
                                const canvas = document.createElement('canvas');
                                canvas.width = video.videoWidth;
                                canvas.height = video.videoHeight;
                                canvas.getContext('2d').drawImage(video,0,0);

                                // Convert to blob and attach to file input
                                canvas.toBlob(function(blob) {
                                    // Create a File from the Blob
                                    const file = new File([blob],"camera_capture.jpg",{type: "image/jpeg"});

                                    // Create a DataTransfer object to simulate a file selection
                                    const dataTransfer = new DataTransfer();
                                    dataTransfer.items.add(file);
                                    fileInput.files = dataTransfer.files;

                                    // Trigger change event
                                    const event = new Event('change');
                                    fileInput.dispatchEvent(event);

                                    // Close camera
                                    stream.getTracks().forEach(track => track.stop());
                                    document.body.removeChild(cameraContainer);
                                },'image/jpeg');
                            });

                            // Handle cancel button
                            cancelBtn.addEventListener('click',function() {
                                stream.getTracks().forEach(track => track.stop());
                                document.body.removeChild(cameraContainer);
                            });
                        })
                        .catch(function(error) {
                            alert('Error accessing camera: ' + error.message);
                            document.body.removeChild(cameraContainer);
                        });
                }
            } else {
                // Fallback for devices without camera or if permission is denied
                fileInput.click();
            }
        });
    </script>
</body>
<?php
include("toast_message.php");
?>

</html>
<?php

function compressImage($source, $destination, $quality = 75, $maxWidth = 800)
{
    list($width, $height, $imageType) = getimagesize($source);
    $ratio = $height / $width;

    // Set new width & height
    if ($width > $maxWidth) {
        $newWidth = $maxWidth;
        $newHeight = $newWidth * $ratio;
    } else {
        $newWidth = $width;
        $newHeight = $height;
    }

    // Create image from source
    switch ($imageType) {
        case IMAGETYPE_JPEG:
            $image = imagecreatefromjpeg($source);
            break;
        case IMAGETYPE_PNG:
            $image = imagecreatefrompng($source);
            break;
        case IMAGETYPE_GIF:
            $image = imagecreatefromgif($source);
            break;
        default:
            die("Unsupported image type.");
    }

    // Create a new true color image
    $resizedImage = imagecreatetruecolor($newWidth, $newHeight);

    // Preserve transparency
    if ($imageType == IMAGETYPE_PNG || $imageType == IMAGETYPE_GIF) {
        imagecolortransparent($resizedImage, imagecolorallocatealpha($resizedImage, 0, 0, 0, 127));
        imagealphablending($resizedImage, false);
        imagesavealpha($resizedImage, true);
    }

    // Resize
    imagecopyresampled(
        $resizedImage,
        $image,
        0,
        0,
        0,
        0,
        $newWidth,
        $newHeight,
        $width,
        $height
    );

    // Save
    switch ($imageType) {
        case IMAGETYPE_JPEG:
            imagejpeg($resizedImage, $destination, $quality);
            break;
        case IMAGETYPE_PNG:
            imagepng($resizedImage, $destination, 6); // PNG quality 0-9
            break;
        case IMAGETYPE_GIF:
            imagegif($resizedImage, $destination);
            break;
    }

    // Free memory
    imagedestroy($image);
    imagedestroy($resizedImage);
}







if (count($_POST)) {
    $state = $_POST['state'];
    $crop = $_POST['crop'];
    $variety = $_POST['variety'];

    $file_name = $_FILES['image']['name'];
    $file_size = $_FILES['image']['size'];
    $file_tmp = $_FILES['image']['tmp_name'];


    // Handle the upload

    if (isset($_FILES['image']) && $_FILES['image']['error'][0] == 0) {
        $uploadDir = './uploads/';
        /*$originalName = $image = basename($_FILES['image']['name']);
        $imageName = time() . '.' . pathinfo($originalName, PATHINFO_EXTENSION);
        $targetPath = $uploadDir . $imageName;
        //var_dump($targetPath);
        // Compress and save
        compressImage($_FILES['image']['tmp_name'], $targetPath, 20);
*/

        $imageNames = [];

        foreach ($_FILES['image']['tmp_name'] as $key => $tmpName) {
            $originalName = basename($_FILES['image']['name'][$key]);
            $imageName = time() . '_' . $key . '.' . pathinfo($originalName, PATHINFO_EXTENSION);
            $targetPath = $uploadDir . $imageName;

            // Compress and save
            compressImage($tmpName, $targetPath, 20);

            $imageNames[] = $imageName;
        }
        //echo $imageNamesJson = json_encode($imageNames);

        // Save all image names as a JSON string (or you can use another table for images)

        // Prepare the SQL statement
        $stmt = $con->prepare("INSERT INTO seed_production (`state`, `crop`, `variety`) VALUES (?, ?,?)");
        if (!$stmt) {
            die("Prepare failed: " . $con->error); // Show the real SQL error
        }
        $stmt->bind_param("sss", $state, $crop, $variety);

        $insertId = 0; // Initialize insert ID
        if ($stmt->execute()) {
            $insertId = $stmt->insert_id;
            // echo "Insert ID: " . $insertId; // Now this will work
        } else {
            echo "Error: " . $stmt->error;
        }
        //echo "Insert ID: " . $insertId; // Debugging line to check insert ID


        // Bind the image names if you want to store them
        // Prepare the SQL statement
        $imgStmt = $con->prepare("INSERT INTO images (`type`,`ref_id`, `name`) VALUES (?, ?, ?)");

        if (!$imgStmt) {
            die("Prepare failed: " . $con->error); // Show the real SQL error
        }
        foreach ($imageNames as $imageName) {
            //echo 'imageName: ' . $imageName . '<br>';
            // Bind the parameters
            // 1 for type, assuming 1 means 'rd_farms' or similar context
            $imgType = 1; // Adjust this based on your context
            $imgStmt->bind_param("iis", $imgType, $insertId, $imageName);
            // Execute the statement
            if (!$imgStmt->execute()) {
                echo "Error: " . $imgStmt->error;
            }
        }

        // Execute the statement
        if ($stmt->execute()) {
            ?>
            <script>
                showSuccessToast();
            </script>
            <?php
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close connection
        $stmt->close();
        $con->close();

    } else {
        echo "Image upload failed.";
    }

}

?>
<script>
    const cropInput = document.getElementById('croplist');
    const datalist = document.getElementById('datalistOptions');
    const varietyInput = document.getElementById('variety');
    const cropOptions = Array.from(datalist.options).map(opt => opt.value);

    // Validate on input (typing or selection)
    cropInput.addEventListener('input',function(e) {
        if(!cropOptions.includes(this.value)) {
            this.classList.add('is-invalid');
            this.setAttribute('placeholder','Please select a crop from the list');
        } else {
            this.classList.remove('is-invalid');
            this.setAttribute('placeholder','Type to search Crop...');
            // Move focus to next field if valid
            varietyInput.focus();
        }
    });

</script>
