<?php
$adm = !empty($admission['HospitalAdmission']) ? $admission['HospitalAdmission'] : array();
$dc  = !empty($discharge['HospitalDischarge']) ? $discharge['HospitalDischarge'] : array();
$pat = !empty($patient['Patient']) ? $patient['Patient'] : array();

// លេខប័ណ្ណ
$slipNo = !empty($dc['discharge_slip_no']) ? $dc['discharge_slip_no'] : (!empty($adm['slip_no']) ? $adm['slip_no'] : '---');

// ព័ត៌មានអ្នកជំងឺ (Patient Info - Fallback ទៅរកតារាង Patients ជាចម្បង)
$patientName = !empty($pat['name']) ? $pat['name'] : (!empty($adm['patient_name']) ? $adm['patient_name'] : '---');

$sexVal = !empty($pat['sex']) ? $pat['sex'] : (!empty($adm['sex']) ? $adm['sex'] : '');
$sex = '---';
if (!empty($sexVal)) {
    $sex = (strtoupper($sexVal) == 'M' || strtoupper($sexVal) == 'MALE') ? 'ប្រុស' : 'ស្រី';
}

$age = !empty($pat['age']) ? $pat['age'] : (!empty($adm['age']) ? $adm['age'] : '---');
$nationality = !empty($pat['nationality_name']) ? $pat['nationality_name'] : (!empty($adm['nationality']) ? $adm['nationality'] : 'ខ្មែរ');
$fatherName = !empty($pat['father_name']) ? $pat['father_name'] : (!empty($adm['father_name']) ? $adm['father_name'] : '---');
$motherName = !empty($pat['mother_name']) ? $pat['mother_name'] : (!empty($adm['mother_name']) ? $adm['mother_name'] : '---');
$telephone = !empty($pat['telephone']) ? $pat['telephone'] : (!empty($adm['telephone']) ? $adm['telephone'] : (!empty($adm['phone_number']) ? $adm['phone_number'] : '---'));
$occupation = !empty($pat['occupation']) ? $pat['occupation'] : (!empty($adm['occupation']) ? $adm['occupation'] : '---');

// អាសយដ្ឋាន (Address)
$address = !empty($pat['address']) ? $pat['address'] : (!empty($dc['address']) && $dc['address'] !== '---' ? $dc['address'] : (!empty($adm['address']) ? $adm['address'] : ''));
if (empty($address) || $address === '---') {
    $addrParts = array_filter(array(
        !empty($pat['village']) ? 'ភូមិ ' . $pat['village'] : (!empty($adm['village']) ? 'ភូមិ ' . $adm['village'] : ''),
        !empty($pat['commune']) ? 'ឃុំ/សង្កាត់ ' . $pat['commune'] : (!empty($adm['commune']) ? 'ឃុំ/សង្កាត់ ' . $adm['commune'] : ''),
        !empty($pat['district']) ? 'ស្រុក/ខណ្ឌ ' . $pat['district'] : (!empty($adm['district']) ? 'ស្រុក/ខណ្ឌ ' . $adm['district'] : ''),
        !empty($pat['province']) ? 'ខេត្ត/ក្រុង ' . $pat['province'] : (!empty($adm['province']) ? 'ខេត្ត/ក្រុង ' . $adm['province'] : '')
    ));
    $address = !empty($addrParts) ? implode(', ', $addrParts) : '---';
}

// ព័ត៌មានសម្រាក និងចេញពីពេទ្យ (Discharge Summary)
$dept = !empty($adm['referring_department']) ? $adm['referring_department'] : (!empty($adm['department']) ? $adm['department'] : '---');
$room = !empty($adm['assigned_ward']) ? $adm['assigned_ward'] : (!empty($adm['room_name']) ? $adm['room_name'] : '---');
$admDateTime = !empty($adm['admission_datetime']) && $adm['admission_datetime'] != '0000-00-00 00:00:00' ? date("d/m/Y H:i", strtotime($adm['admission_datetime'])) : '---';

$dischargeDateRaw = !empty($dc['discharge_date']) ? $dc['discharge_date'] : (!empty($adm['discharge_date']) ? $adm['discharge_date'] : '');
$disDate = (!empty($dischargeDateRaw) && $dischargeDateRaw != '0000-00-00 00:00:00') ? date("d/m/Y", strtotime($dischargeDateRaw)) : date("d/m/Y");

