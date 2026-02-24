<!doctype html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Jamin')</title>

    <style>
        :root {
            --primary: #6f42c1;
            --primary-dark: #5936a2;
            --bg: #f8f9fa;
            --text: #333;
            --border: #e0e0e0;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: var(--bg);
            color: var(--text);
        }

        /* Navbar */
        nav {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            display: flex;
            gap: 20px;
        }

        nav a {
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
        }

        nav a:hover {
            color: var(--primary-dark);
        }

        /* Container */
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h1 {
            margin-bottom: 20px;
            font-size: 28px;
        }

        /* Buttons */
        button, .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover, .btn:hover {
            background: var(--primary-dark);
        }

        select {
            padding: 6px;
            border-radius: 6px;
            border: 1px solid var(--border);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.04);
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background: #f1f1f1;
            font-weight: 600;
            font-size: 14px;
        }

        tr:not(:last-child) {
            border-bottom: 1px solid var(--border);
        }

        tr:hover {
            background: #fafafa;
        }

        /* Alerts */
        .alert {
            padding: 12px;
            border-radius: 6px;
            background: #fff3cd;
            border: 1px solid #ffeeba;
            margin-top: 15px;
        }

        /* Box */
        .box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.04);
        }

        /* Pagination */
        .pagination {
            margin-top: 20px;
        }

        .pagination a,
        .pagination span {
            padding: 6px 10px;
            margin-right: 4px;
            border-radius: 4px;
            text-decoration: none;
            border: 1px solid var(--border);
            color: var(--primary);
        }

        .pagination .active span {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* Footer */
        footer {
            text-align: center;
            margin: 60px 0 20px;
            color: #888;
            font-size: 13px;
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('allergenen.index') }}">Overzicht Allergenen</a>
</nav>

<div class="container">
    @yield('content')
</div>

<footer>
    © {{ date('Y') }} Jamin - Backend Opdracht 4
</footer>

</body>
</html>