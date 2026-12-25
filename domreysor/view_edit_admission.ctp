<?php
$adm = !empty($admission['HospitalAdmission']) ? $admission['HospitalAdmission'] : array();
$p   = !empty($patient['Patient']) ? $patient['Patient'] : array();

$slipNo       = !empty($adm['slip_no']) ? $adm['slip_no'] : '';
$patientName  = !empty($adm['patient_name']) ? $adm['patient_name'] : (!empty($p['name']) ? $p['name'] : (!empty($p['patient_name']) ? $p['patient_name'] : ''));
$sex          = !empty($adm['sex']) ? strtoupper($adm['sex']) : (!empty($p['sex']) ? strtoupper($p['sex']) : 'M');
$age          = !empty($adm['age']) ? $adm['age'] : (!empty($p['age']) ? $p['age'] : '');
$nationality  = !empty($adm['nationality']) ? $adm['nationality'] : (!empty($p['nationality']) ? $p['nationality'] : 'Cambodia');
$fatherName   = !empty($adm['father_name']) ? $adm['father_name'] : (!empty($p['father_name']) ? $p['father_name'] : (!empty($p['father']) ? $p['father'] : ''));
$motherName   = !empty($adm['mother_name']) ? $adm['mother_name'] : (!empty($p['mother_name']) ? $p['mother_name'] : (!empty($p['mother']) ? $p['mother'] : ''));
$occupation   = !empty($adm['occupation']) ? $adm['occupation'] : (!empty($p['occupation']) ? $p['occupation'] : (!empty($p['job']) ? $p['job'] : ''));

// ១. ស្វែងរក Telephone ពីគ្រប់ field ដែលអាចមាន
$telephone = '';
if (!empty($adm['telephone'])) {
    $telephone = $adm['telephone'];
} elseif (!empty($p['telephone'])) {
    $telephone = $p['telephone'];
} elseif (!empty($p['phone'])) {
    $telephone = $p['phone'];
} elseif (!empty($p['tel'])) {
    $telephone = $p['tel'];
} elseif (!empty($p['phone_number'])) {
    $telephone = $p['phone_number'];
}

// ២. ស្វែងរក Address ពី field address ឬបន្សំទីតាំង (Village, Commune, District, Province)
$address = '';
if (!empty($adm['address'])) {
    $address = $adm['address'];
} elseif (!empty($p['address'])) {
    $address = $p['address'];
} else {
    $addrParts = array_filter(array(
        !empty($adm['village']) ? $adm['village'] : (!empty($p['village']) ? $p['village'] : ''),
        !empty($adm['commune']) ? $adm['commune'] : (!empty($p['commune']) ? $p['commune'] : ''),
        !empty($adm['district']) ? $adm['district'] : (!empty($p['district']) ? $p['district'] : ''),
        !empty($adm['province']) ? $adm['province'] : (!empty($p['province']) ? $p['province'] : '')
    ));
    if (!empty($addrParts)) {
        $address = implode(', ', $addrParts);
    }
}

$deptVal      = !empty($adm['referring_department']) ? $adm['referring_department'] : (!empty($adm['department']) ? $adm['department'] : '');
$roomVal      = !empty($adm['assigned_ward']) ? $adm['assigned_ward'] : (!empty($adm['room_name']) ? $adm['room_name'] : '');
$doctorVal    = !empty($adm['admission_doctor_name']) ? $adm['admission_doctor_name'] : (!empty($adm['doctor_name']) ? $adm['doctor_name'] : '');
$admDateTime  = !empty($adm['admission_datetime']) ? $adm['admission_datetime'] : date('Y-m-d H:i:s');
$admDiagnosis = !empty($adm['admission_diagnosis']) ? $adm['admission_diagnosis'] : (!empty($adm['diagnosis']) ? $adm['diagnosis'] : '');
?>

