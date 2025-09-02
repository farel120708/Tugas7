<table border='1'>
    <th>No</th>
    <th>Nama</th>
    
<?php
$i = 1;

do {
  echo "
    <tr>
        <th>".$i."</th>
        <th>Farel".$i."</th>
    </tr>
"; 
 $i++;
} while ($i<=10);
?>
</table>