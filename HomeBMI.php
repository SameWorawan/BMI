<?php
// HomeBMI.php
$today = date('Y-m-d'); // จำกัดไม่ให้เลือกวันอนาคต
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home BMI</title>

<style>
:root{
  --bg:#070A0F;
  --card:#0B1220;
  --neon:#00F5FF;
  --neon2:#B400FF;
  --text:#EAF7FF;
  --muted:#A9C2D1;
}
*{box-sizing:border-box;font-family:Tahoma,Segoe UI,sans-serif;}
body{
  margin:0;
  min-height:100vh;
  display:flex;
  justify-content:center;
  align-items:center;
  background:
    radial-gradient(900px 520px at 20% 10%, rgba(180,0,255,.22), transparent 60%),
    radial-gradient(900px 520px at 80% 30%, rgba(0,245,255,.18), transparent 55%),
    linear-gradient(180deg, #05070C, var(--bg));
  color:var(--text);
}
.card{
  width:820px;
  background:linear-gradient(180deg, rgba(11,18,32,.96), rgba(8,12,22,.96));
  border:1px solid rgba(0,245,255,.2);
  border-radius:18px;
  padding:22px;
  box-shadow:0 0 40px rgba(0,245,255,.15);
}
h2{
  margin-top:0;
  display:flex;
  gap:12px;
  align-items:center;
}
.badge{
  font-size:12px;
  padding:4px 10px;
  border-radius:999px;
  border:1px solid var(--neon);
  color:var(--neon);
}
.grid{
  display:grid;
  grid-template-columns:160px 1fr;
  gap:12px;
  margin-top:16px;
}
label{
  font-weight:bold;
  color:var(--muted);
}
input{
  padding:12px;
  border-radius:12px;
  border:1px solid rgba(0,245,255,.35);
  background:#03060c;
  color:var(--text);
}
input:focus{
  outline:none;
  box-shadow:0 0 8px var(--neon);
}
.actions{
  margin-top:18px;
  display:flex;
  gap:12px;
}
button{
  padding:12px 20px;
  border-radius:14px;
  border:1px solid var(--neon);
  background:rgba(0,245,255,.15);
  color:white;
  font-weight:bold;
  cursor:pointer;
}
button:hover{filter:brightness(1.1);}
.reset{
  border-color:var(--neon2);
  background:rgba(180,0,255,.18);
}
.hint{
  font-size:13px;
  margin-top:12px;
  color:var(--muted);
}
</style>
</head>

<body>
<div class="card">
  <h2>ประเมินผลดัชนีมวลกาย <span class="badge">BMI</span></h2>

  <form method="post" action="BMI.php">
    <div class="grid">
      <label>ชื่อ-สกุล</label>
      <input type="text" name="fullname" required>

      <label>วันเกิด</label>
      <input type="date" name="birthdate" max="<?= $today ?>" required>

      <label>น้ำหนัก (kg)</label>
      <input type="number" name="weight" step="0.1" min="1" required>

      <label>ส่วนสูง (cm)</label>
      <input type="number" name="height" step="0.1" min="1" required>
    </div>

    <p class="hint">
      *กด “ตกลง” เพื่อคำนวณ BMI (ใช้ POST) และสามารถย้อนกลับมาแก้ไขข้อมูลได้
    </p>

    <div class="actions">
      <button type="submit">ตกลง</button>
      <button type="reset" class="reset">ล้างข้อมูล</button>
    </div>
  </form>
</div>
</body>
</html>
