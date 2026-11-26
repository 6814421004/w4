<?php
$pageTitle = "w04";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<div class="grid md:grid-cols-12 gap-6 items-stretch min-h-[70vh]">
    <div class="md:col-span-12">
        <?php
        echo "User Agent: " . htmlspecialchars($_SERVER["HTTP_USER_AGENT"] ?? '-') . "<br>";
        echo "Host: " . htmlspecialchars($_SERVER["HTTP_HOST"] ?? '-') . "<br>";
        echo "SERVER_SOFTWARE: " . htmlspecialchars($_SERVER["SERVER_SOFTWARE"] ?? '-') . "<br>";
        echo "SCRIPT_FILENAME: " . htmlspecialchars($_SERVER["SCRIPT_FILENAME"] ?? '-') . "<br>";
        ?>
    </div>
</div>