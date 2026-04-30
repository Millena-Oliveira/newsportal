<?php
include('includes/config.php');

?>
<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>News Portal | Contate-nos </title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/modern-business.css" rel="stylesheet">

  </head>

  <body>

    <!-- Navigation -->
    <?php include('includes/header.php');?>
    <!-- Page Content -->
    <div class="container">

<?php 
$pagetype='contactus';
$query=mysqli_query($con,"select PageTitle,Description from tblpages where PageName='$pagetype'");
while($row=mysqli_fetch_array($query))
{

?>
      <!-- Page Header -->
      <div class="row" style="margin-top: 2rem; margin-bottom: 1.5rem;">
        <div class="col-12">
          <div style="background: linear-gradient(135deg, #343a40, #23272b); border-radius: 12px; padding: 2rem 2.5rem; color: #fff; box-shadow: 0 4px 16px rgba(0,0,0,0.12);">
            <h1 style="font-family: 'Playfair Display', serif; font-size: 2rem; margin-bottom: 0.3rem; color: #fff;"><?php echo htmlentities($row['PageTitle'])?></h1>
          </div>
        </div>
      </div>

      <ol class="breadcrumb">
        <li class="breadcrumb-item">
          <a href="index.php">Home</a>
        </li>
        <li class="breadcrumb-item active">Contato</li>
      </ol>

      <!-- Intro Content -->
      <div class="row">

        <div class="col-lg-12">
          <div class="card">
            <div class="card-body" style="padding: 2rem;">
              <p style="font-size: 1rem; line-height: 1.9;"><?php echo $row['Description'];?></p>
            </div>
          </div>
        </div>
      </div>
      <!-- /.row -->
<?php } ?>
    
    </div>
    <!-- /.container -->

    <!-- Footer -->
 <?php include('includes/footer.php');?>

    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  </body>

</html>
