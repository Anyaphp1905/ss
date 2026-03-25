<?php
$template_model_name = "portfolio";
$template_view_name = "portfolio";
$template_view_title = "Portfolio";
include "../inc/template/template_add_start.php";

$db = getDatabaseOperation();


?>
<link rel="stylesheet" href="../cleditor/jquery.cleditor.css" />
<script src="../cleditor/jquery.cleditor.min.js"></script>
<div class="box-content">
  <form role="form" id="form-add-group" class="form-add-group" enctype="multipart/form-data">
    
    
    <div class="form-group">
      <label for="name_en">Name (EN)</label>
      <input type="text" class="form-control " id="name_en" name="name_en" placeholder="Name(EN)"  >
      <hr />
    </div>

    <div class="form-group">
      <label for="name_th">Name (TH)</label>
      <input type="text" class="form-control " id="name_th" name="name_th" placeholder="Name(TH)"  >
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
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/js/bootstrap-datepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/css/bootstrap-datepicker3.css"/>


<script>
    $(document).ready(function () {
    //$("#detail").cleditor();
    });
</script>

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


        function getProductCollection(id){
                
                 $.ajax({
                    url: "get_product_collection.php",
                    type: "POST",
                    data: {"id" :id },
                    success:function(fetch)
                   {
                       //alert(fetch)
                       $('#product_collection_id').html(fetch);
                      
                    }
                });
        }
    </script>