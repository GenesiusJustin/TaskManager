<?php
    include("db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Login Page:</h2>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">

        Username<br>
        <input type="text" name="username"><br><br>
        Email <br>
        <input type="email" name="email"><br><br>
        Password <br>
        <input type="password" name="pw"><br><br>
        <input type="submit" name="submit">
    </form>

    <h2>Edit by name:</h2><br>
    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="post">
        <input type="text" name="edit"><br><br>
        <h3>change:</h3><br>
         Username<br>
        <input type="text" name="usernameT"><br><br>
        Email <br>
        <input type="email" name="emailT"><br><br>
        Password <br>
        <input type="password" name="pwT"><br><br>
        <input type="submit" name="submit2">
    </form>
</body>
</html>

<?php
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $name = filter_input(INPUT_POST,"username", FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST,"email",FILTER_SANITIZE_SPECIAL_CHARS);
        $pw = filter_input(INPUT_POST,"pw",FILTER_SANITIZE_SPECIAL_CHARS);

        if(empty($name)){
            echo "Input UserName! <br>";
        }else if(empty($email)){
            echo "Input Email! <br>";
        }if(empty($pw)){
            echo "Input Password! <br>";
        }else{
            $hash = password_hash($pw,PASSWORD_DEFAULT);
            $sql = "INSERT INTO user (username,password,email)
                    VALUES ('$name','$hash','$email')";
            mysqli_query($connection,$sql);
            echo "Sukses!";
        }
    }

?>


<!-- <?php
    // $editname = filter_input(INPUT_POST,"edit");
    // $editusername = filter_input(INPUT_POST,"usernameT");
    // $editpw = filter_input(INPUT_POST,"pwT");
    // $editemail = filter_input(INPUT_POST,var_name: "emailT");
    // $hashT = password_hash($editpw,PASSWORD_DEFAULT);

    // if(isset($_POST["submit2"])){
    //     $sql = "UPDATE user SET 
    //                 username = '$editusername',
    //                 email = '$editemail',
    //                 password = '$hashT'
    //                 WHERE username = '$editname'";


    // if(mysqli_query($connection, $sql)){
    //         echo "Data berhasil diupdate!";
    //         header("Location: " . $_SERVER['PHP_SELF']);
    //         exit;
    //     } else {
    //         echo "Error: " . mysqli_error($connection);
    //     }
    // }
?> -->


<?php
    $keyname = filter_input(INPUT_POST,"edit");

    if(isset($_POST["submit2"])){
        $sql = "DELETE FROM user WHERE username = '$keyname'";

        if(mysqli_query($connection,$sql)){
            echo "Succesfull!<br>";
            header("Location: ". $_SERVER['PHP_SELF']);
            exit;

        }else{
            echo "fail<br>";
        }
    }

?>