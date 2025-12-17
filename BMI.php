<?php
// BMI.php

// ป้องกันการเปิดตรง
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: HomeBMI.php");
  exit;
}

// ===== Function คำนวณ BMI =====
function calcBMI($w, $h){
  $h = $h / 100;
  return $w / ($h * $h);
}

function ageDetail($birth){
  $bd = new DateTime($birth);
  $now = new DateTime();
  $diff = $bd->diff($now);
  return [$diff->y, $diff->m, $diff->d];
}

function bmiResult($bmi){
  if ($bmi < 18.5) return ["ผอม", "ควรเพิ่มน้ำหนัก รับประทานอาหารให้เพียงพอ"];
  if ($bmi < 23) return ["ปกติ", "สุขภาพดี ควรรักษาระดับนี้ไว้"];
  if ($bmi < 25) return ["ท้วม", "ควรควบคุมอาหารและออกกำลังกาย"];
  if ($bmi < 30) return ["อ้วนระดับ 1", "ควรลดน้ำหนักอย่างจริงจัง"];
  return ["อ้วนระดับ 2", "ควรปรึกษาแพทย์หรือผู้เชี่ยวชาญ"];
}

// รับค่า
$fullname = $_POST['fullname'];
$birthdate = $_POST['birthdate'];
$weight = $_POST['weight'];
$height = $_POST['height'];

$bmi = calcBMI($weight, $height);
[$year,$month,$day] = ageDetail($birthdate);
[$status,$advice] = bmiResult($bmi);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>BMI Result</title>
<style>
body{
  margin:0;
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:#05070C;
  color:#EAF7FF;
  font-family:Tahoma;
}
.card{
  width:900px;
  background:#0B1220;
  border-radius:18px;
  padding:24px;
  box-shadow:0 0 30px rgba(0,245,255,.2);
}
h2{margin-top:0;}
.grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:20px;
}
.box{
  border:1px solid rgba(0,245,255,.25);
  border-radius:14px;
  padding:16px;
}
.row{
  margin-bottom:10px;
}
.bmi{
  font-size:52px;
  color:#00F5FF;
  font-weight:bold;
}
.tag{
  display:inline-block;
  padding:6px 12px;
  border-radius:12px;
  border:1px solid #B400FF;
  margin-bottom:10px;
}
a{
  display:inline-block;
  margin-top:14px;
  padding:10px 18px;
  border-radius:12px;
  text-decoration:none;
  color:white;
  border:1px solid #00F5FF;
}
</style>
</head>

<body>
<div class="card">
  <h2>ผลการประเมิน BMI</h2>

  <div class="grid">
    <div class="box">
      <div class="row"><b>ชื่อ-สกุล:</b> <?= $fullname ?></div>
      <div class="row"><b>อายุ:</b> <?= $year ?> ปี <?= $month ?> เดือน <?= $day ?> วัน</div>
      <div class="row"><b>น้ำหนัก:</b> <?= $weight ?> kg</div>
      <div class="row"><b>ส่วนสูง:</b> <?= $height ?> cm</div>
      <a href="HomeBMI.php">← ย้อนกลับ</a>
    </div>

    <div class="box">
      <div class="bmi"><?= number_format($bmi,2) ?></div>
      <div class="tag"><?= $status ?></div>
      <p><?= $advice ?></p>
    </div>
  </div>
</div>
</body>
</html>
