<?php
$adm = $admission['HospitalAdmission'];
?>
<div style="font-family: 'Khmer OS Battambang', 'Segoe UI', Tahoma, sans-serif; padding: 10px; font-size: 13px;">
    
    <!-- Header Message Panel -->
    <div style="background-color: #f7f9fa; border: 1px solid #d0d7de; border-left: 4px solid #3C69AD; border-radius: 3px; padding: 12px 15px; margin-bottom: 15px;">
        <span style="font-size: 13px; color: #333;">
            តើអ្នកពិតជាចង់លុបប័ណ្ណសម្រាកព្យាបាលនេះមែនទេ?
        </span>
    </div>

    <!-- Details Summary Table -->
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px; background: #fff; border: 1px solid #e1e4e8;">
        <tbody>
            <tr style="border-bottom: 1px solid #f0f0f0;">
                <td style="padding: 8px 12px; width: 35%; color: #555; background: #fafbfc; font-weight: bold;">លេខប័ណ្ណ (Slip No) :</td>
                <td style="padding: 8px 12px; color: #3C69AD; font-weight: bold;"><?php echo h($adm['slip_no']); ?></td>
            </tr>
            <tr style="border-bottom: 1px solid #f0f0f0;">
                <td style="padding: 8px 12px; color: #555; background: #fafbfc; font-weight: bold;">ឈ្មោះអ្នកជំងឺ :</td>
                <td style="padding: 8px 12px; color: #333; font-weight: bold;"><?php echo h($adm['patient_name']); ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 12px; color: #555; background: #fafbfc; font-weight: bold;">កាលបរិច្ឆេទចូល :</td>
                <td style="padding: 8px 12px; color: #666;"><?php echo !empty($adm['admission_datetime']) ? h($adm['admission_datetime']) : '---'; ?></td>
            </tr>
        </tbody>
    </table>

    <div style="color: #777; font-size: 11px; margin-bottom: 15px; font-style: italic;">
        * សម្គាល់៖ ទិន្នន័យដែលបានលុបនឹងមិនអាចត្រឡប់មកវិញបានឡើយ។
    </div>

    <!-- Action Buttons -->
    <div style="text-align: right; border-top: 1px solid #e1e4e8; padding-top: 12px;">
        <button type="button" class="btn" style="padding: 6px 14px; margin-right: 8px; cursor: pointer; background: #fff; border: 1px solid #ccc; border-radius: 3px;" onclick="$('#dialog9').dialog('close');">
            <img src="<?php echo $this->webroot; ?>img/button/cross.png" style="vertical-align: middle; margin-right: 3px;" /> បោះបង់
        </button>
        <button type="button" class="btn" id="btnConfirmDeleteAdmission" style="background: #3C69AD; color: #fff; font-weight: bold; padding: 6px 16px; border: 1px solid #2f548a; border-radius: 3px; cursor: pointer;">
            <img src="<?php echo $this->webroot; ?>img/button/delete.png" style="vertical-align: middle; width: 14px; height: 14px; margin-right: 3px;" /> យល់ព្រមលុប
        </button>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    $('#btnConfirmDeleteAdmission').click(function() {
        var $btn = $(this);
        $btn.prop('disabled', true).text('កំពុងដំណើរការ...');

        // Function សម្រាប់បិទ Dialog ឱ្យចំគោលដៅ ១០០%
        function closeCurrentPopup() {
            // ១. រកមើល dialog container ណាដែលនៅកៀកប៊ូតុងនេះជាងគេ
            var $closestDialog = $btn.closest('.ui-dialog-content');
            if ($closestDialog.length) {
                $closestDialog.dialog('close');
            } else if ($('#dialog9').length && $('#dialog9').hasClass('ui-dialog-content')) {
                $('#dialog9').dialog('close');
            } else if ($('#dialog').length && $('#dialog').hasClass('ui-dialog-content')) {
                $('#dialog').dialog('close');
            } else {
                // ប្រសិនបើជា generic modal
                $('.ui-dialog-content:visible').dialog('close');
            }
        }

        $.ajax({
            url: '<?php echo $this->webroot; ?>patient_ipds/deleteAdmission/<?php echo $adm["id"]; ?>',
            type: 'POST',
            data: { id: '<?php echo $adm["id"]; ?>' },
            dataType: 'json',
            success: function(response) {
                // បិទ Dialog ភ្លាមៗពេលលុបរួច
                closeCurrentPopup();

                // ពិនិត្យមើលលទ្ធផលជោគជ័យ
                if (response && (response.status == 'success' || response.status == 1)) {
                    
                    // ១. ចុចប៊ូតុង Reload (រង្វង់ Reload ពណ៌ខៀវ) នៅលើ Tab Admission ផ្ទាល់
                    if ($('#reloadTabAdmission').length) {
                        $('#reloadTabAdmission').click();
                    } else if ($('[onclick*="reloadTabAdmission"]').length) {
                        $('[onclick*="reloadTabAdmission"]').first().click();
                    } else if (typeof reloadTabAdmission === 'function') {
                        reloadTabAdmission();
                    } 
                    // ២. ឬ Trigger click លើប៊ូតុង Refresh ក្បែរ Admission (រូបសញ្ញា Reload ក្នុងរូប)
                    else if ($('a:contains("Reload"), button:contains("Reload")').length) {
                        $('a:contains("Reload"), button:contains("Reload")').filter(':visible').first().click();
                    }
                    // ៣. បើគ្មានទៀតទេ គឺ click active tab
                    else if ($('.ui-tabs .ui-tabs-nav .ui-state-active a').length) {
                        $('.ui-tabs .ui-tabs-nav .ui-state-active a').trigger('click');
                    }

                } else {
                    alert((response && response.message) ? response.message : 'មិនអាចលុបបានទេ សូមព្យាយាមម្តងទៀត!');
                }
            },
            error: function(xhr, status, error) {
                // ទោះជា error ក៏បិទ popup ឬបង្ហាញ error ច្បាស់ៗ
                console.log("Status: " + status);
                console.log("Response: " + xhr.responseText);

                // បើ response ពិតជា success JSON តែ parse ខុសដោយសារ space
                try {
                    var res = JSON.parse(xhr.responseText);
                    if (res.status == 'success') {
                        closeCurrentPopup();
                        if ($('[onclick*="reloadTabAdmission"]').length) {
                            $('[onclick*="reloadTabAdmission"]').first().click();
                        }
                        return;
                    }
                } catch(e) {}

                alert('កំហុសប្រព័ន្ធ: ' + (xhr.responseText ? 'សូមពិនិត្យ Network Tab' : 'មិនអាចភ្ជាប់ទៅ Server បានទេ'));
                $btn.prop('disabled', false).html('<img src="<?php echo $this->webroot; ?>img/button/delete.png" style="vertical-align: middle; width: 14px; height: 14px; margin-right: 3px;" /> យល់ព្រមលុប');
            }
        });
    });
});
</script>