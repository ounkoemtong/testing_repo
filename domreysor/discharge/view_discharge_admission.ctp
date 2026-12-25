<?php
$adm = !empty($admission['HospitalAdmission']) ? $admission['HospitalAdmission'] : array();
$defaultDoctor = !empty($adm['admission_doctor_name']) ? $adm['admission_doctor_name'] : '';
$defaultDoctorId = !empty($adm['admission_doctor_id']) ? $adm['admission_doctor_id'] : '';
$patientAddress = !empty($adm['address']) ? $adm['address'] : (!empty($patient['Patient']['address']) ? $patient['Patient']['address'] : '');
$patientIpdId = !empty($adm['patient_ipd_id']) ? $adm['patient_ipd_id'] : (!empty($patient_ipd_id) ? $patient_ipd_id : '');

// ១. ចាប់យកកាលបរិច្ឆេទចូលសម្រាក
$admissionDate = !empty($adm['admission_date']) ? $adm['admission_date'] : (!empty($adm['created']) ? $adm['created'] : (!empty($adm['created_at']) ? $adm['created_at'] : date('Y-m-d H:i:s')));
$dischargeDate = date('Y-m-d H:i:s');

// ២. គណនារយៈពេលស្នាក់នៅបឋម
$tsAdmit = strtotime($admissionDate);
$tsDischarge = strtotime($dischargeDate);
$diffSecs = max(0, $tsDischarge - $tsAdmit);
$calcDays = floor($diffSecs / 86400);
$calcHours = floor(($diffSecs % 86400) / 3600);
$displayStayInitial = ($calcDays > 0 ? "{$calcDays} ថ្ងៃ " : "") . "{$calcHours} ម៉ោង (ប្រមាណ " . max(1, ceil($diffSecs / 86400)) . " ថ្ងៃ)";
?>

