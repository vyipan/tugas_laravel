<!DOCTYPE html>
<html>
<head>
    <title>ProductMaster</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .title {
            text-align: center;
            color: #2563eb;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        input {
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 10px;
            color: #6b7280;
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #f1f5f9;
        }

        .btn {
            padding: 6px 14px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary { background: #3b82f6; color: white; }
        .btn-warning { background: #f59e0b; color: white; }
        .btn-danger { background: #ef4444; color: white; }

        .action-group {
            display: flex;
            gap: 8px;
        }

        .alert {
            background: #d1fae5;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        /* 🔥 RESPONSIVE */
        @media (max-width: 768px) {

            body {
                padding: 20px;
            }

            .container {
                max-width: 100%;
            }

            form {
                flex-direction: column !important;
            }

            input {
                width: 100% !important;
            }

            button {
                width: 100%;
            }

            table, thead, tbody, th, td, tr {
                display: block;
                width: 100%;
            }

            thead {
                display: none;
            }

            tr {
                margin-bottom: 15px;
                background: white;
                padding: 10px;
                border-radius: 10px;
            }

            td {
                display: flex;
                justify-content: space-between;
                padding: 8px 0;
            }

            td:nth-child(1)::before { content: "No"; font-weight:bold; }
            td:nth-child(2)::before { content: "Nama"; font-weight:bold; }
            td:nth-child(3)::before { content: "Harga"; font-weight:bold; }
            td:nth-child(4)::before { content: "Aksi"; font-weight:bold; }

            .action-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">
    @yield('content')
</div>

<script>
    setTimeout(() => {
        const alert = document.getElementById('success-alert');
        if (alert) {
            alert.style.transition = "opacity 0.5s";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        }
    }, 5000);
</script>

</body>
</html>