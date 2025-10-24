<?php
include '../config.php';
$data = $conn->query("SELECT DATE(date_enrolled) as d, COUNT(*) as c FROM enrollments GROUP BY DATE(date_enrolled)");
$labels=[]; $values=[];
while($r=$data->fetch_assoc()){ $labels[]=$r['d']; $values[]=$r['c']; }
?>
<canvas id="chart"></canvas>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chart'),{
 type:'bar',
 data:{labels:<?=json_encode($labels)?>,datasets:[{label:'Enrollments',data:<?=json_encode($values)?>}]}
});
</script>
