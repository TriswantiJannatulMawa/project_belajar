<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DeCafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
  <body style="height: 3000px">
    <!-- header -->
    <?php include "header.php"; ?>
    <!-- end header -->
    <div class="container-lg">
        <div class="row">
            <!-- sidebar -->
            <?php include "sidebar.php"; ?>
            <!-- conten -->
            <?php
            if(isset ($_GET['x']) && $_GET['x']=='home'){
                include "home.php";
            }elseif(isset ($_GET['x']) && $_GET['x']=='order'){
                include "order.php";
            }elseif(isset ($_GET['x']) && $_GET['x']=='customer'){
                include "customer.php";
            }elseif(isset ($_GET['x']) && $_GET['x']=='product'){
                include "product.php";
            }elseif(isset ($_GET['x']) && $_GET['x']=='report'){
                include "report.php";
            }
            ?>
        </div>
    </div>
    <?php include "footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>