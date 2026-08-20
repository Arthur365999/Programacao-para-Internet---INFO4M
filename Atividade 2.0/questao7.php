<?php
$numero = 20;

while ($numero >= 0) {
    if ($numero % 5 == 0 && $numero != 0) {
        echo $numero . " - Múltiplo de 5\n";
    } elseif ($numero == 0) {
        echo $numero . " - Contagem encerrada!\n";
    } else {
        echo $numero . "\n";
    }

    $numero--;
}
?>