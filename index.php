<?php
session_start();

function decodePasswordFile($filename) {
    $key = [5, -14, 31, -9, 3];
    $lines = file($filename, FILE_IGNORE_NEW_LINES);
    $decoded = [];
    foreach ($lines as $line) {
        $decodedLine = "";
        $keyIndex = 0;
        for ($i = 0; $i < strlen($line); $i++) {
            $char = ord($line[$i]);
            $newChar = $char - $key[$keyIndex];
            $decodedLine .= chr($newChar);
            $keyIndex = ($keyIndex + 1) % count($key);
        }
        list($user, $pass) = explode("*", $decodedLine);
        $decoded[trim($user)] = trim($pass);
    }
    return $decoded;
}

$loginSuccess = false;
$bgColor = ''; // háttérszín
$errorMsg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $db_host = "sql101.infinityfree.com";
    $db_user = "if0_39931198";
    $db_pass = "H3F92sjVlbjqal";
    $db_name = "if0_39931198_adatok";

    $kapcsolat = new mysqli($db_host, $db_user, $db_pass, $db_name);
    if ($kapcsolat->connect_error) {
        die("Kapcsolódási hiba: " . $kapcsolat->connect_error);
    }

    $email = $_POST['email'];
    $jelszo = $_POST['jelszo'];
    $passwords = decodePasswordFile("password.txt");

    if (!isset($passwords[$email])) {
        $errorMsg = "Nincs ilyen felhasználó!";
    } else if ($passwords[$email] !== $jelszo) {
        $errorMsg = "Hibás jelszó!";
        echo "<script>setTimeout(() => window.location.href='https://www.police.hu/hu', 3000);</script>";
    } else {
        // sikeres bejelentkezés
        $sql = "SELECT Titkos FROM tabla WHERE Username = ?";
        $stmt = $kapcsolat->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($szin);

        if ($stmt->fetch()) {
            $colorMap = [
                'piros' => '#e74c3c',
                'zold' => '#27ae60',
                'sarga' => '#f1c40f',
                'kek' => '#3498db',
                'fekete' => '#2c3e50',
                'feher' => '#ecf0f1'
            ];
            $bgColor = isset($colorMap[$szin]) ? $colorMap[$szin] : '#ffffff';
            $loginSuccess = true;
        }

        $stmt->close();
    }

    $kapcsolat->close();
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
<meta charset="UTF-8">
<title>Bejelentkezés</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: <?= $bgColor ?: 'linear-gradient(135deg, #74ebd5, #ACB6E5)' ?>;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0;
    transition: background 0.5s ease;
}

.login-box {
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    width: 350px;
    text-align: center;
}

h1 { margin-bottom: 25px; color: #333; }
input[type="text"], input[type="password"] {
    width: 90%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; font-size:16px;
}
input[type="submit"], #backBtn {
    background: #4a90e2; color:white; border:none; padding:12px; width:100%; border-radius:8px; font-size:16px; cursor:pointer; transition:0.3s;
}
input[type="submit"]:hover, #backBtn:hover { background:#357ABD; }

.error { color:red; margin-top:15px; font-size:14px; }
.success { color:green; margin-top:15px; font-size:14px; }

#helpBtn {
    margin-top: 20px;
    background: #f39c12; color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer;
}
#helpBtn:hover { background:#d35400; }

.modal { display:none; position:fixed; z-index:10; left:0; top:0; width:100%; height:100%; background: rgba(0,0,0,0.6); }
.modal-content { background:white; margin:10% auto; padding:20px; border-radius:10px; width:400px; text-align:left; }
.close { float:right; font-size:20px; cursor:pointer; color:#aaa; }
.close:hover { color:#333; }
pre { background:#f4f4f4; padding:10px; border-radius:5px; overflow-x:auto; }
</style>
</head>
<body>

<!-- Bejelentkezés űrlap -->
<div class="login-box" id="loginBox" <?= $loginSuccess ? 'style="display:none;"' : '' ?>>
    <h1>Bejelentkezés</h1>
    <form method="post" action="">
        <input type="text" name="email" placeholder="E-mail cím" required>
        <input type="password" name="jelszo" placeholder="Jelszó" required>
        <input type="submit" value="Belépés">
    </form>
    <button id="helpBtn">Súgó</button>
    <?php if($errorMsg) echo "<div class='error'>$errorMsg</div>"; ?>
</div>

<!-- Sikeres belépés -->
<?php if($loginSuccess): ?>
<div class="login-box">
    <div class='success'>Sikeres bejelentkezés!<br>Kedvenc színed: <?= $szin ?></div>
    <button id="backBtn">Vissza</button>
</div>
<?php endif; ?>

<!-- Súgó modál -->
<div id="helpModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Visszafejtett felhasználók</h2>
        <pre>
katika@gmail.com*katica85
arpi40@freemail.hu*polip
zsanettka@hotmail.com*csillag12
hatizsak@protonmail.com*tracking
terpeszterez@citromail.hu*cukorka
nagysanyi@gmail.hu*julcsika
        </pre>
    </div>
</div>

<script>
const modal = document.getElementById("helpModal");
const btn = document.getElementById("helpBtn");
const close = document.getElementsByClassName("close")[0];
const loginBox = document.getElementById("loginBox");
const backBtn = document.getElementById("backBtn");

btn.onclick = () => modal.style.display = "block";
close.onclick = () => modal.style.display = "none";
window.onclick = (e) => { if(e.target === modal) modal.style.display = "none"; };

if(backBtn){
    backBtn.onclick = () => {
        loginBox.style.display = "block";
        document.body.style.background = 'linear-gradient(135deg, #74ebd5, #ACB6E5)';
        backBtn.parentElement.style.display = "none";
    };
}
</script>

</body>
</html>
