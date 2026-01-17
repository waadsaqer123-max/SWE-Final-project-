<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>أثَر | إنشاء حساب</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Amiri&display=swap" rel="stylesheet">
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

<h2>إنشاء حساب جديد</h2>
<form method="post">
    <input class="form-control mb-3" type="text" name="username" placeholder="اسم المستخدم" required>
    <input class="form-control mb-3" type="email" name="email" placeholder="البريد الإلكتروني" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="كلمة المرور" required>
    <input class="form-control mb-3" type="date" name="birthday" placeholder="تاريخ الميلاد" required>
    <button class="btn btn-brown" type="submit" name="register">تم إنشاء الحساب</button>
</form>

</div>
</div>

<?php
// معالجة إنشاء الحساب
if(isset($_POST['register'])){
    $name = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $birthday = $_POST['birthday'];

    $conn->query("INSERT INTO users (name,email,password) VALUES('$name','$email','$password')");
    echo "<script>alert('تم إنشاء الحساب بنجاح!');window.location='login.php';</script>";
}
?>

</body>
</html>