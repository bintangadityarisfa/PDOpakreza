<?php
include 'config.php';






?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   

    <table border="1">
<tr>
    <th>Id</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Telp</th>
    <th>Aksi</th>
    
    </tr>
     <?php
    $stmt= $pdo->prepare("SELECT * FROM students");
    $stmt->execute();

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach($data as $data){


        echo"<tr>
        
        <td>{$data['id']}</td>";
        echo"<td>{$data['name']}</td>";
        echo"<td>{$data['email']}</td>";
        echo"<td>{$data['telp']}</td>";
        echo"<td><a href='student.php?id={$data['id']}'>Lihat anak ini</a></td>
       
        
        </tr>";
        

        
        
    }
        ?>
    </table>
</body>
</html>