<?php
$numero = 15;

if ($numero % 3 == 0 && $numero % 5 == 0) {
    echo "O número {$numero} é múltiplo de 3 e 5 ao mesmo tempo.";
} elseif ($numero % 3 == 0) {
    echo "O número {$numero} é múltiplo de 3.";
} elseif ($numero % 5 == 0) {
    echo "O número {$numero} é múltiplo de 5.";
} else {
    echo "O número {$numero} não é múltiplo de 3 nem de 5.";
}
?>