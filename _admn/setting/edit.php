<?php
$template_model_name = "setting";
$template_view_name = "seting";
$template_view_title = "Setting";

include "../inc/template/template_edit_start.php";
?>

<div class="box-content">
  <form role="form" id="form-add-group" class="form-add-group" enctype="multipart/form-data">
    <div class="form-group">
      <label for="name_en">Title(EN)</label>
      <input type="text" class="form-control " id="name_en" name="name_en"  placeholder="Title(EN)" required="required" value="<?php echo $editObj->name_en; ?>">
      <hr />
    </div>
      <label for="name_th">Title(TH)</label>
          <input type="text" class="form-control " id="name_th" name="name_th"  placeholder="Title(TH)" required="required" value="<?php echo $editObj->name_th; ?>">
          <hr />
        </div>
    <div class="form-group">
      <label for="meta_description_en">Meta Description(EN)</label>
      <input type="text" class="form-control" id="meta_description_en" name="meta_description_en"  placeholder="Meta Description(EN)" value="<?php echo $editObj->meta_description_en; ?>">
      <hr />
    </div>
    <div class="form-group">
          <label for="meta_description_th">Meta Description(TH)</label>
          <input type="text" class="form-control" id="meta_description_th" name="meta_description_th"  placeholder="Meta Description(TH)" value="<?php echo $editObj->meta_description_th; ?>">
          <hr />
        </div>
    <div class="form-group">
      <label for="meta_keyword_en">Meta Keyword(EN)</label>
      <input type="text" class="form-control" id="meta_keyword_en" name="meta_keyword_en"  placeholder="Meta Keyword(EN)" value="<?php echo $editObj->meta_keyword_en; ?>">
      <hr />
    </div>
    <div class="form-group">
          <label for="meta_keyword_th">Meta Keyword(TH)</label>
          <input type="text" class="form-control" id="meta_keyword_th" name="meta_keyword_th"  placeholder="Meta Keyword(TH)" value="<?php echo $editObj->meta_keyword_th; ?>">
          <hr />
        </div>
    <div class="form-group">
      <label for="gg_rel_auhor">GG rel author</label>
      <input type="text" class="form-control" id="gg_rel_author" name="gg_rel_author"  placeholder="gg_rel_author" value="<?php echo $editObj->gg_rel_author; ?>">
      <hr />
    </div>
    <div class="form-group">
      <label for="og_title">OG Title</label>
      <input type="text" class="form-control" id="og_title" name="og_title"  placeholder="og_title" value="<?php echo $editObj->og_title; ?>">
      <hr />
    </div>
    <div class="form-group">
      <label for="og_image">OG Image(Size :400x400px)</label>
      <?php if($editObj->og_image !=""){?>
      <p>
      <a href="<?php echo $image_path.$editObj->og_image;?>" target="_blank">
      <img src="<?php echo $image_path.$editObj->og_image;?>" width="100" />
      </a>
      </p>
      <?php } ?>
      <input type="file" id="icon_path" name="icon_path" class="form-control">
      <hr />
    </div>
    <div class="form-group">
      <label for="og_url">OG URL</label>
      <input type="text" class="form-control" id="og_url" name="og_url"  placeholder="og_url" value="<?php echo $editObj->og_url; ?>">
      <hr />
    </div>
     <div class="form-group">
      <label for="og_site_name">OG SITE NAME</label>
      <input type="text" class="form-control" id="og_site_name" name="og_site_name"  placeholder="og_site_name" value="<?php echo $editObj->og_site_name; ?>">
      <hr />
    </div>
     <div class="form-group">
      <label for="og_url">OG TYPE</label>
      <input type="text" class="form-control" id="og_type"name="og_type"  placeholder="og_type" value="<?php echo $editObj->og_type; ?>">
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
                    name: {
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