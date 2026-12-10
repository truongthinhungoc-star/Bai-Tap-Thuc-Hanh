
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3efff;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 500px;
            margin-top: 100px;
        }

        .card {
            border: none;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(100, 70, 150, 0.1);
        }

        h2 {
            color: #7653b5;
            font-weight: bold;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
        }

        .btn-custom {
            background: #8865c7;
            color: white;
            padding: 12px;
            border-radius: 10px;
            border: none;
        }

        .btn-custom:hover {
            background: #704bad;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card">

            <h2 class="text-center mb-2">Student Form</h2>

            <p class="text-center text-muted mb-4">
                Enter your student information
            </p>

            <form action="result.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name"
                           class="form-control"
                           placeholder="Enter your name" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Age</label>
                    <input type="number" name="age"
                           class="form-control"
                           placeholder="Enter your age"
                           min="0" required>
                </div>

                <button type="submit" class="btn btn-custom w-100">
                    Create Student
                </button>

            </form>

        </div>
    </div>

</body>
</html>
