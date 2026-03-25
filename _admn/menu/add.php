<?php
$template_model_name = "setmenu";
$template_view_name = "setmenu";
$template_view_title = "Setmenu";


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
      <label for="detail_en">Description(EN)</label>
      <textarea name="description_en" id="description_en" class="form-control " ></textarea>
      <hr />
    </div>

    <div class="form-group">
      <label for="detail_th">Description(TH)</label>
      <textarea name="description_th" id="description_th" class="form-control " ></textarea>
      <hr />
    </div>
  

   

   
    <div class="form-group">
      <label for="image_path">Photo(Size :800x1195px)</label>
      <input type="file" id="image_path" name="image_path" class="form-control" >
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

                    image_path: {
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