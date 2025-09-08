<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Meja - Restoran Enak</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f7f7f7; }
        .container-box {
            max-width: 400px;
            margin: 80px auto;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.10);
            padding: 36px 32px;
            text-align: center;
        }
        @media (max-width: 576px) {
            .container-box {
                max-width: 100vw;
                margin: 0;
                border-radius: 0;
                min-height: 100vh;
                box-shadow: none;
                padding: 32px 8vw 24px 8vw;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            h2 { font-size: 1.4rem; margin-bottom: 2rem; }
            .form-label { font-size: 1.1rem; }
            select, button { font-size: 1.1rem !important; }
            .btn { padding: 0.9rem 0; }
        }
    </style>
</head>
<body>
    <div class="container-fluid px-0">
        <div class="container-box">
            <h2 class="mb-4 text-danger fw-bold">Selamat Datang di Restoran Enak</h2>
            <div class="mb-3 text-start">
                <label for="meja" class="form-label fw-bold">Pilih Nama Meja Anda:</label>
                <select id="meja" class="form-select form-select-lg">
                    <option value="" selected disabled>-- Pilih Meja --</option>
                    <option value="Meja 1">Meja 1</option>
                    <option value="Meja 2">Meja 2</option>
                    <option value="Meja 3">Meja 3</option>
                    <option value="Meja 4">Meja 4</option>
                    <option value="Meja 5">Meja 5</option>
                </select>
            </div>
            <button onclick="pesanMakan()" class="btn btn-danger btn-lg w-100 mt-3 fw-bold shadow-sm">Memesan Makan</button>
        </div>
    </div>
</body>
</html>
?>