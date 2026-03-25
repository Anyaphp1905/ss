<?php
/*
template_add_list
*/
include "../inc/isLogin.php";
include "../inc/config.php";

require_once("../inc/SCDatabaseOperation.php");

?>
 <?php require('component/header.php'); ?>
 <div>
    <ul class="breadcrumb">
        <li>
            <a href="<?php echo $path; ?>index.php">Home</a>
        </li>
        <li>
            <a href="#">Dashboard</a>
        </li>
    </ul>
</div>

<?php require('component/footer.php'); ?>
    <script type="text/javascript">
        $(document).ready(function () {

            $('#form-add-group').validate({
                rules: {
                    name_en: {
                        required: true
                    },

                    name_th: {
                        required: true
                    },
                },
                highlight: function (element) {
                    $(element).closest('.control-group').removeClass('success').addClass('error');
                },
                success: function (element) {
                    element
                        .text('OK!').addClass('valid')
                        .closest('.control-group').removeClass('error').addClass('success');
                },
                submitHandler: function (form) {
                    var formData = new FormData(form);
                    formData.append("action", "create");
                    formData.append("table", "<?php echo $template_model_name ?>");

                    $.ajax({
                        url: "../inc/SCAPIManager.php",
                        type: "POST",
                        data: formData,
                        success: function (msg) {
                            //console.log(msg);
                            location.href = "index.php";
                        },
                        cache: false,
                        contentType: false,
                        processData: false
                    });
                }
            });
        }); // end document.ready
    </script>