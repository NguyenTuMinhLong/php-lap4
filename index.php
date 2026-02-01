<?php
$nameErr = $emailErr = $ageErr = $phonenumberErr = $studentcodeErr = $genderErr = $socialErr = $addressErr = "";
$name = $email = $age = $phonenumber = $studentcode = $hobbies = $gender = $social = $address = "";
$comment = "";

function test_input($data) {
  return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  // NAME
  if (empty($_POST["name"])) {
    $nameErr = "Name is required";
  } else {
    $name = test_input($_POST["name"]);
    if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
      $nameErr = "Only letters, spaces, - and ' allowed";
    }
  }

  // AGE
  if (empty($_POST["age"])) {
    $ageErr = "Age is required";
  } else {
    $age = test_input($_POST["age"]);
    if (!preg_match("/^[0-9]+$/", $age) || (int)$age <= 0) {
      $ageErr = "Age must be a positive integer";
    }
  }

  // EMAIL
  if (empty($_POST["email"])) {
    $emailErr = "Email is required";
  } else {
    $email = test_input($_POST["email"]);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $emailErr = "Invalid email format";
    }
  }

  // PHONE
  if (empty($_POST["phonenumber"])) {
    $phonenumberErr = "Phone number is required";
  } else {
    $phonenumber = test_input($_POST["phonenumber"]);
    if (!preg_match("/^0[0-9]{9,10}$/", $phonenumber)) {
      $phonenumberErr = "Phone must start with 0 and have 10–11 digits";
    }
  }
  // ADDRESS 
  if (empty($_POST["address"])) {
    $addressErr = "Address is required";
  } else {
    $address = test_input($_POST["address"]);
  }

  // STUDENT CODE
  if (empty($_POST["studentcode"])) {
    $studentcodeErr = "Student code is required";
  } else {
    $studentcode = test_input($_POST["studentcode"]);
    if (!preg_match("/^S[0-9]{7}$/", $studentcode)) {
      $studentcodeErr = "Format: S1234567";
    }
  }

   // SOCIAL (optional)
  $social = empty($_POST["social"]) ? "" : test_input($_POST["social"]);

  // HOBBIES (optional)
  $hobbies = empty($_POST["hobbies"]) ? "" : test_input($_POST["hobbies"]);

  // GENDER (optional)
 $gender = empty($_POST["gender"]) ? "" : test_input($_POST["gender"]);

  // COMMENT (optional)
  $comment = empty($_POST["comment"]) ? "" : test_input($_POST["comment"]);

  // If no errors => redirect to welcome.php with POST (simple way: include)
  if ($nameErr=="" && $ageErr=="" && $emailErr=="" && $phonenumberErr=="" && $studentcodeErr=="" && $genderErr==""  && $addressErr=="") {
    include "welcome.php";
    exit;
  }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="style.css">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Form</title>
  <style>.error{color:red}</style>
</head>
<body>

<h2>Student form Example</h2>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
  Name: <input type="text" name="name" value="<?php echo $name; ?>">
  <span class="error"><?php echo $nameErr; ?></span>
  <br><br>

  Age: <input type="text" name="age" value="<?php echo $age; ?>">
  <span class="error"><?php echo $ageErr; ?></span>
  <br><br>

  E-mail: <input type="text" name="email" value="<?php echo $email; ?>">
  <span class="error"><?php echo $emailErr; ?></span>
  <br><br>

  Address: <input type="text" name="address" value="<?php echo $address; ?>">
  <span class="error"><?php echo $addressErr; ?></span>
  <br><br>

  Phone number: <input type="text" name="phonenumber" value="<?php echo $phonenumber; ?>">
  <span class="error"><?php echo $phonenumberErr; ?></span>
  <br><br>

  Student code: <input type="text" name="studentcode" value="<?php echo $studentcode; ?>">
  <span class="error"><?php echo $studentcodeErr; ?></span>
  <br><br>

  Social link: <input type="text" name="social" value="<?php echo $social; ?>">
  <span class="error"><?php echo $socialErr; ?></span>
  <br><br>

  Gender:
  <label><input type="radio" name="gender" value="female" <?php if($gender=="female") echo "checked"; ?>> Female</label>
  <label><input type="radio" name="gender" value="male" <?php if($gender=="male") echo "checked"; ?>> Male</label>
  <label><input type="radio" name="gender" value="other" <?php if($gender=="other") echo "checked"; ?>> Other</label>
  <span class="error"><?php echo $genderErr; ?></span>
  <br><br>

  Hobbies: <input type="text" name="hobbies" value="<?php echo $hobbies; ?>">
  <br><br>

  Comment: <textarea name="comment" rows="5" cols="40"><?php echo $comment; ?></textarea>
  <br><br>

  <input type="submit" value="Submit">
</form>

</body>
</html>
