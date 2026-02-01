<?php
session_start();

if (!isset($_SESSION["form_data"])) {
    header("Location: index.php");
    exit;
}

$data = $_SESSION["form_data"];

?>

<!DOCTYPE html>
<html>
<body>

Welcome <?php echo htmlspecialchars($_POST["name"] ?? ""); ?><br>
Your email address is: <?php echo htmlspecialchars($_POST["email"] ?? ""); ?><br>
Your age is: <?php echo htmlspecialchars($_POST["age"] ?? ""); ?><br>
Your phone number is: <?php echo htmlspecialchars($_POST["phonenumber"] ?? ""); ?><br>
Your student code is: <?php echo htmlspecialchars($_POST["studentcode"] ?? ""); ?><br>
Your hobbies are: <?php echo htmlspecialchars($_POST["hobbies"] ?? ""); ?><br>

<?php
$filename = "danhsach.txt";

$col1 = 20;
$col2 = 30;
$col3 = 15;
$col4 = 15;

$name = $_POST["name"] ?? "";
$email = $_POST["email"] ?? "";
$studentcode = $_POST["studentcode"] ?? "";
$phonenumber = $_POST["phonenumber"] ?? "";

$name_padded = str_pad($name, $col1);
$email_padded = str_pad($email, $col2);
$studentcode_padded = str_pad($studentcode, $col3);
$phonenumber_padded = str_pad($phonenumber, $col4);

// Ghi tiêu đề nếu file chưa có hoặc bị rỗng
if (!file_exists($filename) || filesize($filename) == 0) {
    $header = str_pad("Name", $col1)
            . str_pad("Email", $col2)
            . str_pad("Student Code", $col3)
            . str_pad("Phone Number", $col4)
            . "\n";

    $f = fopen($filename, "a") or die("Không mở được file!");
    fwrite($f, $header);
    fclose($f);
}

// Ghi dữ liệu
$line = $name_padded . $email_padded . $studentcode_padded . $phonenumber_padded . "\n";

$myfile = fopen($filename, "a") or die("Không mở được file!");
fwrite($myfile, $line);
fclose($myfile);
?>










</body>
</html>
