<?php
$template_model_name = "setmenu";
$template_view_name = "setmenu";
$template_view_title = "Setmenu";


include "../inc/template/template_edit_start.php";

$db = getDatabaseOperation();


?>
<link rel="stylesheet" href="../cleditor/jquery.cleditor.css" />
<script src="../cleditor/jquery.cleditor.min.js"></script>
<div class="box-content">
<form role="form" id="form-add-group" class="form-add-group" enctype="multipart/form-data">
    
   

    <div class="form-group">
      <label for="name_en">Name(EN)</label>
      <input type="text" class="form-control " id="name_en" name="name_en" placeholder="Name(EN)"  value="<?php echo stripslashes($editObj->name_en); ?>">
      <hr />
    </div>

    <div class="form-group">
      <label for="name_th">Name(TH)</label>
      <input type="text" class="form-control " id="name_th" name="name_th" placeholder="Name(TH)"  value="<?php echo stripslashes($editObj->name_th); ?>">
      <hr />
    </div>

    <div class="form-group">
      <label for="detail_en">Description(EN)</label>
      <textarea name="description_en" id="description_en" class="form-control " ><?php echo stripslashes($editObj->description_en); ?></textarea>
      <hr />
    </div>

    <div class="form-group">
      <label for="detail_th">Description(TH)</label>
      <textarea name="description_th" id="description_th" class="form-control " ><?php echo stripslashes($editObj->description_th); ?></textarea>
      <hr />
    </div>
  
   
    <div class="form-group">
      <label for="image_path">Photo(Size :800x1195px)</label>
       <?php if($editObj->image_path !=""){?>
      <p>
      <a href="<?php echo $image_path.$editObj->image_path;?>" target="_blank">
      <img src="<?php echo $image_path.$editObj->image_path;?>" width="300" />
      </a>
      </p>
      <?php } ?>
      <input type="file" id="image_path" name="image_path" class="form-control" >
      <hr />
    </div>
    
    
    
    
    <div class="form-group">
      <label for="status">Status</label>
      <label class="radio-inline">
        <input type="radio" name="status" id="status1" value="2"  <?php if($editObj->status==2){ ?> checked="checked" <?php } ?> />
       Inactive 
       </label>
      <label class="radio-inline">
        <input type="radio" name="status" id="status2" value="1"  <?php if($editObj->status==1){ ?> checked="checked" <?php } ?>  />
      Active </label>
      <hr />
    </div>
    <button class="btn btn-default" id="btn-add">Submit</button>
  </form>
</div>
<?php
include "../inc/template/template_edit_end.php";
?>
<script>
    $(document).ready(function () {
    //$("#detail").cleditor();
    });

</script>
<!-- Include Date Range Picker -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/js/bootstrap-datepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/css/bootstrap-datepicker3.css"/>

<script>
	$(document).ready(function(){
		var date_input=$('input[name="published_at"]'); //our date input has the name "date"
		date_input.datepicker({
			format: 'yyyy-mm-dd',
			todayHighlight: true,
			autoclose: true,
		})
	})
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
                    formData.append("action", "update");
                    formData.append("table", "<?php echo $template_model_name ?>");
                    formData.append("id",  <?php echo $id ?>);

                    $.ajax({
                        url: "../inc/SCAPIManager.php",
                        type: "POST",
                        data: formData,
                        success: function (msg) {
                            console.log(msg);

                            location.href = "index.php?page=<?php echo $_REQUEST['page']; ?>";
                        },
                        cache: false,
                        contentType: false,
                        processData: false
                    });
                }
            });
        }); // end document.ready
</script>