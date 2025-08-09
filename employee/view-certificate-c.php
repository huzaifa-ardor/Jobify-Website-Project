<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jobify - View Certificate</title>
    <link rel="shortcut icon" href="../images/ico/favicon.png">
    <link href="../css/main.css" rel="stylesheet">
</head>
<body>
<?php
// Include database configuration and user authentication files
require '../constants/db_config.php';
require 'constants/check-login.php';

// Check if the user is logged in and has the role of "employee"
if ($user_online == "true" && $myrole == "employee") {
    try {
        // Create a database connection
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Get the file_id from the URL
        $file_id = $_GET['id'];

        // Prepare and execute a SQL query to retrieve certificate and transcript data
        $stmt = $conn->prepare("SELECT * FROM tbl_academic_qualification WHERE id = :fileid AND member_no = :myid");
        $stmt->bindParam(':fileid', $file_id);
        $stmt->bindParam(':myid', $myid);
        $stmt->execute();
        $result = $stmt->fetchAll();

        foreach ($result as $row) {
            $certificate = $row['certificate'];
            $transcript = $row['transcript'];

            // Display the certificates and transcripts using ViewerJS
            echo '<div style="width:100%">';
            echo '<iframe style="border:none;" src="../ViewerJS/?title=CERTIFICATE#data:application/pdf;base64,'.base64_encode($certificate).'" height="100%" width="100%"></iframe>';
            echo '<iframe style="border:none;" src="../ViewerJS/?title=TRANSCRIPT#data:application/pdf;base64,'.base64_encode($transcript).'" height="100%" width="100%"></iframe>';
            echo '</div>';
        }
    } catch (PDOException $e) {
        // Handle database errors
        echo "Database Error: " . $e->getMessage();
    }
} else {
    // Redirect the user if they are not logged in or have the wrong role
    header("location:../");
}
?>
</body>
</html>
