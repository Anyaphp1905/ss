<?php
include "../inc/model/portfolio.php";


$template_model_name = "portfolio_gallery";
$template_view_name = "portfolio_gallery";
$template_view_title = "Portfolio Gallery";


include "../inc/template/template_add_start.php";

$db = getDatabaseOperation();
$news_array = $db->read("portfolio", "", "order_index", "", "");

$cid  = 0;
if(isset($_REQUEST['cid'])){

$cid = $_REQUEST['cid'];
}
?>
<div class="box-content">
  <form role="form" id="form-add-group" class="form-add-group" enctype="multipart/form-data">
    
  <div class="form-group">
      <label for="portfolio_id">Portfolio</label><br />
      <select name="portfolio_id" id="portfolio_id" class="form-control ">
            <option value="">-- select--</option>
            <?php
            foreach($news_array as $k=>$v) {
            ?>
            <option value="<?php echo $v->id; ?>"  <?php if($cid == $v->id){ ?> selected="selected" <?php } ?>><?php echo $v->name_en; ?></option>
            
            <?php
            }
            ?>
        </select>
      <hr />
    </div>

    <div class="form-group">
      <label for="name_en">Name(EN)</label>
      <input type="text" class="form-control " id="name_en" name="name_en" placeholder="Name(EN)"  >
      <hr />
    </div>

    <div class="form-group">
      <label for="name_th">Name(TH)</label>
      <input type="text" class="form-control " id="name_th" name="name_th" placeholder="Name(TH)"  >
      <hr />
    </div>

    

   
    <div class="form-group">
      <label for="image_path">Photo(Size :1500x1000px)</label>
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
                  portfolio_id: {
                        required: true
                    },

                    

                    image_path: {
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
                    
                            location.href = "index.php?id=<?php echo $cid; ?>&";
                        },
                        cache: false,
                        contentType: false,
                        processData: false
                    });
                }
            });
        }); // end document.ready


        
    </script>