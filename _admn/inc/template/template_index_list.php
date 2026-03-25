<?php
/*
template_index_list
*/

include "../inc/isLogin.php";
include "../inc/config.php";

require_once("../inc/SCDatabaseOperation.php");
require_once("../inc/model/" . $template_model_name . ".php");

$db = getDatabaseOperation();


$limit = isset($_REQUEST["perpage"]) ? $_REQUEST["perpage"] : $page_size;
$currentPage = isset($_REQUEST["page"]) ? $_REQUEST["page"] : 1;

$offset = ($currentPage - 1) * $limit;

$totalArray = $db->read($template_model_name);



if ($limit == "All") {
    $arr = $db->read($template_model_name, "", "order_index", "", "");
} else {
    $arr = $db->read($template_model_name, "", "order_index", $limit, $offset);
}



?>

<?php require('component/header.php'); ?>
<div>
    <ul class="breadcrumb">
        <li>
            <a href="<?php echo $path; ?>index.php">Home</a>
        </li>
        <li>
            <a href="#"><?php echo $template_view_title; ?></a>
        </li>
    </ul>
</div>
<div class=" row"><!-- row tool -->
    <div class="col-md-6">
    <form action="index.php" method="get" name="form-set-page" id="form-set-page">
        <select name="perpage" id="perpage" onChange="document.getElementById('form-set-page').submit();" class="select-page">
            <option value="" selected="selected">
                <?php echo $limit; ?>
            </option>
            <option value="10">10</option>
            <option value="30">30</option>
            <option value="50">50</option>
            <option value="All">All</option>
        </select> records per page
    </form>
    </div>
     <div class="col-md-6 align-right">
     <button class="btn btn-small btn-edit" onClick="window.location='reorder.php'">Re-order</button>
     <button class="btn btn-small btn-primary" onClick="window.location='add.php'">Add New</button>
    </div>
</div><!-- close row tool -->
<div class=" row"><!-- row table list -->    
   
    <div class="col-md-12" id="cms-content">
          <table class="table table-condensed" style="margin-bottom:0;">
                <thead>
                    <tr>
                        <th width="20%">Name/Item</th>
                        <th width="10%">Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
            <ul class="list-drag">
                <?php
                foreach($arr as $k=>$v) { 
                    switch($v->status) {
                        case 1 : $status = "Active"; break;
                        case 2 : $status = "Inactive"; break;
                    }
                ?>
                    <li id="item_<?=$v->id?>">
                        <table class="table table-condensed" style="margin-bottom:0;" >
                            <tbody>

                                <tr>
                                    <td width="20%">
                                        <?php 
										if($template_model_name =="banner"){
										echo "<img src ='../../data/".stripslashes($v->image_path)."' class='img-responsive'/>"; 
										}else{
										echo stripslashes($v->name);
										}
										
										?>
                                    </td>
                                  
                                    <td class="center" width="10%">
                                        <span class="label  <?php if($v->status == 1){ ?>label-success<?php }else{ ?>  label-danger <?php } ?>"><?php echo $status; ?></span>
                                    </td>
                                    <td class="center">
                                        <?php if($template_model_name == "portfolio"){?>
                                        <a class="btn btn-success" href="gallery.php?portfolio_id=<?php echo $v->id; ?>">
                                            <i class="icon-edit icon-white"></i> Gallery
                                        </a>
                                        <?php } ?>
                                        <a class="btn btn-info" href="edit.php?id=<?php echo $v->id; ?>">
                                            <i class="icon-edit icon-white"></i> Edit
                                        </a>
                                        <a class="btn btn-danger" href="#" onclick="ConfirmDelete('<?php echo $v->id; ?>');">
                                            <i class="icon-trash icon-white"></i> Delete
                                        </a>

                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </li>
                    <?php } ?>
            </ul>
    </div><!-- closecol-md-12  -->
</div><!-- close row table list -->

<?php if ($limit != "All") echo getPagination(count($totalArray), $limit, $currentPage); ?>

<?php require('component/footer.php'); ?>
<script>
function ConfirmDelete(id) {

            if (confirm('Please confirm to delete item?')) {
                var formData = new FormData();
                formData.append("action", "delete");
                formData.append("table", "<?php echo $template_model_name ?>");
                formData.append("id", id);

                $.ajax({
                    url: "../inc/SCAPIManager.php",
                    type: "POST",
                    data: formData,
                    success: function (msg) {
                        location.href = "index.php";
                    },
                    cache: false,
                    contentType: false,
                    processData: false
                });
            }

}

</script>
