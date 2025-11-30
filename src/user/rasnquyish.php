<?php
include_once 'ximoya.php';
$id=$_SESSION['id'];
$message = '';
$messageType = '';
$xabar = $_GET['message'];

 #  header("Location: newmessage.php?message=Sizning+rasmingiz+3MB+dan+katta&messageType=danger");
 #   exit;
  #  }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {    
   $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
   $_FILES['image']['name']= time() . $id . '.' . $ext;
   $t = move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$_FILES['image']['name']);

      
    
    $image = $_FILES['image']['name']; // This is just the image name, not file upload
    $sana = date('Y-m-d H:i:s');
    
    $query = "INSERT INTO users ( rasm) 
              VALUES ('$image')";
    
    if (mysqli_query($link, $query)) {
        $message = "Yangilik muvaffaqiyatli qo'shildi!";
        $messageType = "success";
    } else {
        $message = "Xatolik: " . mysqli_error($link);
        $messageType = "error";
    }
          }
             
   
?>

<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add News - LoginUz</title>
</head>
<body>
    <div class="dashboard">
      
        <div class="main-content">
            <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($xabar)): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo $xabar; ?>
            </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form action="" method="POST" enctype="multipart/form-data"> 

                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" id="image" name="image" class="form-control" accept=".jpg , .png ,.WMV"  placeholder="Rasm fayl nomini kiriting (masalan, image.jpg)" >
                    </div>
                    
                    <div class="buttons">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Maqolani saqlash  </button>
                        <a href="statistics.php" class="btn btn-secondary"><i class="fas fa-times"></i> Bekor qilish</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.querySelector('.menu-toggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>