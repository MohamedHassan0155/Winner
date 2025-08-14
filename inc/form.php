<?php
// ?? null
$firstName = $_POST["first_name"] ?? null;
$lastName = $_POST["last_name"] ?? null;
$email = $_POST["email"] ?? null;

$errors = array(
    'firstNameError' => '',
    'lastNameError' => '',
    'email' => '',
);

if (isset($_POST["submit"])) {

    if (empty($firstName)) {
        $errors['firstNameError'] = 'الاسم الاول يامحترم';
    }
    if (empty($lastName)) {
        $errors['lastNameError'] = 'ادخل الاسم التاني ياعممممم';
    }
    if (empty($email)) {
        $errors['email'] = 'خلصنا ياعم دخل الايميل بقى';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "ياعم نهارك زي الفل هموت ضحك هات ايميل بقى";
    }
    if (!array_filter($errors)) {
        $firstName = mysqli_real_escape_string($conn, $_POST["first_name"]);
        $lastName = mysqli_real_escape_string($conn, $_POST["last_name"]);
        $email = mysqli_real_escape_string($conn, $_POST["email"]);

        $insert = "INSERT INTO users(firstName , lastName , email)
              VALUES ('$firstName' , '$lastName' , '$email') ";


        if (mysqli_query($conn, $insert)) {
            header("Location: " . $_SERVER['PHP_SELF']);
        } else {
            echo "Field to insert new user" . mysqli_error($conn);
        }
    }
}
