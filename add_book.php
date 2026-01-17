<?php
include 'config.php';
/*session_start();*/

/* حماية الصفحة – للأدمن فقط */
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: home.php");
    exit;
}

/* إضافة الكتاب */
if(isset($_POST['add_book'])){
    $title = $_POST['title'];
    $author = $_POST['author'];
    $year = $_POST['year'];
    $description = $_POST['description'];
    $category = $_POST['category'];

    /* رفع صورة الغلاف */
    if(isset($_FILES['cover']) && $_FILES['cover']['error'] == 0){
        $coverName = time() . "_" . $_FILES['cover']['name']; // لتفادي تكرار الأسماء
        $tmp = $_FILES['cover']['tmp_name'];
        move_uploaded_file($tmp, "images/covers/".$coverName);

        /* إدخال البيانات */
        $sql = "INSERT INTO books (title, author, year, description, cover, category)
                VALUES ('$title', '$author', '$year', '$description', '$coverName', '$category')";
        
        if($conn->query($sql)){
            header("Location: books.php");
            exit;
        } else {
            echo "SQL Error: " . $conn->error;
        }

    } else {
        echo "لم يتم رفع الصورة!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>أثَر | إضافة كتاب</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Amiri&display=swap" rel="stylesheet">

<style>
body{
    background:url('images/books.jpg') no-repeat center center fixed;
    background-size:cover;
    font-family:'Segoe UI', sans-serif;
}

.navbar{background-color:#5D4037;}
.navbar-brand{font-family:'Amiri', serif; font-size:28px; color:#EFEBE9;}
.nav-link{color:#EFEBE9 !important;}

.overlay{
    background-color:rgba(239,235,233,0.95);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.card{
    background-color:#EFEBE9;
    padding:40px;
    border-radius:25px;
    max-width:550px;
    width:100%;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h2{color:#5D4037; text-align:center; margin-bottom:25px;}
.btn-brown{background-color:#5D4037; color:white; border-radius:30px; padding:10px; width:100%;}
.btn-brown:hover{background-color:#4E342E;}
</style>
</head>

<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand ms-auto" href="home.php">أثَر</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="home.php">الرئيسية</a></li>
        <li class="nav-item"><a class="nav-link" href="books.php">الكتب</a></li>
        <li class="nav-item"><a class="nav-link" href="add_book.php">إضافة كتاب</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="overlay">
<div class="card">
<h2>📘 إضافة كتاب جديد</h2>

<form method="post" enctype="multipart/form-data">
    <input class="form-control mb-3" type="text" name="title" placeholder="اسم الكتاب" required>
    <input class="form-control mb-3" type="text" name="author" placeholder="اسم المؤلف" required>
    <input class="form-control mb-3" type="text" name="year" placeholder="سنة النشر" required>
    
    <select class="form-control mb-3" name="category" required>
        <option value="">اختر التصنيف</option>
        <option value="رواية">رواية</option>
        <option value="تطوير ذات">تطوير ذات</option>
        <option value="تاريخ">تاريخ</option>
        <option value="فكر">فكر</option>
        <option value="ديني">ديني</option>
    </select>
    
    <textarea class="form-control mb-3" name="description" rows="4" placeholder="نبذة مختصرة عن الكتاب" required></textarea>
    <input class="form-control mb-4" type="file" name="cover" required>

    <button class="btn btn-brown" type="submit" name="add_book">إضافة الكتاب</button>
</form>
</div>
</div>
</body>
</html>