<?php
session_start();


$encrypted_base64 = "";
$decrypted = "";

if(isset($_POST['encrypt']) && !empty($_POST['txt'])){
    $data = $_POST['txt'];
    $method = "AES-256-CBC";
    $key = openssl_random_pseudo_bytes(32);
    $iv_length = openssl_cipher_iv_length($method);
    $iv = openssl_random_pseudo_bytes($iv_length);

    $encrypted = openssl_encrypt($data, $method, $key, 0, $iv);
    $encrypted_base64 = base64_encode($encrypted);
    
    $_SESSION['key'] = base64_encode($key);
    $_SESSION['iv'] = base64_encode($iv);
}

if(isset($_POST['decrypt']) && !empty($_POST['txt'])){
    if(isset($_SESSION['key']) && isset($_SESSION['iv'])){
        $data = $_POST['txt'];
        $method = "AES-256-CBC";
        $key = base64_decode($_SESSION['key']);
        $iv = base64_decode($_SESSION['iv']);
        
        $encrypted_data = base64_decode($data);
        $decrypted = openssl_decrypt($encrypted_data, $method, $key, 0, $iv);
        
        if($decrypted === false){
            $decrypted = "فشل فك التشفير. تأكد من النص المشفر.";
        }
    } else {
        $decrypted = "خطأ: يجب التشفير أولاً قبل فك التشفير";
    }    
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assignment</title>
    <meta charset="UTF-8">
</head>
<body>
    <form method="post">
        <textarea name="txt" rows="5" cols="40"><?php echo isset($_POST['txt']) ? htmlspecialchars($_POST['txt']) : ''; ?></textarea><br><br>
        <button type="submit" name="encrypt">تشفير</button>
        <button type="submit" name="decrypt">فك التشفير</button>
    </form>
    <br>

    <?php
    if(!empty($encrypted_base64)){
        echo "<strong>النص المشفر:</strong><br>";
        echo "<textarea rows='5' cols='40'>" . htmlspecialchars($encrypted_base64) . "</textarea><br>";
    }

    if(!empty($decrypted)){
        echo "<strong>النص بعد فك التشفير:</strong><br>";
        echo "<textarea rows='5' cols='40'>" . htmlspecialchars($decrypted) . "</textarea><br>";
    }
    ?>
</body>
</html>






