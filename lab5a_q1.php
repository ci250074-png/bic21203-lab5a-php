<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q1</title>
</head>
<body>
    <?php 
        $name = "ANIS NAJEHA BINTI SHAMSUDDIN";
        $matric = "CI250074";
        $course = "Bachelor of Computer Science (Web Technology)";
        $year = "Year 2";
        $address = "Parit Raja, Batu Pahat, Johor";
    ?>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <td><strong>Name</strong></td>
            <td><?php echo $name; ?></td> 
        </tr>
        <tr>
            <td><strong>Matric Number</strong></td>
            <td><?php echo $matric; ?></td> 
        </tr>
        <tr>
            <td><strong>Course</strong></td>
            <td><?php echo $course; ?></td> 
        </tr>
        <tr>
            <td><strong>Year of Study</strong></td>
            <td><?php echo $year; ?></td> 
        </tr>
        <tr>
            <td><strong>Address</strong></td>
            <td><?php echo $address; ?></td> 
        </tr>
    </table>
</body>
</html>