<?php
$name = $_GET["name"];
if ($name === ""){
    echo "Bienvenue Anonyme !";
}

else{
    echo "Bienvenue $name !";
}
?>