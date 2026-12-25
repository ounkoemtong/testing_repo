<?php
$adm = !empty($admission['HospitalAdmission']) ? $admission['HospitalAdmission'] : array();
$p   = !empty($patient['Patient']) ? $patient['Patient'] : array();

$slipNo       = !empty($adm['slip_no']) ? $adm['slip_no'] : '---';
$patientName  = !empty($adm['patient_name']) ? $adm['patient_name'] : (!empty($p['name']) ? $p['name'] : (!empty($p['patient_name']) ? $p['patient_name'] : '---'));

// ភេទ (Sex)
$rawSex = !empty($adm['sex']) ? $adm['sex'] : (!empty($adm['gender']) ? $adm['gender'] : (!empty($p['sex']) ? $p['sex'] : ''));
if (strtoupper($rawSex) == 'M' || strtoupper($rawSex) == 'MALE') {
    $sex = 'ប្រុស';
} elseif (strtoupper($rawSex) == 'F' || strtoupper($rawSex) == 'FEMALE') {
    $sex = 'ស្រី';
} else {
    $sex = !empty($rawSex) ? $rawSex : '---';
}

$age          = !empty($adm['age']) ? $adm['age'] : (!empty($p['age']) ? $p['age'] : '---');
$nationality  = !empty($adm['nationality']) ? $adm['nationality'] : (!empty($p['nationality']) ? $p['nationality'] : 'ខ្មែរ');
$fatherName   = !empty($adm['father_name']) ? $adm['father_name'] : (!empty($p['father_name']) ? $p['father_name'] : (!empty($p['father']) ? $p['father'] : '---'));
$motherName   = !empty($adm['mother_name']) ? $adm['mother_name'] : (!empty($p['mother_name']) ? $p['mother_name'] : (!empty($p['mother']) ? $p['mother'] : '---'));

// ទូរស័ព្ទ
$telephone = '---';
if (!empty($adm['telephone'])) {
    $telephone = $adm['telephone'];
} elseif (!empty($adm['phone_number'])) {
    $telephone = $adm['phone_number'];
} elseif (!empty($p['telephone'])) {
    $telephone = $p['telephone'];
} elseif (!empty($p['phone'])) {
    $telephone = $p['phone'];
}

$occupation   = !empty($adm['occupation']) ? $adm['occupation'] : (!empty($p['occupation']) ? $p['occupation'] : '---');

// អាសយដ្ឋាន
$address = '---';
if (!empty($adm['address'])) {
    $address = $adm['address'];
} elseif (!empty($p['address'])) {
    $address = $p['address'];
} else {
    $addrParts = array_filter(array(
        !empty($adm['village']) ? 'ភូមិ ' . $adm['village'] : '',
        !empty($adm['commune']) ? 'ឃុំ/សង្កាត់ ' . $adm['commune'] : '',
        !empty($adm['district']) ? 'ស្រុក/ខណ្ឌ ' . $adm['district'] : '',
        !empty($adm['province']) ? 'ខេត្ត/ក្រុង ' . $adm['province'] : ''
    ));
    if (!empty($addrParts)) {
        $address = implode(', ', $addrParts);
    }
}

