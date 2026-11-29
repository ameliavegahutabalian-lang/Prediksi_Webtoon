<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Dataset</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">

            <a class="navbar-brand" href="#">
                Prediksi Kepuasan Pengguna Webtoon
            </a>

            <a href="dashboard.php" class="btn btn-light">
                Dashboard
            </a>

        </div>
    </nav>

    <!-- Form Upload -->
    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-7">

                <div class="card shadow">

                    <div class="card-header bg-success text-white">

                        <h4 class="mb-0">
                            Upload Dataset CSV
                        </h4>

                    </div>

                    <div class="card-body">

                        <form action="proses_upload.php"
                              method="POST"
                              enctype="multipart/form-data">

                            <div class="mb-3">

                                <label class="form-label">
                                    Pilih File CSV
                                </label>

                                <input
                                    type="file"
                                    name="file_csv"
                                    class="form-control"
                                    accept=".csv"
                                    required>

                            </div>

                            <div class="d-grid gap-2">

                                <button type="submit"
                                        class="btn btn-success">

                                    Upload Dataset

                                </button>

                                <a href="dashboard.php"
                                   class="btn btn-secondary">

                                    Kembali ke Dashboard

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>