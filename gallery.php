<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>GeoNails Gallery</title>
  <link rel="stylesheet" href="style_gallery.css">
</head>
<body style="background: url('2.jpg'); background-size: cover;">

  <div class="card">
    <h1>💅 Our Work at GeoNails 💅</h1>
    <p>Browse some of the nail designs and styles created with care and precision.</p>
    
    <div class="gallery">
      <?php
      $dir = "images/";
      $images = glob($dir . "*.{jpg,jpeg,png,gif}", GLOB_BRACE);
      foreach($images as $image) {
        echo "<div class='image-box'><img src='$image' alt='Nail design'></div>";
      }
      ?>
    </div>

    <a href="index.php" class="btn">🏠 Back to Home</a>
  </div>

  <!-- FOOTER -->
  <footer class="footer">
    <p>© 2025 GeoNails | All rights reserved</p>
    <p>📞 Phone: 07761390965 | ✉️ Email: geonail@yahoo.com</p>
  </footer>

</body>
</html>

