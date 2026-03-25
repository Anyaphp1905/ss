<?php
$template_model_name = "tempfile";
$template_view_name = "tempfile";
$template_view_title = "Upload File";

include "../inc/template/template_edit_start.php";

?>

<div class="box-content">
  <form role="form" id="form-add-group" class="form-add-group" enctype="multipart/form-data">
    
    <div class="form-group">
      <label for="name">Name</label>
      <input type="text" class="form-control " id="name" name="name" placeholder="Name"  value="<?php echo stripslashes($editObj->name); ?>">
      <hr />
    </div>

    
    <div class="form-group">
      <label for="image_path">File</label>
       <?php if($editObj->image_path !=""){?>
      <p>
      <a href="<?php echo $image_path.$editObj->image_path;?>" target="_blank">
      <img src="<?php echo $image_path.$editObj->image_path;?>" width="300" />
      <br>
      <?php echo $image_path.$editObj->image_path;?>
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

<script type="text/javascript">
        $(document).ready(function () {

            $('#form-add-group').validate({
                rules: {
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
                    formData.append("action", "update");
                    formData.append("table", "<?php echo $template_model_name ?>");
                    formData.append("id",  <?php echo $id ?>);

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