<?php

$students = [
    [
        'stdNo'    => '20003',
        'stdName'  => 'Ahmed Ali',
        'stdEmail' => 'ahmed@gmail.com',
        'stdGAP'   => 88.7
    ],
    [
        'stdNo'    => '30304',
        'stdName'  => 'Mona Khalid',
        'stdEmail' => 'mona@gmail.com',
        'stdGAP'   => 78.5
    ],
    [
        'stdNo'    => '10002',
        'stdName'  => 'Bilal Hmaza',
        'stdEmail' => 'bilal@gmail.com',
        'stdGAP'   => 98.7
    ],
    [
        'stdNo'    => '10005',
        'stdName'  => 'Said Ali',
        'stdEmail' => 'said@gmail.com',
        'stdGAP'   => 98.7
    ],
    [
        'stdNo'    => '10007',
        'stdName'  => 'Mohammed ahmed',
        'stdEmail' => 'mohamed@gmail.com',
        'stdGAP'   => 98.7
    ]
];

?>
<!DOCTYPE html>
<html lang="ar" >
<head>
  <meta charset="UTF-8">
  <title>students informatoin </title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <h2 class="text-center text-primary mb-4"> students information</h2>

    <table class="table table-bordered table-striped table-hover text-center">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Student No</th>
          <th>Name</th>
          <th>Email</th>
          <th>GPA</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 1;
        foreach ($students as $s) {
            echo "<tr>";
            echo "<td>" . $i . "</td>";
            echo "<td>" . $s['stdNo'] . "</td>";
            echo "<td>" . $s['stdName'] . "</td>";
            echo "<td>" . $s['stdEmail'] . "</td>";
            echo "<td>" . $s['stdGAP'] . "</td>";
            echo "</tr>";
            $i++;
        }
        ?>
        <tr class="table-success fw-bold">
        <td colspan="2">Total Students</td>
        <td><?php echo count($students); ?></td>
        <td></td>
        <td></td>
    
        </tr>
      </tbody>
    </table>
    </div>

</body>
</html>
