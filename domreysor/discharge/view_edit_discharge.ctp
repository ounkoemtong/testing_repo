<?php
$adm = !empty($admission['HospitalAdmission']) ? $admission['HospitalAdmission'] : array();
$dc  = !empty($discharge['HospitalDischarge']) ? $discharge['HospitalDischarge'] : array();
$pat = !empty($patient['Patient']) ? $patient['Patient'] : array();

$dischargeId   = !empty($dc['id']) ? $dc['id'] : '';
$admissionId   = !empty($adm['id']) ? $adm['id'] : (!empty($dc['hospital_admission_id']) ? $dc['hospital_admission_id'] : '');
$slipNo        = !empty($dc['discharge_slip_no']) ? $dc['discharge_slip_no'] : (!empty($adm['slip_no']) ? $adm['slip_no'] : '---');
$patientName   = !empty($pat['name']) ? $pat['name'] : (!empty($adm['patient_name']) ? $adm['patient_name'] : '---');
$roomName      = !empty($adm['assigned_ward']) ? $adm['assigned_ward'] : (!empty($adm['room_name']) ? $adm['room_name'] : '---');
$patientIpdId  = !empty($patient_ipd_id) ? $patient_ipd_id : (!empty($adm['patient_ipd_id']) ? $adm['patient_ipd_id'] : (!empty($dc['patient_ipd_id']) ? $dc['patient_ipd_id'] : ''));

$dischargeDate = !empty($dc['discharge_date']) ? $dc['discharge_date'] : (!empty($adm['discharge_date']) ? $adm['discharge_date'] : date('Y-m-d H:i:s'));
$selectedCondition = !empty($dc['discharge_condition']) ? $dc['discharge_condition'] : (!empty($adm['discharge_condition']) ? $adm['discharge_condition'] : 'បានធូរស្រាល (Improved)');
$selectedDocId = !empty($dc['attending_doctor_id']) ? $dc['attending_doctor_id'] : (!empty($adm['discharge_doctor_id']) ? $adm['discharge_doctor_id'] : '');
$selectedDocName = !empty($dc['attending_doctor_name']) ? $dc['attending_doctor_name'] : (!empty($adm['discharge_doctor_name']) ? $adm['discharge_doctor_name'] : (!empty($adm['admission_doctor_name']) ? $adm['admission_doctor_name'] : ''));

$dischargeDiagnosis = !empty($dc['discharge_diagnosis']) ? $dc['discharge_diagnosis'] : (!empty($adm['discharge_diagnosis']) ? $adm['discharge_diagnosis'] : (!empty($adm['admission_diagnosis']) ? $adm['admission_diagnosis'] : ''));
$dischargeAdvice = !empty($dc['discharge_advice']) ? $dc['discharge_advice'] : (!empty($dc['discharge_note']) ? $dc['discharge_note'] : (!empty($adm['discharge_note']) ? $adm['discharge_note'] : ''));
$address = !empty($dc['address']) && $dc['address'] !== '---' ? $dc['address'] : (!empty($pat['address']) ? $pat['address'] : '');

$randKey = rand(1000, 9999);
?>

