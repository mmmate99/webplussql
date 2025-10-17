<?php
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
        $decoded[] = $decodedLine;
    }

    return $decoded;
}

$decodedLines = decodePasswordFile("password.txt");

echo "<h2>Visszafejtett tartalom:</h2><pre>";
foreach ($decodedLines as $line) {
    echo htmlspecialchars($line) . "\n";
}
echo "</pre>";