$dept         = !empty($adm['referring_department']) ? $adm['referring_department'] : (!empty($adm['department']) ? $adm['department'] : '---');
$room         = !empty($adm['assigned_ward']) ? $adm['assigned_ward'] : (!empty($adm['room_name']) ? $adm['room_name'] : '---');
$doctor       = !empty($adm['admission_doctor_name']) ? $adm['admission_doctor_name'] : (!empty($adm['doctor_name']) ? $adm['doctor_name'] : '---');
$admDateTime  = !empty($adm['admission_datetime']) && $adm['admission_datetime'] != '0000-00-00 00:00:00' ? date("d/m/Y H:i", strtotime($adm['admission_datetime'])) : '---';
$admDiagnosis = !empty($adm['admission_diagnosis']) ? $adm['admission_diagnosis'] : (!empty($adm['diagnosis']) ? $adm['diagnosis'] : '---');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>ប័ណ្ណសម្រាកព្យាបាល - <?php echo h($slipNo); ?></title>
    <style type="text/css">
        body {
            font-family: 'Khmer OS Battambang', 'Segoe UI', Arial, sans-serif;
            font-size: 13px;
            color: #000;
            margin: 0;
            padding: 20px;
        }
        .header-title {
            font-family: 'Khmer OS Muol Light', serif;
            font-size: 15px;
            text-align: center;
            margin-bottom: 4px;
        }
        .sub-title {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 20px;
            text-transform: uppercase;
        }
        table.print-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table.print-table td {
            padding: 8px 10px;
            vertical-align: middle;
            border: 1px solid #333;
        }
        .text-bold {
            font-weight: bold;
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <!-- Controls -->
    <div class="no-print" style="text-align: right; margin-bottom: 15px;">
        <button type="button" onclick="window.print();" style="padding: 7px 16px; font-weight: bold; background: #3C69AD; color: #fff; border: 1px solid #2f548a; border-radius: 3px; cursor: pointer;">
            🖨️ បោះពុម្ព (Print)
        </button>
        <button type="button" onclick="window.close();" style="padding: 7px 16px; background: #eee; border: 1px solid #ccc; border-radius: 3px; cursor: pointer; margin-left: 5px;">
            បិទ (Close)
        </button>
    </div>

    <!-- Header Section -->
    <div style="text-align: center; margin-bottom: 20px;">
        <div class="header-title">ព្រះរាជាណាចក្រកម្ពុជា</div>
        <div style="font-family: 'Khmer OS Muol Light', serif; font-size: 12px; margin-bottom: 15px;">ជាតិ សាសនា ព្រះមហាក្សត្រ</div>
        <div class="header-title" style="color: #1a4a84;">ប័ណ្ណអនុញ្ញាតឱ្យចូលសម្រាកព្យាបាល</div>
        <div class="sub-title">(HOSPITAL ADMISSION SLIP)</div>
    </div>

    <!-- Table Details -->
    <table class="print-table">
        <tr>
            <td style="width: 20%;" class="text-bold">លេខប័ណ្ណ / Slip No:</td>
            <td style="width: 30%;" class="text-bold"><?php echo h($slipNo); ?></td>
            <td style="width: 22%;" class="text-bold">កាលបរិច្ឆេទ & ម៉ោងចូល:</td>
            <td style="width: 28%;"><?php echo h($admDateTime); ?></td>
        </tr>
        <tr>
            <td class="text-bold">ឈ្មោះអ្នកជំងឺ:</td>
            <td class="text-bold"><?php echo h($patientName); ?></td>
            <td class="text-bold">ភេទ / អាយុ / សញ្ជាតិ:</td>
            <td><?php echo h($sex); ?> / <?php echo h($age); ?> ឆ្នាំ / <?php echo h($nationality); ?></td>
        </tr>
        <tr>
            <td class="text-bold">ឪពុកឈ្មោះ:</td>
            <td><?php echo h($fatherName); ?></td>
            <td class="text-bold">ម្តាយឈ្មោះ:</td>
            <td><?php echo h($motherName); ?></td>
        </tr>
        <tr>
            <td class="text-bold">ទូរស័ព្ទទំនាក់ទំនង:</td>
            <td><?php echo h($telephone); ?></td>
            <td class="text-bold">មុខរបរ:</td>
            <td><?php echo h($occupation); ?></td>
        </tr>
        <tr>
            <td class="text-bold">អាសយដ្ឋានបច្ចុប្បន្ន:</td>
            <td colspan="3"><?php echo h($address); ?></td>
        </tr>
        <tr>
            <td class="text-bold">ផ្នែកបញ្ជូន:</td>
            <td class="text-bold"><?php echo h($dept); ?></td>
            <td class="text-bold">បន្ទប់ / គ្រែសម្រាក:</td>
            <td class="text-bold" style="color: #c0392b;"><?php echo h($room); ?></td>
        </tr>
        <tr>
            <td class="text-bold">គ្រូពេទ្យទទួលព្យាបាល:</td>
            <td colspan="3" class="text-bold"><?php echo h($doctor); ?></td>
        </tr>
        <tr>
            <td class="text-bold" style="vertical-align: top;">រោគវិនិច្ឆ័យពេលចូល:</td>
            <td colspan="3" style="min-height: 50px; line-height: 1.6; color: #c0392b;">
                <?php echo nl2br(h($admDiagnosis)); ?>
            </td>
        </tr>
    </table>

    <!-- Signature Section -->
    <table style="width: 100%; margin-top: 40px; text-align: center; border: none;">
        <tr>
            <td style="width: 50%; border: none;">
                <strong>ប្រធានមន្ទីរពេទ្យ / ផ្នែក</strong><br /><br /><br /><br /><br />
                (.......................................................)
            </td>
            <td style="width: 50%; border: none;">
                ថ្ងៃទី.......ខែ.......ឆ្នាំ ២០...<br />
                <strong>គ្រូពេទ្យពិនិត្យអនុញ្ញាត</strong><br /><br /><br /><br />
                <strong><?php echo h($doctor); ?></strong>
            </td>
        </tr>
    </table>

</body>
</html>