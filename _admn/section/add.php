<?php
require_once("../inc/model/section.php");
$template_model_name = "section";
$template_view_name = "section";
$template_view_title = "Web Content";

include "../inc/template/template_add_start.php";

$db = getDatabaseOperation();


?>
<link rel="stylesheet" href="../cleditor/jquery.cleditor.css" />
<script src="../cleditor/jquery.cleditor.min.js"></script>
<div class="box-content">
  <form role="form" id="form-add-group" class="form-add-group" enctype="multipart/form-data">
   

   <!-- Name -->
    <div class="form-group">
      <label for="name_en">Name (EN)</label>
      <input type="text" class="form-control " id="name_en" name="name_en" placeholder="Name (EN)"  >
      <hr />
    </div>

    <div class="form-group">
      <label for="name_th">Name (TH)</label>
      <input type="text" class="form-control " id="name_th" name="name_th" placeholder="Name (TH)"  >
      <hr />
    </div>

   
    <!-- Detail -->
    <div class="form-group">
      <label for="detail_en">Detail (EN)</label>
      <textarea name="detail_en" id="detail_en" class="form-control " ></textarea>
      <hr />
    </div>
    
    <div class="form-group">
      <label for="detail_th">Detail (TH)</label>
      <textarea name="detail_th" id="detail_th" class="form-control " ></textarea>
      <hr />
    </div>
   
    
   
    <div class="form-group">
      <label for="status">Status</label>
      <label class="radio-inline">
        <input type="radio" name="status" id="status1" value="2">
        Inactive </label>
      <label class="radio-inline">
        <input type="radio" name="status" id="status2" value="1" checked="checked">
        Active </label>
      <hr />
    </div>
    <button class="btn btn-default" id="btn-add">Submit</button>
  </form>
</div>
<?php include "../inc/template/template_add_end.php"; ?>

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

                    detail_en: {
                        required: true
                    },
					
                    detail_th: {
                        required: true
                    }
					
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
                            console.log(msg);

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