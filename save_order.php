<?php
// اسم الملف CSV
$csvFile = 'orders.csv';

// الحصول على البيانات المرسلة بصيغة JSON
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// التحقق من وجود البيانات
if(!$data){
    echo json_encode(['status'=>'error', 'message'=>'No data received']);
    exit;
}

// إذا الملف غير موجود، أضف عنوان الأعمدة
if(!file_exists($csvFile)){
    $header = ['Nom complet','Téléphone','Wilaya','Commune','Adresse','Offre','Livraison','Prix total'];
    $f = fopen($csvFile, 'w');
    fputcsv($f, $header);
    fclose($f);
}

// إضافة البيانات الجديدة
$f = fopen($csvFile, 'a');
$row = [
    $data['fullName'] ?? '',
    $data['phone'] ?? '',
    $data['wilaya'] ?? '',
    $data['commune'] ?? '',
    $data['address'] ?? '',
    $data['offer'] ?? '',
    $data['shipping'] ?? '',
    $data['totalPrice'] ?? ''
];
fputcsv($f, $row);
fclose($f);

// رد JSON لتأكيد الحفظ
echo json_encode(['status'=>'success', 'message'=>'Order saved successfully']);
?>
