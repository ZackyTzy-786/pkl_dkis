<?php

$jurusan = "RPL";

switch ($role) {
    case "RPL":
        echo "Rekayasa Perangkat Lunak.";
        break;
    case "TKJ":
        echo "Teknik Komputer dan Jaringan";
        break;
    case "DKV":
        echo "Desain Komunikasi Visual.";
        break;
    default:
        echo "Jurusan tidak dikenali! (lu siapa jir?)";
}

?>
