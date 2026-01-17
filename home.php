<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>أثَر | الرئيسية</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- خط عربي جميل -->
<link href="https://fonts.googleapis.com/css2?family=Amiri&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="css/style.css">

<style>
body {
    background: url('images/books.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Segoe UI', sans-serif;
}

.navbar {
    background-color: #5D4037;
}

.navbar-brand {
    font-family: 'Amiri', serif;
    font-size: 28px;
    color: #EFEBE9;
}

.nav-link {
    color: #EFEBE9 !important;
}

.overlay {
    background-color: rgba(239,235,233,0.93);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.card {
    background-color: #EFEBE9;
    padding: 50px;
    border-radius: 25px;
    text-align: center;
    max-width: 650px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

h1 {
    color: #5D4037;
    font-weight: bold;
    font-size: 34px;
    margin-bottom: 15px;
}

p.welcome-text {
    color: #4E342E;
    font-size: 18px;
    margin-bottom: 25px;
    font-weight: bold;
}

p.quote {
    color: #6D4C41;
    font-size: 16px;
    font-style: italic;
    margin-bottom: 30px;
}

.btn-brown {
    background-color: #5D4037;
    color: #fff;
    border-radius: 30px;
    padding: 12px 30px;
    font-size: 18px;
}

.btn-brown:hover {
    background-color: #4E342E;
}
</style>
</head>
<body>

<!-- الهيدر -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand ms-auto" href="#">أثَر</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="home.php">الرئيسية</a></li>
        <li class="nav-item"><a class="nav-link" href="books.php">الكتب</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="overlay">
<div class="card">

<h1>مرحبًا بك في أَثَر 📚</h1>

<p class="welcome-text">
هنا لا تحفظ الكتب فقط بل تصنع الأفكار وتكبر الأحلام… اختر كتابك ودع القراءة تأخذك حيث تريد
</p>

<?php
// اقتباسات عشوائية
$quotes = [
    "اقرأ… واترك للمعرفة أثرًا",
    "هنا تبدأ الرحلة بين السطور",
    "كتاب اليوم، فكر الغد",
    "قد يكون هذا الكتاب هو الأثر الذي تبحث عنه",
    "القراءة ليست هواية، بل حياة"
];
$quote = $quotes[array_rand($quotes)];
?>
<p class="quote"><?php echo $quote; ?></p>

<a href="books.php" class="btn btn-brown">
    <i class="fa-solid fa-book"></i> ابدأ رحلتك
</a>

</div>
</div>

</body>
</html>