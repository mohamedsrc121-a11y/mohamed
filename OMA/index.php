<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mohamed olin </title>
    <link rel="stylesheet" href="css/index.css">
    <?php 
    error_reporting(0);
    include ('connect.php');
    session_start();
    ?>

</head>
<body>
 <center>
       <h1>شركة سيد محمد</h1>
    <h2 class="haa">العنوان</h2>
    <h3 class="haa">الهاتف00000000000</h3>
    
    
       <a href="3" target="_blank"> <button>
    رابط سيد محمد
    </button></a>
    <?php 
    if (isSet ($_SESSION['usernameworkfile'])) {
            $n1 = $_SESSION['usernameworkfile'];
    $sql = "select * from wuser where wusername='$n1'";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()){
    $status = $row['status'];
    echo $status;
        ?>
        <p><?php echo ' مرحبأ بك  '. $row['wname']  ?></p>
         <a href="logo.php" > <button>
        تسجيل الخروج
    </button></a>
     <a href="
     <?php
     if ($status == 'مستخدم'): ?>
       us/us.php
     <?php endif ?>
    <?php if ($status == 'مدير'): ?>
       ad/ad.php
     <?php endif ?>
     <?php if ($status == 'موظف'): ?>
       em/em.php
     <?php endif ?>
     " > <button>
       الصفحةالشخصية
    </button></a>
    <?php
    }}else
    {?>
        <a href="adduser.php?q1=" > <button>
        تسجيل
    </button></a>
     <a href="logo.php" ><button>
       دخول
    </button></a>
    <?php
    }
    ?>
    <br>
    <img src="image/Capture1-removebg-preview.png" alt="خطا في الصورة" title="الصورة1">
    <p>اكتشف شغفك، أطلق العنان لإبداعك.
<br>
المعرفة بين يديك، في أي وقت ومن أي مكان.
<br>
تعلم اليوم، قُد المستقبل.
<br>
رحلة الألف ميل تبدأ بخطوة، ونحن دليلك.
<br>
المستقبل يبدأ هنا، حيث يلتقي الشغف بالتعلم.</p>
 </center>

</body>
</html>