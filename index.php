<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SISTEM ASPMB</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background-color: #0a192f; /* Warna dasar Biru Navy Gelap */
            color: #e6f1ff; /* Warna teks utama agar kontras dan nyaman dibaca */
        }

        /* Mengubah background navbar menjadi navy yang sedikit lebih terang agar berdimensi */
        .navbar-custom {
            background-color: #172a45 !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Memastikan warna link menu navbar terlihat jelas */
        .navbar-custom .nav-link {
            color: #ebedf4 !important;
            transition: color 0.3s ease;
        }
        
        .navbar-custom .nav-link:hover {
            color: #0e0e78 !important; 
        }
    </style>
</head>
<body>
    
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold text-white" href="#">
            ASPMB
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse"
             id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        HOME
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="buatakun.php">
                        REGISTRASI
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="login.php">
                        LOGIN
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>