<?php
$suhu = 36.8;

if($suhu <35.0) {
    echo "suhu terlalu rendah (hipotermia)";
} elseif ($suhu >= 35.0 && $suhu <= 37.5) {
    echo "suhu normal.";
} else {
    echo "demam";
}
?>