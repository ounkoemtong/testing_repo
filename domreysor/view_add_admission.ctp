<?php
// ១. ចាប់យក Model Patient និង PatientIpd
$p   = !empty($patient['Patient']) ? $patient['Patient'] : array();
$ipd = !empty($patientIpd['PatientIpd']) ? $patientIpd['PatientIpd'] : array();

// ២. ឈ្មោះអ្នកជំងឺ (Name)
$patientName = '';
if (!empty($p['name'])) {
    $patientName = $p['name'];
} elseif (!empty($p['patient_name'])) {
    $patientName = $p['patient_name'];
} elseif (!empty($p['first_name'])) {
    $patientName = trim($p['first_name'] . ' ' . (!empty($p['last_name']) ? $p['last_name'] : ''));
}

// ៣. អាយុ (Age) ឬ គណនាពី ថ្ងៃខែឆ្នាំកំណើត (DOB)
$age = '';
if (!empty($p['age'])) {
    $age = $p['age'];
} elseif (!empty($p['dob']) && $p['dob'] != '0000-00-00') {
    $birthDate = new DateTime($p['dob']);
    $today = new DateTime('today');
    $age = $birthDate->diff($today)->y;
}

// ៤. ឈ្មោះឪពុក (Father Name)
$fatherName = '';
if (!empty($p['father_name'])) {
    $fatherName = $p['father_name'];
} elseif (!empty($p['father'])) {
    $fatherName = $p['father'];
}

// ៥. ឈ្មោះម្តាយ (Mother Name)
$motherName = '';
if (!empty($p['mother_name'])) {
    $motherName = $p['mother_name'];
} elseif (!empty($p['mother'])) {
    $motherName = $p['mother'];
}

// ៦. មុខរបរ (Occupation)
$occupation = '';
if (!empty($p['occupation'])) {
    $occupation = $p['occupation'];
} elseif (!empty($p['job'])) {
    $occupation = $p['job'];
}

// ៧. ភេទ និង សញ្ជាតិ
$sex = !empty($p['sex']) ? strtoupper($p['sex']) : 'M';
$natName = !empty($nationalityName) ? $nationalityName : 'Cambodian';

// ៨. អាសយដ្ឋាន
$address = !empty($p['address']) ? $p['address'] : '';

// ៩. កាលបរិច្ឆេទចូលសម្រាក
$admissionDate = !empty($ipd['date_ipd']) ? $ipd['date_ipd'] : date('Y-m-d H:i:s');
$patientCode   = !empty($p['patient_code']) ? $p['patient_code'] : '';
?>

