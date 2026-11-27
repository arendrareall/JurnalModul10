<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = isset($_POST["nama"]) ? trim($_POST["nama"]) : "";

    if ($nama == "") {
        http_response_code(400);
        echo "Input nama tidak boleh kosong!";
    } else {
        echo "Halo, " . $nama . "! Selamat datang di AJAX!";
    }
}
?>