<div id="wrap_edit_discharge_<?php echo $randKey; ?>" style="padding: 15px; background: #fff; font-family: 'Khmer OS Battambang', 'Segoe UI', Tahoma, sans-serif;">
    <!-- Blue Header Banner -->
    <div style="margin-bottom: 15px; border-bottom: 2px solid #3C69AD; padding-bottom: 8px;">
        <h4 style="margin: 0; color: #3C69AD; font-family: 'Khmer OS Muol Light', serif; font-size: 15px;">
            កែប្រែព័ត៌មានចេញពីពេទ្យ (Edit Discharge Details)
        </h4>
        <div style="font-size: 12px; color: #555; margin-top: 5px;">
            អ្នកជំងឺ: <strong style="color: #3C69AD;"><?php echo h($patientName); ?></strong> | 
            លេខប័ណ្ណ: <strong style="color: #333;"><?php echo h($slipNo); ?></strong> | 
            បន្ទប់: <strong style="color: #2c3e50;"><?php echo h($roomName); ?></strong>
        </div>
    </div>

    <form id="form_edit_discharge_<?php echo $randKey; ?>" onsubmit="return false;">
        <input type="hidden" name="data[HospitalAdmission][id]" value="<?php echo h($admissionId); ?>" />
        <input type="hidden" name="data[HospitalAdmission][patient_ipd_id]" value="<?php echo h($patientIpdId); ?>" />
        <input type="hidden" name="data[HospitalDischarge][id]" value="<?php echo h($dischargeId); ?>" />
        <input type="hidden" name="data[HospitalAdmission][is_edit]" value="1" />
        <input type="hidden" name="data[HospitalAdmission][address]" value="<?php echo h($address); ?>" />

        <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px; font-size: 13px;">
            <tr>
                <td style="width: 25%; font-weight: bold; color: #444;">
                    ថ្ងៃខែឆ្នាំចេញ (Discharge Date) <span style="color: #d9534f;">*</span>:
                </td>
                <td style="width: 75%;">
                    <input type="text" name="data[HospitalAdmission][discharge_date]" 
                           value="<?php echo h($dischargeDate); ?>" 
                           class="form-control" 
                           style="width: 95%; padding: 7px 10px; border: 1px solid #ccd0d4; border-radius: 3px;" required />
                </td>
            </tr>

            <tr>
                <td style="font-weight: bold; color: #444;">
                    ស្ថានភាពពេលចេញ (Condition) <span style="color: #d9534f;">*</span>:
                </td>
                <td>
                    <select name="data[HospitalAdmission][discharge_condition]" class="form-control" style="width: 96%; padding: 7px 10px; border: 1px solid #ccd0d4; border-radius: 3px; background: #fff;">
                        <option value="បានជាសះស្បើយ (Cured)" <?php echo ($selectedCondition == 'បានជាសះស្បើយ (Cured)' || $selectedCondition == 'ជាសះស្បើយ') ? 'selected="selected"' : ''; ?>>បានជាសះស្បើយ (Cured)</option>
                        <option value="បានធូរស្រាល (Improved)" <?php echo ($selectedCondition == 'បានធូរស្រាល (Improved)' || $selectedCondition == 'បានធូរស្រាល') ? 'selected="selected"' : ''; ?>>បានធូរស្រាល (Improved)</option>
                        <option value="មិនបានធូរស្រាល (Not Improved)" <?php echo ($selectedCondition == 'មិនបានធូរស្រាល (Not Improved)' || $selectedCondition == 'មិនធូរស្រាល') ? 'selected="selected"' : ''; ?>>មិនបានធូរស្រាល (Not Improved)</option>
                        <option value="បញ្ជូនបន្ត (Referred)" <?php echo ($selectedCondition == 'បញ្ជូនបន្ត (Referred)') ? 'selected="selected"' : ''; ?>>បញ្ជូនបន្ត (Referred)</option>
                        <option value="សុំចេញដោយខ្លួនឯង (Discharged Against Medical Advice)" <?php echo ($selectedCondition == 'សុំចេញដោយខ្លួនឯង (Discharged Against Medical Advice)') ? 'selected="selected"' : ''; ?>>សុំចេញដោយខ្លួនឯង</option>
                        <option value="ស្លាប់ (Deceased)" <?php echo ($selectedCondition == 'ស្លាប់ (Deceased)' || $selectedCondition == 'ស្លាប់ (Died)') ? 'selected="selected"' : ''; ?>>ស្លាប់ (Deceased)</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td style="font-weight: bold; color: #444;">
                    គ្រូពេទ្យពិនិត្យចេញ (Doctor) <span style="color: #d9534f;">*</span>:
                </td>
                <td>
                    <select name="data[HospitalAdmission][discharge_doctor_id]" class="form-control" style="width: 96%; padding: 7px 10px; border: 1px solid #ccd0d4; border-radius: 3px; background: #fff;">
                        <option value="">-- ជ្រើសរើសគ្រូពេទ្យ --</option>
                        <?php if (!empty($doctors)): ?>
                            <?php foreach ($doctors as $docId => $docName): ?>
                                <?php $isDocSelected = ($docId == $selectedDocId || trim($docName) == trim($selectedDocName)); ?>
                                <option value="<?php echo $docId; ?>" <?php echo $isDocSelected ? 'selected="selected"' : ''; ?>>
                                    <?php echo h($docName); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td style="font-weight: bold; color: #444; vertical-align: top;">
                    រោគវិនិច្ឆ័យចុងក្រោយ (Discharge Diagnosis) <span style="color: #d9534f;">*</span>:
                </td>
                <td>
                    <textarea name="data[HospitalAdmission][discharge_diagnosis]" rows="2" 
                              style="width: 95%; padding: 8px; border: 1px solid #ccd0d4; border-radius: 3px;" required><?php echo h($dischargeDiagnosis); ?></textarea>
                </td>
            </tr>

            <tr>
                <td style="font-weight: bold; color: #444; vertical-align: top;">
                    ការណែនាំបន្ថែម (Doctor's Advice):
                </td>
                <td>
                    <textarea name="data[HospitalAdmission][discharge_advice]" rows="3" 
                              placeholder="ការណែនាំអំពីការប្រើប្រាស់ថ្នាំ ឬការណាត់ជួបឡើងវិញ..." 
                              style="width: 95%; padding: 8px; border: 1px solid #ccd0d4; border-radius: 3px;"><?php echo h($dischargeAdvice); ?></textarea>
                </td>
            </tr>
        </table>

        <!-- Action Buttons (Blue Theme) -->
        <div style="text-align: right; margin-top: 15px; border-top: 1px solid #e1e4e8; padding-top: 12px;">
            <button type="button" id="btnCancel_<?php echo $randKey; ?>" class="btn" style="padding: 7px 18px; background: #fff; border: 1px solid #ccd0d4; border-radius: 3px; cursor: pointer; color: #333; margin-right: 8px;">
                <img src="<?php echo $this->webroot; ?>img/button/cross.png" style="vertical-align: middle;" /> បោះបង់
            </button>
            <button type="button" id="btnSubmit_<?php echo $randKey; ?>" class="btn" style="padding: 7px 20px; background: #3C69AD; color: #fff; font-weight: bold; border: 1px solid #2e538a; border-radius: 3px; cursor: pointer;">
                <img src="<?php echo $this->webroot; ?>img/button/tick.png" style="vertical-align: middle;" /> រក្សាទុកការកែប្រែ
            </button>
        </div>
    </form>
</div>

<script type="text/javascript">
$(document).ready(function() {
    var key = "<?php echo $randKey; ?>";
    var patientIpdId = "<?php echo $patientIpdId; ?>";
    var baseUrl = "<?php echo $this->base . '/' . $this->params['controller']; ?>";

    function closeFormAndRefreshTab() {
        // ១. ប្រសិនបើមាន function reloadTabAdmission សកល សូមប្រើវាភ្លាម (រលូនបំផុត)
        if (typeof window.reloadTabAdmission === "function") {
            window.reloadTabAdmission(1);
        } else {
            // ២. ប្រសិនបើ Form ស្ថិតក្នុង Dialog Popup
            if ($("#wrap_edit_discharge_" + key).closest(".ui-dialog-content").length > 0) {
                $("#wrap_edit_discharge_" + key).closest(".ui-dialog-content").dialog("close");
            }
            // ៣. បើក Tab Discharge OUT ឡើងវិញ
            var outTab = $("a:contains('Discharge OUT'), a:contains('ប័ណ្ណចេញពីពេទ្យ')").filter(":visible").last();
            if (outTab.length > 0) {
                outTab.trigger("click");
            } else {
                $(".full-form-container").hide().empty();
                $("[id^=tableSection]").show();
            }
        }
    }

    // A. ពេលចុចប៊ូតុង Cancel
    $("#btnCancel_" + key).unbind("click").click(function(e) {
        e.preventDefault();
        closeFormAndRefreshTab();
    });

    // B. ពេលចុចប៊ូតុង Save
    $("#btnSubmit_" + key).unbind("click").click(function(e) {
        e.preventDefault();
        var form = $("#form_edit_discharge_" + key);
        var btn = $(this);
        var originalText = btn.html();

        // ត្រួតពិនិត្យ Validation
        var isValid = true;
        form.find("[required]").each(function() {
            if ($.trim($(this).val()) === "") {
                isValid = false;
                $(this).focus();
                alert("សូមបំពេញព័ត៌មានដែលចាំបាច់ (*) ឱ្យបានពេញលេញ!");
                return false;
            }
        });

        if (!isValid) return false;

        btn.prop("disabled", true).text("កំពុងរក្សាទុក...");

        $.ajax({
            type: "POST",
            url: baseUrl + "/processDischarge",
            data: form.serialize(),
            dataType: "json",
            success: function(resp) {
                btn.prop("disabled", false).html(originalText);
                if (resp.status === "success" || resp.status == 1) {
                    closeFormAndRefreshTab();
                } else {
                    alert(resp.message || "មិនអាចរក្សាទុកបានទេ!");
                }
            },
            error: function(xhr) {
                btn.prop("disabled", false).html(originalText);
                alert("កំហុសប្រព័ន្ធក្នុងការតភ្ជាប់ Server (HTTP " + xhr.status + ")!");
            }
        });
    });
});
</script>