// 👉 ផ្គូផ្គងឈ្មោះគ្រូពេទ្យតាម attending_doctor_name ក្នុង Table hospital_discharges
$doctor = !empty($dc['attending_doctor_name']) && $dc['attending_doctor_name'] !== '---'
    ? $dc['attending_doctor_name']
    : (!empty($dc['discharge_doctor_name']) && $dc['discharge_doctor_name'] !== '---'
        ? $dc['discharge_doctor_name']
        : (!empty($adm['admission_doctor_name']) ? $adm['admission_doctor_name'] : '---'));

$disCondition = !empty($dc['discharge_condition']) ? $dc['discharge_condition'] : (!empty($adm['discharge_condition']) ? $adm['discharge_condition'] : 'បានធូរស្រាល');
$disDiagnosis = !empty($dc['discharge_diagnosis']) ? $dc['discharge_diagnosis'] : (!empty($adm['discharge_diagnosis']) ? $adm['discharge_diagnosis'] : (!empty($adm['admission_diagnosis']) ? $adm['admission_diagnosis'] : '---'));

// 👉 ផ្គូផ្គងការណែនាំតាម discharge_advice ក្នុង Table hospital_discharges
$doctorAdvice = !empty($dc['discharge_advice'])
    ? $dc['discharge_advice']
    : (!empty($dc['discharge_note'])
        ? $dc['discharge_note']
        : (!empty($adm['discharge_note']) ? $adm['discharge_note'] : ''));
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>ប័ណ្ណចេញពីពេទ្យ - <?php echo h($slipNo); ?></title>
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
            font-size: 16px;
            text-align: center;
            margin-bottom: 5px;
        }
        .sub-title {
            text-align: center;
            font-size: 14px;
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
            padding: 7px 10px;
            vertical-align: middle;
        }
        .border-box {
            border: 1px solid #333;
        }
        .border-box td {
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
    <div class="no-print" style="text-align: right; margin-bottom: 20px;">
        <button type="button" onclick="window.print();" style="padding: 7px 16px; font-weight: bold; background: #27ae60; color: #fff; border: 1px solid #219653; border-radius: 3px; cursor: pointer;">
            🖨️ បោះពុម្ពប័ណ្ណចេញ (Print Discharge Slip)
        </button>
        <button type="button" onclick="window.close();" style="padding: 7px 16px; background: #eee; border: 1px solid #ccc; border-radius: 3px; cursor: pointer; margin-left: 5px;">
            បិទ
        </button>
    </div>

    <!-- Header Section -->
    <table style="width: 100%; margin-bottom: 15px;">
        <tr>
            <td style="width: 20%; text-align: center; vertical-align: top;">
                <img src="<?php echo $this->webroot; ?>img/logo.png" style="max-width: 90px; height: auto;" onerror="this.style.display='none'" />
            </td>
            <td style="width: 60%; text-align: center;">
                <div class="header-title">ព្រះរាជាណាចក្រកម្ពុជា</div>
                <div style="font-family: 'Khmer OS Muol Light', serif; font-size: 12px; margin-bottom: 10px;">ជាតិ សាសនា ព្រះមហាក្សត្រ</div>
                <div class="header-title" style="color: #27ae60;">ប័ណ្ណអនុញ្ញាតឱ្យចេញពីពេទ្យ</div>
                <div class="sub-title">PATIENT DISCHARGE SLIP</div>
            </td>
            <td style="width: 20%; vertical-align: top; text-align: right; font-size: 12px;">
                <div>លេខប័ណ្ណ: <strong><?php echo h($slipNo); ?></strong></div>
                <div>កាលបរិច្ឆេទចេញ: <?php echo h($disDate); ?></div>
            </td>
        </tr>
    </table>

    <!-- 1. Patient Details -->
    <div style="font-weight: bold; margin-bottom: 6px; font-family: 'Khmer OS Muol Light', serif;">
        I. ព័ត៌មានអ្នកជំងឺ (PATIENT INFORMATION)
    </div>
    <table class="print-table border-box">
        <tr>
            <td style="width: 18%; background: #f5f5f5;" class="text-bold">ឈ្មោះអ្នកជំងឺ :</td>
            <td style="width: 32%;" class="text-bold"><?php echo h($patientName); ?></td>
            <td style="width: 18%; background: #f5f5f5;" class="text-bold">ភេទ / អាយុ :</td>
            <td style="width: 32%;"><?php echo h($sex); ?> / <?php echo h($age); ?> ឆ្នាំ</td>
        </tr>
        <tr>
            <td style="background: #f5f5f5;" class="text-bold">សញ្ជាតិ :</td>
            <td><?php echo h($nationality); ?></td>
            <td style="background: #f5f5f5;" class="text-bold">មុខរបរ :</td>
            <td><?php echo h($occupation); ?></td>
        </tr>
        <tr>
            <td style="background: #f5f5f5;" class="text-bold">ឪពុកឈ្មោះ :</td>
            <td><?php echo h($fatherName); ?></td>
            <td style="background: #f5f5f5;" class="text-bold">ម្តាយឈ្មោះ :</td>
            <td><?php echo h($motherName); ?></td>
        </tr>
        <tr>
            <td style="background: #f5f5f5;" class="text-bold">លេខទូរស័ព្ទ :</td>
            <td><?php echo h($telephone); ?></td>
            <td style="background: #f5f5f5;" class="text-bold">អាសយដ្ឋាន :</td>
            <td><?php echo h($address); ?></td>
        </tr>
    </table>

    <!-- 2. Discharge Clinical Summary -->
    <div style="font-weight: bold; margin-top: 15px; margin-bottom: 6px; font-family: 'Khmer OS Muol Light', serif;">
        II. ព័ត៌មានពេលចេញពីពេទ្យ (DISCHARGE SUMMARY)
    </div>
    <table class="print-table border-box">
        <tr>
            <td style="width: 18%; background: #f5f5f5;" class="text-bold">កាលបរិច្ឆេទចូលសម្រាក :</td>
            <td style="width: 32%;"><?php echo h($admDateTime); ?></td>
            <td style="width: 18%; background: #f5f5f5;" class="text-bold">កាលបរិច្ឆេទចេញពីពេទ្យ :</td>
            <td style="width: 32%;" class="text-bold"><?php echo h($disDate); ?></td>
        </tr>
        <tr>
            <td style="background: #f5f5f5;" class="text-bold">ផ្នែក / ដេប៉ាតឺម៉ង់ :</td>
            <td><?php echo h($dept); ?></td>
            <td style="background: #f5f5f5;" class="text-bold">បន្ទប់ / គ្រែ :</td>
            <td><?php echo h($room); ?></td>
        </tr>
        <tr>
            <td style="background: #f5f5f5;" class="text-bold">ស្ថានភាពសុខភាពពេលចេញ :</td>
            <td class="text-bold" style="color: #27ae60;"><?php echo h($disCondition); ?></td>
            <td style="background: #f5f5f5;" class="text-bold">គ្រូពេទ្យព្យាបាល :</td>
            <td class="text-bold"><?php echo h($doctor); ?></td>
        </tr>
        <tr>
            <td style="background: #f5f5f5; vertical-align: top;" class="text-bold">រោគវិនិច្ឆ័យពេលចេញ :</td>
            <td colspan="3" style="min-height: 45px; line-height: 1.6;">
                <?php echo nl2br(h($disDiagnosis)); ?>
            </td>
        </tr>
        <?php if (!empty($doctorAdvice) && trim($doctorAdvice) !== '' && $doctorAdvice !== '---'): ?>
        <tr>
            <td style="background: #f5f5f5; vertical-align: top;" class="text-bold">ការណែនាំបន្ថែម :</td>
            <td colspan="3" style="line-height: 1.6;">
                <?php echo nl2br(h($doctorAdvice)); ?>
            </td>
        </tr>
        <?php endif; ?>
    </table>

    <!-- Signatures -->
    <table style="width: 100%; margin-top: 40px; text-align: center;">
        <tr>
            <td style="width: 33%;">
                <strong>អ្នកជំងឺ ឬ សាច់ញាតិ</strong><br />
                <span style="font-size: 11px;">(Patient / Relative)</span>
                <br /><br /><br /><br />
                ..........................................
            </td>
            <td style="width: 33%;">
                <strong>ប្រធានផ្នែក ឬ គិលានុបដ្ឋាក</strong><br />
                <span style="font-size: 11px;">(Head Nurse / In-Charge)</span>
                <br /><br /><br /><br />
                ..........................................
            </td>
            <td style="width: 33%;">
                <strong>គ្រូពេទ្យព្យាបាល</strong><br />
                <span style="font-size: 11px;">(Attending Doctor)</span>
                <br /><br /><br /><br />
                <strong><?php echo h($doctor); ?></strong>
            </td>
        </tr>
    </table>

</body>
</html>