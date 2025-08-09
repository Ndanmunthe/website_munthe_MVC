<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= isset($data['judul']) ? $data['judul'] : 'My App'; ?></title>
    <link rel="stylesheet" href="../public/css/home.css">
</head>
<body>
    <nav class="navbar">
    <div class="logo">Munthe</div>
    <ul class="nav-links">
        <li><a href="../public/home">Home</a></li>
        <li><a href="../public/about">Tentang</a></li>
        <li><a href="../public/services">Layanan</a></li>
        <li><a href="../public/contact">Kontak</a></li>
    </ul>
    <div class="menu-toggle" id="menu-toggle">☰</div>
    </nav>
    <div class="main-content">
        <?php require_once $data['content']; ?>
    </div>
    <script src="../public/js/home.js"></script>
</body>
</html>