<div style="font-family: 'Khmer OS Battambang', 'Segoe UI', Tahoma, sans-serif; padding: 15px; background: #ffffff;">
    <form id="formEditHospitalAdmission" method="post" action="<?php echo $this->webroot; ?>patient_ipds/saveAdmission">

        <input type="hidden" name="data[HospitalAdmission][id]" value="<?php echo h($adm['id']); ?>" />
        <input type="hidden" name="data[HospitalAdmission][patient_ipd_id]" value="<?php echo !empty($adm['patient_ipd_id']) ? h($adm['patient_ipd_id']) : ''; ?>" />
        <input type="hidden" name="data[HospitalAdmission][patient_id]" value="<?php echo !empty($adm['patient_id']) ? h($adm['patient_id']) : ''; ?>" />

        <!-- ========================================== -->
        <!-- 1. Patient Identity Details                -->
        <!-- ========================================== -->
        <fieldset style="border: 1px solid #dcdcdc; border-radius: 4px; padding: 15px 20px; margin-bottom: 20px;">
            <legend style="color: #3C69AD; font-weight: bold; font-size: 14px; padding: 0 10px;">
                1. Patient Identity Details
            </legend>

            <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px; font-size: 13px;">
                <tr>
                    <td style="width: 15%; font-weight: bold; color: #333;">Slip No:</td>
                    <td style="width: 35%;">
                        <input type="text" name="data[HospitalAdmission][slip_no]" value="<?php echo h($slipNo); ?>"
                            readonly="readonly" style="width: 90%; padding: 6px; background: #f9f9f9; border: 1px solid #ccc; border-radius: 3px; font-weight: bold; color: #3C69AD;" />
                    </td>
                    <td style="width: 15%; font-weight: bold; color: #333;">Patient Name: <span style="color: red;">*</span></td>
                    <td style="width: 35%;">
                        <input type="text" name="data[HospitalAdmission][patient_name]" value="<?php echo h($patientName); ?>"
                            style="width: 90%; padding: 6px; border: 1px solid #ccc; border-radius: 3px; font-weight: bold;" required />
                    </td>
                </tr>

                <tr>
                    <td style="font-weight: bold; color: #333;">Gender: <span style="color: red;">*</span></td>
                    <td>
                        <select name="data[HospitalAdmission][sex]" style="width: 93%; padding: 6px; border: 1px solid #ccc; border-radius: 3px;" required>
                            <option value="M" <?php echo ($sex == 'M' || $sex == 'MALE') ? 'selected="selected"' : ''; ?>>Male</option>
                            <option value="F" <?php echo ($sex == 'F' || $sex == 'FEMALE') ? 'selected="selected"' : ''; ?>>Female</option>
                        </select>
                    </td>
                    <td style="font-weight: bold; color: #333;">Age / Nationality: <span style="color: red;">*</span></td>
                    <td>
                        <input type="number" name="data[HospitalAdmission][age]" value="<?php echo h($age); ?>"
                            style="width: 70px; padding: 6px; border: 1px solid #ccc; border-radius: 3px;" required />
                        &nbsp;/&nbsp;
                        <input type="text" name="data[HospitalAdmission][nationality]" value="<?php echo h($nationality); ?>"
                            style="width: 55%; padding: 6px; border: 1px solid #ccc; border-radius: 3px;" required />
                    </td>
                </tr>

                <tr>
                    <td style="font-weight: bold; color: #333;">Father's Name: <span style="color: red;">*</span></td>
                    <td>
                        <input type="text" name="data[HospitalAdmission][father_name]" value="<?php echo h($fatherName); ?>"
                            placeholder="Father's Name" style="width: 90%; padding: 6px; border: 1px solid #ccc; border-radius: 3px;" required />
                    </td>
                    <td style="font-weight: bold; color: #333;">Mother's Name: <span style="color: red;">*</span></td>
                    <td>
                        <input type="text" name="data[HospitalAdmission][mother_name]" value="<?php echo h($motherName); ?>"
                            placeholder="Mother's Name" style="width: 90%; padding: 6px; border: 1px solid #ccc; border-radius: 3px;" required />
                    </td>
                </tr>

                <tr>
                    <td style="font-weight: bold; color: #333;">Telephone:</td>
                    <td>
                        <input type="text" name="data[HospitalAdmission][telephone]" value="<?php echo h($telephone); ?>"
                            placeholder="Telephone" style="width: 90%; padding: 6px; border: 1px solid #ccc; border-radius: 3px;" />
                    </td>
                    <td style="font-weight: bold; color: #333;">Occupation / Org: <span style="color: red;">*</span></td>
                    <td>
                        <input type="text" name="data[HospitalAdmission][occupation]" value="<?php echo h($occupation); ?>"
                            placeholder="Occupation" style="width: 90%; padding: 6px; border: 1px solid #ccc; border-radius: 3px;" required />
                    </td>
                </tr>

                <tr>
                    <td style="font-weight: bold; color: #333;">Address: <span style="color: red;">*</span></td>
                    <td colspan="3">
                        <input type="text" name="data[HospitalAdmission][address]" value="<?php echo h($address); ?>"
                            placeholder="Current Address" style="width: 96.5%; padding: 6px; border: 1px solid #ccc; border-radius: 3px;" required />
                    </td>
                </tr>
            </table>
        </fieldset>

        <!-- ========================================== -->
        <!-- 2. Admission Details                       -->
        <!-- ========================================== -->
        <fieldset style="border: 1px solid #dcdcdc; border-radius: 4px; padding: 15px 20px; margin-bottom: 20px;">
            <legend style="color: #3C69AD; font-weight: bold; font-size: 14px; padding: 0 10px;">
                2. Admission Details
            </legend>

            <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px; font-size: 13px;">
                <tr>
                    <td style="width: 15%; font-weight: bold; color: #333;">Department: <span style="color: red;">*</span></td>
                    <td style="width: 35%;">
                        <select name="data[HospitalAdmission][department]" class="chzn-select" style="width: 93%;" required>
                            <option value="">-- Select Department --</option>
                            <?php if (!empty($departments)): ?>
                                <?php foreach ($departments as $deptName): ?>
                                    <option value="<?php echo h($deptName); ?>" <?php echo ($deptName == $deptVal) ? 'selected="selected"' : ''; ?>>
                                        <?php echo h($deptName); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </td>
                    <td style="width: 15%; font-weight: bold; color: #333;">Room / Bed: <span style="color: red;">*</span></td>
                    <td style="width: 35%;">
                        <select name="data[HospitalAdmission][room_id]" class="chzn-select" style="width: 93%;" required>
                            <option value="">-- Type room name to search --</option>
                            <?php if (!empty($rooms)): ?>
                                <?php foreach ($rooms as $rId => $rName): ?>
                                    <option value="<?php echo $rId; ?>" <?php echo ($rName == $roomVal || (isset($adm['room_id']) && $adm['room_id'] == $rId)) ? 'selected="selected"' : ''; ?>>
                                        <?php echo h($rName); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="font-weight: bold; color: #333;">Admission Datetime: <span style="color: red;">*</span></td>
                    <td>
                        <input type="text" name="data[HospitalAdmission][admission_datetime]" value="<?php echo h($admDateTime); ?>"
                            style="width: 90%; padding: 6px; border: 1px solid #ccc; border-radius: 3px;" required />
                    </td>
                    <td style="font-weight: bold; color: #333;">Attending Doctor: <span style="color: red;">*</span></td>
                    <td>
                        <select name="data[HospitalAdmission][doctor_id]" class="chzn-select" style="width: 93%;" required>
                            <option value="">-- Type doctor name to search --</option>
                            <?php if (!empty($doctors)): ?>
                                <?php foreach ($doctors as $dId => $dName): ?>
                                    <option value="<?php echo $dId; ?>" <?php echo ($dName == $doctorVal || (isset($adm['doctor_id']) && $adm['doctor_id'] == $dId)) ? 'selected="selected"' : ''; ?>>
                                        <?php echo h($dName); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td style="font-weight: bold; color: #333; vertical-align: top;">Admission Diagnosis: <span style="color: red;">*</span></td>
                    <td colspan="3">
                        <textarea name="data[HospitalAdmission][diagnosis]" rows="3"
                            style="width: 96.5%; padding: 8px; border: 1px solid #ccc; border-radius: 3px;" required><?php echo h($admDiagnosis); ?></textarea>
                    </td>
                </tr>
            </table>
        </fieldset>

        <!-- Action Buttons -->
        <div style="text-align: right; border-top: 1px solid #e1e4e8; padding-top: 15px;">
            <!-- ប៊ូតុង Cancel ថ្មី -->
            <button type="button" class="btn btn-default" style="padding: 7px 18px; margin-right: 10px; cursor: pointer;"
                onclick="$('.full-form-container').hide().empty(); $('[id^=tableSection]').show();">
                <img src="<?php echo $this->webroot; ?>img/button/cross.png" style="vertical-align: middle; margin-right: 4px;" /> Cancel
            </button>
            <button type="submit" id="btnUpdateAdmission" class="btn btn-primary" style="background: #3C69AD; color: #fff; font-weight: bold; padding: 7px 22px; border: 1px solid #2f548a; border-radius: 3px; cursor: pointer;">
                <img src="<?php echo $this->webroot; ?>img/button/save.png" style="vertical-align: middle; margin-right: 4px;" /> Update Admission
            </button>
        </div>
    </form>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        // ១. កំណត់ Searchable Select លើ Chosen Plugin
        if (typeof $.fn.chosen === "function") {
            $(".chzn-select").chosen({
                allow_single_deselect: true,
                search_contains: true,
                width: "93%"
            });
        }

        // ២. Form Validation និង AJAX Submit
        $('#formEditHospitalAdmission').submit(function(e) {
            e.preventDefault();

            var isValid = true;
            var missingField = '';

            $(this).find('[required]').each(function() {
                if ($.trim($(this).val()) === '') {
                    isValid = false;
                    missingField = $(this).closest('tr').find('td').filter(function() {
                        return $(this).find('span[style*="color: red"]').length > 0;
                    }).first().text().replace('*', '').replace(':', '').trim();
                    $(this).focus();
                    return false;
                }
            });

            if (!isValid) {
                alert('សូមបំពេញព័ត៌មានត្រង់ចំណុច៖ "' + missingField + '" ជាមុនសិន!');
                return false;
            }

            var $btn = $('#btnUpdateAdmission');
            $btn.prop('disabled', true).text('Updating...');

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status == 'success' || response.status == 1) {
                        // បិទ Form និងបង្ហាញតារាងវិញ
                        $('.full-form-container').hide().empty();
                        $('[id^=tableSection_]').show();

                        // Reload តារាង Admission
                        if ($('[onclick*="reloadTabAdmission"]').length) {
                            $('[onclick*="reloadTabAdmission"]').first().click();
                        } else if (typeof reloadTabAdmission === 'function') {
                            reloadTabAdmission();
                        }
                    } else {
                        alert(response.message || 'Could not update data!');
                        $btn.prop('disabled', false).html('<img src="<?php echo $this->webroot; ?>img/button/save.png" style="vertical-align: middle; margin-right: 4px;" /> Update Admission');
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    alert('កំហុសប្រព័ន្ធ សូមព្យាយាមម្តងទៀត!');
                    $btn.prop('disabled', false).html('<img src="<?php echo $this->webroot; ?>img/button/save.png" style="vertical-align: middle; margin-right: 4px;" /> Update Admission');
                }
            });
        });
    });
</script>