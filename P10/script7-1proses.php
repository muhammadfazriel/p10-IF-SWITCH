<html>
<head>
    <title>Mencari Bilangan Terbesar dari 3 Bilangan</title>
</head>
<body>
    <h1>Mencari Bilangan Terbesar dari 3 Bilangan</h1>

    <?php
    // Membaca input dari formulir (Menggunakan metode POST)
    $bilangan1 = $_POST['bil1'];
    $bilangan2 = $_POST['bil2'];
    $bilangan3 = $_POST['bil3'];

    echo "<h3>Nilai Input:</h3>";
    echo "Bilangan 1: **$bilangan1**<br>";
    echo "Bilangan 2: **$bilangan2**<br>";
    echo "Bilangan 3: **$bilangan3**<br>";
    echo "<hr>";

    //---------------------------------------------------------
    // CARA KE - 1: MENGGUNAKAN VARIABEL SEMENTARA
    //---------------------------------------------------------
    
    echo "<h3>Cara ke - 1: Menggunakan Variabel Sementara</h3>";

    // Langkah 1: Membandingkan bilangan 1 dan 2
    if ($bilangan1 > $bilangan2) {
        $maxSementara = $bilangan1;
    } else {
        $maxSementara = $bilangan2;
    }

    // Langkah 2: Membandingkan hasil sementara ($maxSementara) dengan bilangan 3
    if ($bilangan3 > $maxSementara) {
        $maxAkhir = $bilangan3;
    } else {
        $maxAkhir = $maxSementara;
    }

    echo "<p>Nilai maksimum dari **$bilangan1**, **$bilangan2**, dan **$bilangan3** adalah : **$maxAkhir**</p>";

    //---------------------------------------------------------
    // CARA KE - 2: MENGGUNAKAN KOMBINASI AND (&&)
    //---------------------------------------------------------

    echo "<h3>Cara ke - 2: Menggunakan Kombinasi AND (&&)</h3>";
    
    // Idenya langsung membandingkan masing-masing bilangan dengan bilangan yang lain.
    // Misal: jika bil 1 > bil 2 dan bil 1 > bil 3, maka max adalah bil 1.
    
    if (($bilangan1 > $bilangan2) && ($bilangan1 > $bilangan3)) {
        $maxAkhir = $bilangan1;
    } else {
        if (($bilangan2 > $bilangan1) && ($bilangan2 > $bilangan3)) {
            $maxAkhir = $bilangan2;
        } else {
            // Jika bukan bil 1 atau bil 2 yang terbesar, pasti bil 3
            if (($bilangan3 > $bilangan1) && ($bilangan3 > $bilangan2)) { 
                $maxAkhir = $bilangan3;
            } else {
                // Tambahan: menangani kasus bilangan sama besar (misal: 10, 10, 5)
                $maxAkhir = $bilangan1; 
            }
        }
    }

    echo "<p>Nilai maksimum dari **$bilangan1**, **$bilangan2**, dan **$bilangan3** adalah : **$maxAkhir**</p>";

    //---------------------------------------------------------
    // CARA KE - 3: MENGGUNAKAN IF-ELSE BERSARANG (NESTED)
    //---------------------------------------------------------
    
    echo "<h3>Cara ke - 3: Menggunakan IF-ELSE Bersarang</h3>";
    
    // Idenya hampir sama dengan cara ke-1, tapi tidak dengan mencari max sementara.
    
    if ($bilangan1 > $bilangan2) {
        // Jika bil 1 > bil 2, cek apakah bil 1 > bil 3
        if ($bilangan1 > $bilangan3) {
            $maxAkhir = $bilangan1;
        } else {
            // Jika bil 1 > bil 2 TAPI bil 1 < bil 3, maka bil 3 adalah yang terbesar
            $maxAkhir = $bilangan3;
        }
    } else {
        // Jika bil 2 >= bil 1, cek apakah bil 2 > bil 3
        if ($bilangan2 > $bilangan3) {
            $maxAkhir = $bilangan2;
        } else {
            // Jika bil 2 >= bil 1 TAPI bil 2 < bil 3, maka bil 3 adalah yang terbesar
            $maxAkhir = $bilangan3;
        }
    }

    echo "<p>Nilai maksimum dari **$bilangan1**, **$bilangan2**, dan **$bilangan3** adalah : **$maxAkhir**</p>";
    
    //---------------------------------------------------------

    ?>
</body>
</html>