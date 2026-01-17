<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>أثَر | تسجيل الدخول</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- خط عربي جميل (قريب من الخط العثماني) -->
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
}

.card {
    background-color: #EFEBE9;
    padding: 40px;
    border-radius: 20px;
    text-align: center;
    max-width: 500px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

h2 {
    color: #5D4037;
    margin-bottom: 20px;
}

p.quote {
    color: #4E342E;
    font-size: 16px;
    margin-bottom: 25px;
    font-style: italic;
}

a.create-account {
    color: #5D4037;
    text-decoration: none;
}

a.create-account:hover {
    text-decoration: underline;
}

.btn-brown {
    background-color: #5D4037;
    color: #fff;
    border-radius: 30px;
    padding: 10px 25px;
    width: 100%;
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
    <a class="navbar-brand ms-auto" href="#">أثَر</a> <!-- الاسم باليمين -->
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
    <?php
    // اقتباس ترحيبي متغير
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

    <h2>تسجيل الدخول</h2>
    <form method="post">
        <input class="form-control mb-3" type="text" name="username" placeholder="اسم المستخدم" required>
        <input class="form-control mb-3" type="password" name="password" placeholder="كلمة المرور" required>
        <button class="btn btn-brown" type="submit" name="login">دخول</button>
    </form>

    <p class="mt-3">
        هل أنت مستخدم جديد؟ 
        <a href="register.php" class="create-account">قم بإنشاء حساب من هنا</a>
    </p>
</div>
</div>

<?php
// معالجة تسجيل الدخول
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE name='$username'");
    if($res->num_rows > 0){
        $user = $res->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            header("Location: home.php");
            exit;
        } else {
            echo "<script>alert('كلمة المرور غير صحيحة');</script>";
        }
    } else {
        echo "<script>alert('اسم المستخدم غير موجود');</script>";
    }
}
?>

</body>
</html>