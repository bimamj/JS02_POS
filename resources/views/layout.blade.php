<!DOCTYPE html>
<html>
<head>
    <title>Mini Laravel Store</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            margin: 0;
        }

        nav {
            background: #2f3640;
            padding: 15px;
        }

        nav a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }

        .container {
            padding: 20px;
        }

        .card {
            background: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        h1 {
            color: #2f3640;
        }
    </style>
</head>
<body>

<nav>
    <a href="/">Home</a>
    <a href="/category/food-beverage">Food</a>
    <a href="/category/beauty-health">Beauty</a>
    <a href="/category/home-care">Home Care</a>
    <a href="/category/baby-kid">Baby</a>
    <a href="/sales">Sales</a>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>