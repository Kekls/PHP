<?php
ini_set('memory_limit', '512M');

echo '<head><style>
    td, table {
        border:1px solid black;
        border-collapse:collapse;
    }

    tr:nth-child(2n+1){
        background-color:rgb(157, 203, 255);
    }
    
    tr:nth-child(1){
        background-color:rgb(227, 228, 229);
        font-weight: bold;
        text-align: center;
        font-size: 15px;
    }
</style></head>';

$filename = "Wykaz_szkół_i_placówek_wg_stanu_na_30.IX._2018_w.5.csv";
if ($handle = fopen($filename, "r")) { // otwieram pliczek
    $selectT = [];
    $selectW = [];
    $selectP = [];
    $selectG = [];
    $dataRows = [];
    $check = false;

    $selectedColumns = [0, 5, 6, 7, 9, 12, 14, 16, 17, 18, 19, 20, 22, 47];

    if ($data = fgetcsv($handle, 1000, ",", '"', "\\")) {
        $filteredData = [];
        foreach ($selectedColumns as $col) {
            $filteredData[] = isset($data[$col]) ? $data[$col] : '';
        }
        $dataRows[] = $filteredData;
    }
    
    while (($data = fgetcsv($handle, 1000, ",", '"', "\\")) !== FALSE) {
        $filteredData = [];
        foreach ($selectedColumns as $col) {
            $value = isset($data[$col]) ? $data[$col] : '';
    
            // Make column 22 a clickable link
            if ($col == 22 && !empty($value)) {
                if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
                    $value = '<a href="' . htmlspecialchars($value) . '" target="_blank">' . htmlspecialchars($value) . '</a>';
                } else {
                    $value = '<a href="http://' . htmlspecialchars($value) . '" target="_blank">' . htmlspecialchars($value) . '</a>';
                }
            }
    
            $filteredData[] = $value;
        }
        $dataRows[] = $filteredData;
    
        // Add values to select dropdowns
        $selectW[] = $data[5];  // województwo
        $selectP[] = $data[6];  // powiat
        $selectG[] = $data[7];  // gmina
        $selectT[] = $data[12]; // typ
    }

    // Remove duplicates and sort
    $selectT = array_unique($selectT);
    $selectW = array_unique($selectW);
    $selectP = array_unique($selectP);
    $selectG = array_unique($selectG);
    natsort($selectT);
    natsort($selectW);
    natsort($selectP);
    natsort($selectG);

    // Filter form
    echo '<form method="GET">'
        . '<label>Miejscowość</label><br><input type="text" name="miejscowosc" placeholder="Szczecin"><br>'
        .'<label>Typ szkoły</label><br><select name="typ">'
        . '<option></option>';
    foreach ($selectT as $sectT) {
        echo '<option value="' . $sectT . '">' . $sectT . '</option>';
    }
    echo '</select><br>'

        . '<label>Województwo</label><br><select name="wojewodztwo">'
        . '<option value=""></option>';
    foreach ($selectW as $sectW) {
        echo '<option value="' . $sectW . '">' . $sectW . '</option>';
    }
    echo '</select><br>'
        . '<label>Powiat</label><br><select name="powiat">'
        . '<option value=""></option>';
    foreach ($selectP as $sectP) {
        echo '<option value="' . $sectP . '">' . $sectP . '</option>';
    }
    echo '</select><br>'
        . '<label>Gmina</label><br><select name="gmina">'
        . '<option value=""></option>';
    foreach ($selectG as $sectG) {
        echo '<option value="' . $sectG . '">' . $sectG . '</option>';
    }
    echo '</select><br>'
        . '<input type="submit" value="Filtruj"><input type="reset" value="Resetuj">'
        . '</form>';

    // Get the filter values
    $miejscowosc = isset($_GET['miejscowosc']) ? urldecode($_GET['miejscowosc']) : '';
    $typ = isset($_GET['typ']) ? urldecode($_GET['typ']) : '';
    $wojewodztwo = isset($_GET['wojewodztwo']) ? urldecode($_GET['wojewodztwo']) : '';
    $powiat = isset($_GET['powiat']) ? urldecode($_GET['powiat']) : '';
    $gmina = isset($_GET['gmina']) ? urldecode($_GET['gmina']) : '';

    if(!(empty($miejscowosc)) || !(empty($typ)) || !(empty($wojewodztwo)) || !(empty($powiat)) || !(empty($gmina))){//sprawdza czyzostaly zastosowane filtry w celu wyswietlenia lini 1
        $check = true;
    }

    // Filter the rows based on the selected filters
    $filteredRows = [];
    foreach ($dataRows as $data) {
        // Case-insensitive, partial matching for all fields
        if (
            (empty($miejscowosc) || stripos(trim($data[4]), trim($miejscowosc)) !== false) &&
            (empty($typ) || stripos(trim($data[5]), trim($typ)) !== false) &&
            (empty($wojewodztwo) || stripos(trim($data[1]), trim($wojewodztwo)) !== false) &&
            (empty($powiat) || stripos(trim($data[2]), trim($powiat)) !== false) &&
            (empty($gmina) || stripos(trim($data[3]), trim($gmina)) !== false)
        ) {
            $filteredRows[] = $data;
        }
    }

    // Paginacja
    $per_page = 250; // Number of rows per page
    $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $current_page = max($current_page, 1);

    $total_rows = count($filteredRows);  // ile lini
    $total_pages = ceil($total_rows / $per_page);  // ile stron

    $offset = ($current_page - 1) * $per_page;

    $posts = array_slice($filteredRows, $offset, $per_page);

    if ($current_page > 1 || $check == true) { // zawsze pojawi sie linia naglowkowa
        $first_row = reset($dataRows);  
        $posts = array_merge([$first_row], $posts);  
    }

    // Print the table
    if (count($posts) > 0) {
        echo '<table>';
        foreach ($posts as $post) {
            echo '<tr>';
            foreach ($post as $out) {
                echo '<td>' . htmlspecialchars_decode($out) . '</td>'; 
            }
            echo '</tr>';
        }
        echo '</table>';
    } else {
        echo 'Brak wyników.';
    }

    // Pagination links
    echo '<div class="pagination">';
    if ($current_page > 1) {
        echo '<a href="?page=1&wojewodztwo=' . $wojewodztwo . '&powiat=' . $powiat . '&gmina=' . $gmina . '&miejscowosc=' . $miejscowosc . '&typ=' . $typ . '">Pierwsza strona</a> ';
        echo '<a href="?page=' . ($current_page - 1) . '&wojewodztwo=' . $wojewodztwo . '&powiat=' . $powiat . '&gmina=' . $gmina . '&miejscowosc=' . $miejscowosc . '&typ=' . $typ . '">Poprzednia</a> ';
    }
    for ($i = 1; $i <= $total_pages; $i++) {
        if ($i == $current_page) {
            echo '<strong>' . $i . '</strong> ';
        } else {
            echo '<a href="?page=' . $i . '&wojewodztwo=' . $wojewodztwo . '&powiat=' . $powiat . '&gmina=' . $gmina . '&miejscowosc=' . $miejscowosc . '&typ=' . $typ . '">' . $i . '</a> ';
        }
    }
    if ($current_page < $total_pages) {
        echo '<a href="?page=' . ($current_page + 1) . '&wojewodztwo=' . $wojewodztwo . '&powiat=' . $powiat . '&gmina=' . $gmina . '&miejscowosc=' . $miejscowosc . '&typ=' . $typ . '">Następna</a> ';
        echo '<a href="?page=' . $total_pages . '&wojewodztwo=' . $wojewodztwo . '&powiat=' . $powiat . '&gmina=' . $gmina . '&miejscowosc=' . $miejscowosc . '&typ=' . $typ . '">Ostatnia strona</a>';
    }
    echo '</div>';

    fclose($handle);
} else {
    echo 'Nie udało się otworzyć pliku...';
}
?>