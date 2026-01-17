<?php
include 'config.php';
/*session_start();*/

/* جلب الكتب من قاعدة البيانات */
$result = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>أثَر | الكتب</title>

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
    background-color: rgba(239,235,233,0.95);
    min-height:100vh;
    padding:40px 0;
}

.card{
    border-radius:20px;
    overflow:hidden;
    transition:0.3s;
}

.card:hover{
    transform: translateY(-5px);
}

.card-title{
    color:#5D4037;
}

.category{
    background-color:#D7CCC8;
    padding:5px 10px;
    border-radius:15px;
    font-size:13px;
    display:inline-block;
}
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
        <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role']=='admin'){ ?>
        <li class="nav-item"><a class="nav-link" href="add_book.php">إضافة كتاب</a></li>
        <?php } ?>
      </ul>
    </div>
  </div>
</nav>

<div class="overlay">
<div class="container">
<h2 class="text-center mb-5" style="color:#5D4037;">📚 مكتبة أثَر</h2>

<div class="row">
<?php while($book = $result->fetch_assoc()){ ?>
<div class="col-md-4 mb-4">
  <div class="card shadow">
    <img src="images/covers/<?php echo $book['cover']; ?>" style="width:100%; height:220px; object-fit:cover;">
    <div class="card-body">
      <h5 class="card-title"><?php echo $book['title']; ?></h5>
      <p class="card-text mb-1">✍ <?php echo $book['author']; ?></p>
      <span class="category mb-2"><?php echo $book['category']; ?></span>
      <p class="card-text text-muted mt-3" style="font-size:14px;"><?php echo $book['description']; ?></p>
    </div>
  </div>
</div>
<?php } ?>

<?php if($result->num_rows==0){ ?>
<p class="text-center">لا توجد كتب مضافة بعد 📖</p>
<?php } ?>

</div>
</div>
</div>

</body>
</html>