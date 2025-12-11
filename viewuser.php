<?php

include("connection.php")?>


<!doctype html>
<html lang="en">
  <head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>
      
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <table class="table">
        <thead>
            <tr>
                <th>id</th>
                <th>email</th>
                <th>name</th>
                <th>password</th>
                <th>action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            
        $row=mysqli_query($con,"select * from emp");
       
       while($col= mysqli_fetch_array($row)){?>
       <tr>
                <td scope="row"><?php echo $col[0]?></td>
                <td><?php echo $col[2]?></td>
                <td><?php echo $col[1]?></td>
                <td><?php echo $col[3]?></td>
                <td><a href="?eid=<?php echo  $col[0] ?>" class="btn btn-danger">delete</a> <a href="update.php?uid=<?php echo $col[0]?>" class="btn btn-info">update</a></td>
            </tr>
     <?php
     
    }
            ?>
           <?php 
           if(isset($_GET['eid'])){
        $id=$_GET['eid'];
        $del=mysqli_query($con,"delete from emp where id =$id");
        if($del){
          echo "<script>alert('record deleted ')
        window.location.href='viewuser.php'</script>" ;
        }

           }
           
           
           ?>

        
            
          
        </tbody>
    </table>
  </body>
</html>