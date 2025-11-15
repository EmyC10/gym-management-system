<?php
include './include/db_conn.php';

$user_id_auth = ltrim($_POST['user_id_auth']);
$user_id_auth = rtrim($user_id_auth);

$pass_key = ltrim($_POST['pass_key']);
$pass_key = rtrim($pass_key);

$user_id_auth = stripslashes($user_id_auth);
$pass_key     = stripslashes($pass_key);

if ($pass_key == "" && $user_id_auth == "") {
    echo "<head><script>alert('Usuario y Contraseña no pueden estar vacíos');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=index.php'>";
} elseif ($pass_key == "") {
    echo "<head><script>alert('Contraseña no puede estar vacía');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=index.php'>";
} elseif ($user_id_auth == "") {
    echo "<head><script>alert('Usuario no puede estar vacío');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=index.php'>";
} else {
    // Usamos la variable correcta $conn
    $user_id_auth = mysqli_real_escape_string($conn, $user_id_auth);
    $pass_key     = mysqli_real_escape_string($conn, $pass_key);
    $sql          = "SELECT * FROM admin WHERE username='$user_id_auth' and pass_key='$pass_key'";
    $result       = mysqli_query($conn, $sql);
    $count        = mysqli_num_rows($result);
    
    if ($count == 1) {
        $row = mysqli_fetch_assoc($result);
        session_start();
        // Guardamos los datos en la sesión
        $_SESSION['user_data']  = $user_id_auth;
        $_SESSION['logged']     = "start";
        $_SESSION['full_name']  = $user_id_auth;
        $_SESSION['username']   = $row['Full_name'];

        // Redirigimos al usuario
        header("location: ./dashboard/admin/");
    } else {
        include 'index.php';
        echo "<html><head><script>alert('Usuario o Contraseña Inválido');</script></head></html>";
    }
}
?>