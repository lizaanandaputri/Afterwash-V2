
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Program Laundry')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #1769aa;
            --primary-dark: #104d82;
            --primary-light: #eaf4fc;
            --background: #f5f8fc;
            --text: #263445;
            --muted: #8391a2;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: var(--background);
            color: var(--text);
            margin: 0;
        }

        a {
            text-decoration: none;
        }

        .main-navbar {
            background: #fff;
            padding: 15px 35px;
            border-bottom: 1px solid #edf0f5;
            box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        }

        .brand-name {
            font-size: 21px;
            font-weight: 700;
            color: var(--primary);
        }

        .brand-icon {
            background: var(--primary-light);
            color: var(--primary);
            padding: 9px 12px;
            border-radius: 12px;
            margin-right: 8px;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            border-radius: 9px;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(30,60,90,0.05);
        }

        .form-control, .form-select {
            border-radius: 9px;
            padding: 11px 13px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(23,105,170,0.10);
        }

        .page-content {
            padding: 30px;
            min-height: 80vh;
        }

        .text-primary-custom {
            color: var(--primary);
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: var(--muted);
            font-size: 13px;
        }

        @media(max-width: 768px) {
            .main-navbar {
                padding: 13px 16px;
            }

            .page-content {
                padding: 18px 12px;
            }
        }

            </style>

    @stack('styles')
</head>

<body>

    @yield('content')

    <footer class="footer">
        &copy; {{ date('Y') }} Program Laundry.
        Semua Hak Dilindungi.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
