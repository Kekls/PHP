<!DOCTYPE html>
<html>
<body>

<?php
if (isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
    $accept_language = $_SERVER['HTTP_ACCEPT_LANGUAGE'];  


$exploded = explode(',',$accept_language);

$temptab = [];
$langtab = [];

foreach($exploded as $language) {
$atoms = explode(';', $language)[0];

if(!in_array($atoms, $temptab))
{
    $temptab[] = $atoms;
}
}

foreach($temptab as $language2){
$atoms2 = explode('-', $language2)[0];

if(!in_array($atoms2, $langtab)){
$langtab[] = $atoms2;
}

}

$langtab = array_unique($langtab);

foreach ($langtab as $key => $value) {
    if (is_string($value)) {
        $langtab[$key] = strtoupper($value);
    }
}
}
else{
echo 'No Accept-Language header found!';
}

?>

</body>
</html>