<div id="containerProcessDischarge" style="font-family: 'Khmer OS Battambang', 'Segoe UI', Tahoma, sans-serif; padding: 15px; background: #fff;">
    <form id="formProcessDischarge" method="post" action="<?php echo $this->base . '/' . $this->params['controller']; ?>/processDischarge" onsubmit="return false;">
        <input type="hidden" name="data[HospitalAdmission][id]" value="<?php echo h(!empty($adm['id']) ? $adm['id'] : ''); ?>" />
        <input type="hidden" name="data[HospitalAdmission][patient_ipd_id]" value="<?php echo h($patientIpdId); ?>" />
        <input type="hidden" name="data[HospitalAdmission][patient_id]" value="<?php echo h(!empty($adm['patient_id']) ? $adm['patient_id'] : ''); ?>" />
        <input type="hidden" name="data[HospitalAdmission][address]" value="<?php echo h($patientAddress); ?>" />
        <input type="hidden" id="raw_admission_date" value="<?php echo h($admissionDate); ?>" />

        <!-- Blue Summary Banner (ជំនួសពណ៌លឿង) -->
        <div style="background: #f0f4f9; border: 1px solid #d0dceb; border-left: 4px solid #3C69AD; padding: 12px 15px; margin-bottom: 20px; border-radius: 3px;">
            <div style="font-weight: bold; color: #1e3d6b; font-size: 14px;">
                ដំណើរការអនុញ្ញាតឱ្យចេញពីពេទ្យ (Process Patient Discharge)
            </div>
            <div style="font-size: 12px; color: #555; margin-top: 4px;">
                អ្នកជំងឺ៖ <strong style="color: #3C69AD;"><?php echo h(!empty($adm['patient_name']) ? $adm['patient_name'] : ''); ?></strong> |
                លេខប័ណ្ណ៖ <strong style="color: #333;"><?php echo h(!empty($adm['slip_no']) ? $adm['slip_no'] : '---'); ?></strong> |
                បន្ទប់បច្ចុប្បន្ន៖ <strong style="color: #2c3e50;"><?php echo h(!empty($adm['assigned_ward']) ? $adm['assigned_ward'] : '---'); ?></strong>
            </div>
        </div>

        <table style="width: 100%; border-collapse: separate; border-spacing: 0 10px; font-size: 13px;">
            <tr>
                <td style="width: 25%; font-weight: bold; color: #444;">
                    ថ្ងៃខែឆ្នាំចូល (Admission Date):
                </td>
                <td style="width: 75%;">
                    <input type="text" value="<?php echo h($admissionDate); ?>"
                        style="width: 95%; padding: 6px 10px; border: 1px solid #ccd0d4; background-color: #f7f9fa; color: #555; cursor: not-allowed; border-radius: 3px;" readonly />
                </td>
            </tr>

            <tr>
                <td style="font-weight: bold; color: #444;">
                    ថ្ងៃខែឆ្នាំចេញ (Discharge Date) <span style="color: #d9534f;">*</span>:
                </td>
                <td>
                    <input type="text" id="discharge_date_input" name="data[HospitalAdmission][discharge_date]"
                        value="<?php echo h($dischargeDate); ?>"
                        readonly
                        style="width: 95%; padding: 6px 10px; border: 1px solid #ccd0d4; background-color: #f7f9fa; color: #555; cursor: not-allowed; border-radius: 3px;" required />
                </td>
            </tr>

            <tr>
                <td style="font-weight: bold; color: #3C69AD;">
                    រយៈពេលស្នាក់នៅ (Total Stay):
                </td>
                <td>
                    <!-- Neutral / Soft Blue Duration Box -->
                    <div id="stay_duration_box" style="width: 95%; padding: 8px 12px; background: #eef4fb; border: 1px solid #c9daf1; border-radius: 3px; font-weight: bold; color: #2c5282;">
                        ⏱️ <span id="stay_duration_text"><?php echo $displayStayInitial; ?></span>
                    </div>
                </td>
            </tr>

            <tr>
                <td style="font-weight: bold; color: #444;">
                    ស្ថានភាពពេលចេញ (Condition) <span style="color: #d9534f;">*</span>:
                </td>
                <td>
                    <select name="data[HospitalAdmission][discharge_condition]" style="width: 96%; padding: 6px 10px; border: 1px solid #ccd0d4; border-radius: 3px; background: #fff;" required>
                        <option value="បានជាសះស្បើយ (Cured)">បានជាសះស្បើយ (Cured)</option>
                        <option value="បានធូរស្រាល (Improved)" selected="selected">បានធូរស្រាល (Improved)</option>
                        <option value="មិនបានធូរស្រាល (Not Improved)">មិនបានធូរស្រាល (Not Improved)</option>
                        <option value="បញ្ជូនបន្ត (Referred)">បញ្ជូនបន្ត (Referred)</option>
                        <option value="សុំចេញដោយខ្លួនឯង (Discharged Against Medical Advice)">សុំចេញដោយខ្លួនឯង</option>
                        <option value="ស្លាប់ (Deceased)">ស្លាប់ (Deceased)</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td style="font-weight: bold; color: #444;">
                    គ្រូពេទ្យពិនិត្យចេញ (Doctor) <span style="color: #d9534f;">*</span>:
                </td>
                <td>
                    <select name="data[HospitalAdmission][discharge_doctor_id]" id="discharge_doctor_id" style="width: 96%; padding: 6px 10px; border: 1px solid #ccd0d4; border-radius: 3px; background: #fff;">
                        <option value="">-- ជ្រើសរើសគ្រូពេទ្យ --</option>
                        <?php if (!empty($doctors)): ?>
                            <?php foreach ($doctors as $docId => $docName): ?>
                                <option value="<?php echo $docId; ?>" <?php echo ($docId == $defaultDoctorId || trim($docName) == trim($defaultDoctor)) ? 'selected="selected"' : ''; ?>>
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
                    <textarea name="data[HospitalAdmission][discharge_diagnosis]" rows="3"
                        style="width: 95%; padding: 8px; border: 1px solid #ccd0d4; border-radius: 3px;" required><?php echo h(!empty($adm['admission_diagnosis']) ? $adm['admission_diagnosis'] : ''); ?></textarea>
                </td>
            </tr>

            <tr>
                <td style="font-weight: bold; color: #444; vertical-align: top;">
                    ការណែនាំបន្ថែម (Doctor's Advice):
                </td>
                <td>
                    <textarea name="data[HospitalAdmission][discharge_advice]" rows="2"
                        placeholder="ការណែនាំអំពីការប្រើប្រាស់ថ្នាំ ឬការណាត់ជួបឡើងវិញ..."
                        style="width: 95%; padding: 8px; border: 1px solid #ccd0d4; border-radius: 3px;"><?php
                            $adviceVal = '';
                            if (!empty($discharge['HospitalDischarge']['discharge_advice'])) {
                                $adviceVal = $discharge['HospitalDischarge']['discharge_advice'];
                            } elseif (!empty($admission['HospitalAdmission']['discharge_advice'])) {
                                $adviceVal = $admission['HospitalAdmission']['discharge_advice'];
                            } elseif (!empty($admission['HospitalAdmission']['discharge_note'])) {
                                $adviceVal = $admission['HospitalAdmission']['discharge_note'];
                            }
                            echo h($adviceVal);
                        ?></textarea>
                </td>
            </tr>
        </table>

        <!-- Actions Buttons -->
        <div style="text-align: right; border-top: 1px solid #e1e4e8; padding-top: 15px; margin-top: 15px;">
            <button type="button" id="btnCancelDischargeForm" class="btn" style="padding: 7px 18px; margin-right: 8px; cursor: pointer; background: #fff; border: 1px solid #ccd0d4; border-radius: 3px; color: #333;">
                <img src="<?php echo $this->webroot; ?>img/button/cross.png" style="vertical-align: middle;" /> បោះបង់
            </button>
            <button type="button" id="btnTriggerDischargeConfirm" class="btn" style="background: #3C69AD; color: #fff; font-weight: bold; padding: 7px 22px; border: 1px solid #2e538a; border-radius: 3px; cursor: pointer;">
                <img src="<?php echo $this->webroot; ?>img/button/tick.png" style="vertical-align: middle;" /> បញ្ចប់ការព្យាបាល (Complete Discharge)
            </button>
        </div>
    </form>
</div>

<!-- MODAL CONFIRM DIALOG -->
<div id="modalConfirmDischarge" style="display: none;">
    <div style="padding: 10px; font-family: 'Khmer OS Battambang', 'Segoe UI', Tahoma, sans-serif; font-size: 13px;">
        <div style="background-color: #f0f4f9; border: 1px solid #d0dceb; border-left: 4px solid #3C69AD; border-radius: 3px; padding: 12px 15px; margin-bottom: 15px;">
            <span style="font-size: 13px; color: #2c3e50;">
                តើអ្នកពិតជាចង់បញ្ចប់ការសម្រាកព្យាបាលរបស់អ្នកជំងឺនេះមែនទេ?
            </span>
        </div>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px; background: #fff; border: 1px solid #e1e4e8; font-size: 12px;">
            <tbody>
                <tr style="border-bottom: 1px solid #f0f0f0;">
                    <td style="padding: 7px 10px; width: 35%; color: #555; background: #fafbfc; font-weight: bold;">អ្នកជំងឺ:</td>
                    <td style="padding: 7px 10px; font-weight: bold; color: #3C69AD;"><?php echo h(!empty($adm['patient_name']) ? $adm['patient_name'] : ''); ?></td>
                </tr>
                <tr style="border-bottom: 1px solid #f0f0f0;">
                    <td style="padding: 7px 10px; color: #555; background: #fafbfc; font-weight: bold;">បន្ទប់ / គ្រែ:</td>
                    <td style="padding: 7px 10px; font-weight: bold; color: #2c3e50;"><?php echo h(!empty($adm['assigned_ward']) ? $adm['assigned_ward'] : ''); ?> (នឹងត្រូវដោះលែង)</td>
                </tr>
            </tbody>
        </table>

        <div style="text-align: right; border-top: 1px solid #e1e4e8; padding-top: 10px;">
            <button type="button" class="btn" style="padding: 6px 14px; margin-right: 8px; cursor: pointer; background: #fff; border: 1px solid #ccd0d4; border-radius: 3px;" onclick="$('#modalConfirmDischarge').dialog('close');">
                <img src="<?php echo $this->webroot; ?>img/button/cross.png" style="vertical-align: middle;" /> បោះបង់
            </button>
            <button type="button" id="btnExecuteDischarge" class="btn" style="background: #3C69AD; color: #fff; font-weight: bold; padding: 6px 18px; border: 1px solid #2e538a; border-radius: 3px; cursor: pointer;">
                <img src="<?php echo $this->webroot; ?>img/button/tick.png" style="vertical-align: middle;" /> យល់ព្រម
            </button>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    var patientIpdId = "<?php echo $patientIpdId; ?>";

    // ប៊ូតុង Cancel: ត្រឡប់ទៅ Admission IN (Tab 0)
    $(document).off("click", "#btnCancelDischargeForm").on("click", "#btnCancelDischargeForm", function(e) {
        e.preventDefault();
        if (typeof window.reloadTabAdmission === "function") {
            window.reloadTabAdmission(0);
        } else {
            $(".full-form-container").hide().empty();
            $("[id^=tableSection]").show();
        }
    });

    // បើកផ្ទាំងបញ្ជាក់ Dialog
    $(document).off("click", "#btnTriggerDischargeConfirm").on("click", "#btnTriggerDischargeConfirm", function(e) {
        e.preventDefault();
        var $form = $("#formProcessDischarge");
        var isValid = true;
        var missingField = "";

        $form.find("[required]").each(function() {
            if ($.trim($(this).val()) === "") {
                isValid = false;
                missingField = $(this).closest("tr").find("td:first").text().replace("*", "").trim();
                $(this).focus();
                return false;
            }
        });

        if (!isValid) {
            alert('សូមបំពេញព័ត៌មានត្រង់ចំណុច៖ "' + missingField + '" ជាមុនសិន!');
            return false;
        }

        $("#modalConfirmDischarge").dialog({
            title: "បញ្ជាក់ការចេញពីពេទ្យ",
            resizable: false,
            modal: true,
            width: 450,
            height: "auto",
            position: "center",
            closeOnEscape: true
        });
    });

    // ចុច Submit AJAX
    $(document).off("click", "#btnExecuteDischarge").on("click", "#btnExecuteDischarge", function(e) {
        e.preventDefault();

        var $btn = $(this);
        var originalBtnHtml = $btn.html();
        $btn.prop("disabled", true).text("កំពុងរក្សាទុក...");

        $.ajax({
            url: $("#formProcessDischarge").attr("action"),
            type: "POST",
            data: $("#formProcessDischarge").serialize(),
            dataType: "text",
            success: function(rawResponse) {
                try {
                    $("#modalConfirmDischarge").dialog("destroy").remove();
                } catch (err) {
                    $("#modalConfirmDischarge").hide();
                }
                $(".ui-dialog, .ui-widget-overlay").remove();

                var cleanJson = rawResponse;
                var jsonStart = rawResponse.indexOf('{');
                var jsonEnd = rawResponse.lastIndexOf('}');
                if (jsonStart !== -1 && jsonEnd !== -1) {
                    cleanJson = rawResponse.substring(jsonStart, jsonEnd + 1);
                }

                var res = {};
                try {
                    res = JSON.parse(cleanJson);
                } catch(err) {
                    console.error("JSON parse error:", rawResponse);
                }

                if (res.status === "success" || res.status == 1) {
                    if (typeof window.reloadTabAdmission === "function") {
                        window.reloadTabAdmission(1);
                    } else {
                        $("a:contains('Admission')").filter(":visible").first().trigger("click");
                    }
                } else {
                    alert(res.message || "មិនអាចដំណើរការបានទេ!");
                    $btn.prop("disabled", false).html(originalBtnHtml);
                }
            },
            error: function(xhr) {
                try {
                    $("#modalConfirmDischarge").dialog("destroy").remove();
                } catch (err) {
                    $("#modalConfirmDischarge").hide();
                }
                $(".ui-dialog, .ui-widget-overlay").remove();
                alert("កំហុសប្រព័ន្ធ (HTTP " + xhr.status + ")!");
                $btn.prop("disabled", false).html(originalBtnHtml);
            }
        });
    });
});
</script>