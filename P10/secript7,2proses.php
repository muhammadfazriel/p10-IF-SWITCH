<html>
<head>
    <title>Mencari Status Bilangan</title>
</head>
<body>
    <h1>Mencari Status Bilangan</h1>

    <?php
    // Menerima input bilangan dari formulir script7-2.php
    $bilangan = $_POST['bil'];

    //---------------------------------------------------------
    // CARA KE - 1: MENGGUNAKAN IF-ELSE BERSARANG DAN ECHO LANGSUNG
    //---------------------------------------------------------
    
    echo "<h3>Cara ke - 1: If-Else Bersarang</h3>";

    if ($bilangan > 0) {
        echo "<p>Bilangan **$bilangan** adalah **positif**</p>";
    } else {
        if ($bilangan < 0) {
            echo "<p>Bilangan **$bilangan** adalah **negatif**</p>";
        } else {
            echo "<p>Bilangan **$bilangan** adalah **nol**</p>";
        }
    }

    //---------------------------------------------------------
    // CARA KE - 2: MENGGUNAKAN IF-ELSE BERSARANG UNTUK MENGISI VARIABEL STATUS
    //---------------------------------------------------------
    
    echo "<h3>Cara ke - 2: Mengisi Variabel Status</h3>";

    if ($bilangan > 0) {
        $status = "positif";
    } else {
        if ($bilangan < 0) {
            $status = "negatif";
        } else {
            $status = "nol";
        }
    }

    echo "<p>Bilangan **$bilangan** adalah bilangan **$status**</p>";

    ?>

</body>
</html>