<div style="font-family: 'Khmer OS Battambang', 'Segoe UI', Tahoma, sans-serif; padding: 10px 15px;">
    <form id="formAddHospitalAdmission" method="post" action="<?php echo $this->webroot; ?>patient_ipds/saveAdmission" onsubmit="return false;">

        <!-- Hidden Keys -->
        <input type="hidden" name="data[HospitalAdmission][patient_ipd_id]" value="<?php echo h($patient_ipd_id); ?>" />
        <input type="hidden" name="data[HospitalAdmission][patient_id]" value="<?php echo !empty($p['id']) ? h($p['id']) : ''; ?>" />
        <input type="hidden" name="data[HospitalAdmission][patient_code]" value="<?php echo h($patientCode); ?>" />

        <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px; font-size: 13px;">

            <!-- ឈ្មោះអ្នកជំងឺ និង ភេទ -->
            <tr>
                <td style="width: 25%; font-weight: bold; color: #333;">
                    ឈ្មោះអ្នកជំងឺ (Name) <span style="color: red;">*</span>:
                </td>
                <td style="width: 75%;">
                    <input type="text" name="data[HospitalAdmission][patient_name]"
                        value="<?php echo h($patientName); ?>"
                        placeholder="ឈ្មោះអ្នកជំងឺ"
                        style="width: 60%; padding: 6px 10px; border: 1px solid #ccc; border-radius: 3px;" required />

                    <span style="font-weight: bold; margin-left: 15px; margin-right: 5px;">ភេទ <span style="color: red;">*</span>:</span>
                    <select name="data[HospitalAdmission][sex]" style="padding: 6px 10px; border: 1px solid #ccc; border-radius: 3px;" required>
                        <option value="M" <?php echo ($sex == 'M') ? 'selected="selected"' : ''; ?>>ប្រុស (M)</option>
                        <option value="F" <?php echo ($sex == 'F') ? 'selected="selected"' : ''; ?>>ស្រី (F)</option>
                    </select>
                </td>
            </tr>

            <!-- អាយុ និង សញ្ជាតិ -->
            <tr>
                <td style="font-weight: bold; color: #333;">
                    អាយុ / សញ្ជាតិ <span style="color: red;">*</span>:
                </td>
                <td>
                    <input type="number" name="data[HospitalAdmission][age]"
                        value="<?php echo h($age); ?>" placeholder="អាយុ"
                        style="width: 80px; padding: 6px 10px; border: 1px solid #ccc; border-radius: 3px;" required />
                    &nbsp;/&nbsp;
                    <input type="text" name="data[HospitalAdmission][nationality]"
                        value="<?php echo h($natName); ?>" placeholder="សញ្ជាតិ"
                        style="width: 200px; padding: 6px 10px; border: 1px solid #ccc; border-radius: 3px;" required />
                </td>
            </tr>

            <!-- ឈ្មោះឪពុក -->
            <tr>
                <td style="font-weight: bold; color: #333;">
                    ឪពុកឈ្មោះ (Father Name) <span style="color: red;">*</span>:
                </td>
                <td>
                    <input type="text" name="data[HospitalAdmission][father_name]"
                        value="<?php echo h($fatherName); ?>"
                        placeholder="ឈ្មោះឪពុក"
                        style="width: 95%; padding: 6px 10px; border: 1px solid #ccc; border-radius: 3px;" required />
                </td>
            </tr>

            <!-- ឈ្មោះម្តាយ -->
            <tr>
                <td style="font-weight: bold; color: #333;">
                    ម្តាយឈ្មោះ (Mother Name) <span style="color: red;">*</span>:
                </td>
                <td>
                    <input type="text" name="data[HospitalAdmission][mother_name]"
                        value="<?php echo h($motherName); ?>"
                        placeholder="ឈ្មោះម្តាយ"
                        style="width: 95%; padding: 6px 10px; border: 1px solid #ccc; border-radius: 3px;" required />
                </td>
            </tr>

            <!-- មុខរបរ -->
            <tr>
                <td style="font-weight: bold; color: #333;">
                    មុខរបរ (Occupation) <span style="color: red;">*</span>:
                </td>
                <td>
                    <input type="text" name="data[HospitalAdmission][occupation]"
                        value="<?php echo h($occupation); ?>"
                        placeholder="មុខរបរ / ស្ថាប័ន"
                        style="width: 95%; padding: 6px 10px; border: 1px solid #ccc; border-radius: 3px;" required />
                </td>
            </tr>

            <!-- អាសយដ្ឋាន -->
            <tr>
                <td style="font-weight: bold; color: #333;">
                    អាសយដ្ឋាន (Address) <span style="color: red;">*</span>:
                </td>
                <td>
                    <input type="text" name="data[HospitalAdmission][address]"
                        value="<?php echo h($address); ?>"
                        placeholder="អាសយដ្ឋានបច្ចុប្បន្ន"
                        style="width: 95%; padding: 6px 10px; border: 1px solid #ccc; border-radius: 3px;" required />
                </td>
            </tr>

            <!-- កាលបរិច្ឆេទចូលសម្រាក -->
            <tr>
                <td style="font-weight: bold; color: #333;">
                    ថ្ងៃចូលសម្រាក (Date/Time) <span style="color: red;">*</span>:
                </td>
                <td>
                    <input type="text" name="data[HospitalAdmission][admission_datetime]"
                        value="<?php echo h($admissionDate); ?>"
                        style="width: 95%; padding: 6px 10px; border: 1px solid #ccc; border-radius: 3px;" required />
                </td>
            </tr>

            <!-- ផ្នែក / ដេប៉ាតឺម៉ង់ -->
            <tr>
                <td style="font-weight: bold; color: #333;">
                    ផ្នែក (Department) <span style="color: red;">*</span>:
                </td>
                <td>
                    <select name="data[HospitalAdmission][department]" class="chzn-select" style="width: 96%;" required>
                        <option value="">-- ជ្រើសរើសផ្នែក --</option>
                        <?php if (!empty($departments)): ?>
                            <?php foreach ($departments as $deptName): ?>
                                <option value="<?php echo h($deptName); ?>"><?php echo h($deptName); ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </td>
            </tr>

            <!-- បន្ទប់ / គ្រែ (Ward / Room) -->
            <tr>
                <td style="font-weight: bold; color: #333;">
                    បន្ទប់ / គ្រែ (Ward / Room) <span style="color: red;">*</span>:
                </td>
                <td>
                    <select name="data[HospitalAdmission][room_id]" class="chzn-select" style="width: 96%;" required>
                        <option value="">-- វាយឈ្មោះបន្ទប់ដើម្បីស្វែងរក --</option>
                        <?php if (!empty($rooms)): ?>
                            <?php foreach ($rooms as $rId => $rName): ?>
                                <option value="<?php echo $rId; ?>" <?php echo (!empty($selectedRoomId) && $rId == $selectedRoomId) ? 'selected="selected"' : ''; ?>>
                                    <?php echo h($rName); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </td>
            </tr>

            <!-- គ្រូពេទ្យទទួលព្យាបាល -->
            <tr>
                <td style="font-weight: bold; color: #333;">
                    គ្រូពេទ្យព្យាបាល (Doctor) <span style="color: red;">*</span>:
                </td>
                <td>
                    <select name="data[HospitalAdmission][doctor_id]" class="chzn-select" style="width: 96%;" required>
                        <option value="">-- វាយឈ្មោះគ្រូពេទ្យដើម្បីស្វែងរក --</option>
                        <?php if (!empty($doctors)): ?>
                            <?php foreach ($doctors as $dId => $dName): ?>
                                <option value="<?php echo $dId; ?>" <?php echo (!empty($selectedDoctorId) && $dId == $selectedDoctorId) ? 'selected="selected"' : ''; ?>>
                                    <?php echo h($dName); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </td>
            </tr>

            <!-- រោគវិនិច្ឆ័យ -->
            <tr>
                <td style="font-weight: bold; color: #333; vertical-align: top;">
                    រោគវិនិច្ឆ័យ (Diagnosis) <span style="color: red;">*</span>:
                </td>
                <td>
                    <textarea name="data[HospitalAdmission][diagnosis]" rows="2"
                        placeholder="រោគវិនិច្ឆ័យដំបូង..."
                        style="width: 95%; padding: 6px 10px; border: 1px solid #ccc; border-radius: 3px;" required></textarea>
                </td>
            </tr>
        </table>

        <!-- Action Buttons -->
        <div style="text-align: right; border-top: 1px solid #e1e4e8; padding-top: 12px; margin-top: 15px;">
            <button type="button" class="btn btn-default" onclick="closeAdmissionForm();">
                <img src="<?php echo $this->webroot; ?>img/button/cross.png" style="vertical-align: middle;" /> Cancel
            </button>
            <!-- ប្រើ type="button" ជំនួស type="submit" ដើម្បីការពារទំព័រ reload ទៅ JSON -->
            <button type="button" id="btnSaveAdmission" onclick="submitAdmissionAjax();" class="btn" style="background: #3C69AD; color: #fff; font-weight: bold; padding: 6px 20px; border: 1px solid #2f548a; border-radius: 3px; cursor: pointer;">
                <img src="<?php echo $this->webroot; ?>img/button/save.png" style="vertical-align: middle; margin-right: 3px;" /> រក្សាទុក
            </button>
        </div>
    </form>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        if (typeof $.fn.chosen === "function") {
            $(".chzn-select").chosen({
                allow_single_deselect: true,
                search_contains: true,
                width: "95%"
            });
        }
    });

    function submitAdmissionAjax() {
        var $form = $('#formAddHospitalAdmission');
        var isValid = true;
        var missingField = '';

        // Validate required fields
        $form.find('[required]').each(function() {
            if ($.trim($(this).val()) === '') {
                isValid = false;
                missingField = $(this).closest('tr').find('td:first').text().replace('*', '').trim();
                $(this).focus();
                return false;
            }
        });

        if (!isValid) {
            alert('សូមបំពេញព័ត៌មានត្រង់ចំណុច៖ "' + missingField + '" ជាមុនសិន!');
            return false;
        }

        var $btn = $('#btnSaveAdmission');
        $btn.prop('disabled', true).text('កំពុងរក្សាទុក...');

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            success: function(response) {
                var res = (typeof response === "string") ? JSON.parse(response) : response;
                if (res.status === 'success' || res.status == 1) {
                    // ១. បិទផ្ទាំង Form
                    $('.full-form-container').hide().empty();
                    $('[id^=tableSection]').show();

                    // ២. ហៅ function reload tab admission
                    var reloaded = false;
                    $('[onclick*="reloadTabAdmission"]').each(function() {
                        var attr = $(this).attr('onclick');
                        if (attr) {
                            var fnMatch = attr.match(/(reloadTabAdmission[a-zA-Z0-9_]*)\(/);
                            if (fnMatch && typeof window[fnMatch[1]] === 'function') {
                                window[fnMatch[1]](0);
                                reloaded = true;
                                return false;
                            }
                        }
                    });

                    // បើស្វែងរក function មិនឃើញ ធ្វើការ reload តាម parent container ផ្ទាល់
                    if (!reloaded) {
                        $("[id^=tabsAdmissionMain_]").parent().load(
                            "<?php echo $this->base . '/' . $this->params['controller']; ?>/tabAdmission/<?php echo $patient_ipd_id; ?>/0"
                        );
                    }
                } else {
                    alert(res.message || "មិនអាចរក្សាទុកបានទេ!");
                    $btn.prop('disabled', false).html('<img src="<?php echo $this->webroot; ?>img/button/save.png" style="vertical-align: middle; margin-right: 3px;" /> រក្សាទុក');
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                alert('កំហុសប្រព័ន្ធ សូមព្យាយាមម្តងទៀត!');
                $btn.prop('disabled', false).html('<img src="<?php echo $this->webroot; ?>img/button/save.png" style="vertical-align: middle; margin-right: 3px;" /> រក្សាទុក');
            }
        });
    }
</script>