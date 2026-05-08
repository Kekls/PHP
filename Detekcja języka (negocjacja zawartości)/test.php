<?php

include('LangDetect.php'); 
$supported = ['PL', 'EN', 'IT', 'DE', 'RU'];
$selectedLanguage = isset($_GET['lang']) ? strtoupper($_GET['lang']) : '';
// if(isset($_COOKIE['lastlang'])){
//     $selectedLanguage = $_COOKIE[$cookie_name];
// }
// if ($selectedLanguage && in_array($selectedLanguage, $supported)) {
//     setcookie('lastlang', $selectedLanguage, time() + 3600 * 24 * 30, '/');  // Set cookie for 30 days
// }


if (empty($selectedLanguage)) {
    $found = false;
    foreach ($langtab as $temp) {
        if (in_array($temp, $supported)) {
            $selectedLanguage = $temp;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $selectedLanguage = 'EN'; 
    }
}

if(!in_array($selectedLanguage, $supported)){
    echo "Sorry we do not support this language: " . $selectedLanguage . " <br>";
    echo "We will choose an english language for you<br>";
    $selectedLanguage = 'EN';
}

$filePath = __DIR__ . "/languages/" . $selectedLanguage . ".json";

$paragraphs = [];
if (file_exists($filePath)) {
    $jsonData = file_get_contents($filePath);
    $data = json_decode($jsonData, true);

    if (isset($data['paragraphs'])) {
        $paragraphs = $data['paragraphs'];
    } else {
        echo "<br>Paragraphs not found in the file: <br>" . $filePath;
    }
} else {
    echo "File not found: <br>" . $filePath;
}





echo "<form method='GET'>";
echo "<label for='lang'>Choose a language:</label>";
echo "<select name='lang' id='lang' onchange='this.form.submit();'>";

foreach ($supported as $lang) {
    echo "<option value='$lang' " . ($selectedLanguage == $lang ? 'selected' : '') . ">$lang</option>";
}

echo "</select>";
echo "</form>";

if (!empty($paragraphs)) {
    echo "<div>";
    foreach ($paragraphs as $key => $paragraph) {
        echo "<p>" . htmlspecialchars($paragraph) . "</p>";
    }
    echo "</div>";
} else {
    echo "<p>No content available for the selected language.</p>";
}

?>