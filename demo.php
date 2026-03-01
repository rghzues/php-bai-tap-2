<?php
    
    for($i = 1; $i <= 5; $i++){
?>
        <img src="images/<?php echo $i; ?>.jpg" width="150" alt="">
<?php
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách hình ảnh</title>
    <style>
        table{
            border-collapse: collapse;
            margin: 20px auto;
        }
        table, th, td{
            border: 1px solid black;
        }
        th, td{
            padding: 10px;
            text-align: center;
        }
        img{
            width: 80px;
        }
    </style>
</head>
<body>

<table>
    <tr>
        <th>STT</th>
        <th>Ảnh</th>
        <th>Name</th>
    </tr>

    <?php
        
        for($i = 1; $i <= 6; $i++){
    ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td>
                <img src="images/<?php echo $i; ?>.jpg" alt="">
            </td>
            <td>Hình ảnh <?php echo $i; ?></td>
        </tr>
    <?php
        }
    ?>

</table>

</body>
</html>