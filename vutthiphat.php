<!DOCTYPE html>
<html>
<body>

<?php
echo 'vutthiphat nitipakorn s19 6830202418<br>';

$age = (4 * 5) - 1;
$color = 'red';
echo 'อายุ: ' . $age . ' ปี&nbsp;';

if ($age >= 18) {
    echo 'คุณเป็นผู้ใหญ่<br>';
}   elseif ($age < 18) {
    echo 'คุณยังไม่เป็นผู้ใหญ่<br>';
}
     elseif ($age == 20) {
    echo 'คุณบรรลุนิติภาวะแล้ว<br>';
}
    elseif ($age != 1) {
    echo 'คุณยังไม่ออกจากท้องเเม่<br>';
    }
    else{
    echo 'กรุณาใส่อายุที่ถูกต้อง<br>';
 }
switch($color){
    case 'red':
        echo 'ชอบสีเเดง<br>';
        break;
    case 'blue':
        echo 'ชอบสีน้ำเงิน<br>';
        break;
}

?> 

</body>
</html>
