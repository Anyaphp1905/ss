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
$keyword = isset($_REQUEST["keyword"]) ? $_REQUEST["keyword"] : '';

$offset = ($currentPage - 1) * $limit;

$totalArray = $db->read($template_model_name);

$cond = "";

if(isset($_REQUEST['id']) && $_REQUEST['id'] !="" && $template_model_name="portfolio_gallery"){
    $nid = $_REQUEST['id'];
    $cond = " portfolio_id='$nid' ";
}
if ($limit == "All") {
    $arr = $db->read($template_model_name, $cond, "order_index", "", "");
} else {
    $arr = $db->read($template_model_name, $cond, "order_index", $limit, $offset);
}



$match_at = " name LIKE '%$keyword%' ";

if($keyword !=''){
    $arr = $db->read($template_model_name, " $match_at ", "order_index", "", "");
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
      <div class="col-md-12" style="padding-bottom: 20px;">
    <form action="index.php" method="post" name="form-set-page" id="form-search">
        <input type="text" name="keyword" id="keyword" placeholder="Search" class="input">
        <button type="submit">Submit</button>
    </form>
    </div>
</div>
<div class="row">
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
     <?php if($template_model_name =="portfolio_gallery" ){ ?>
     <button class="btn btn-small btn-primary" onClick="window.location='add.php?cid=<?php echo $_REQUEST['id']; ?>'">Add New</button>
     <?php }else { ?>
     <button class="btn btn-small btn-primary" onClick="window.location='add.php'">Add New</button>
     <?php } ?>
    
    </div><br><br>
</div><!-- close row tool -->
<div class=" row"><!-- row table list -->    
   
    <div class="col-md-12" id="cms-content">
          <table class="table table-condensed" style="margin-bottom:0;">
                <thead>
                    <tr>
                                                <?php
                                                for($i = 0; $i < count($template_custom_head); $i++) {
                                                ?>
                                                
                                                <th width="<?php echo $template_custom_head_width[$i]; ?>"><?php echo $template_custom_head[$i]; ?></th>
                                                
                                                <?php
                                                }
                                                ?>
                                                
                                            </tr>
                </thead>
            </table>
            <ul class="list-drag">
                <?php
                foreach($arr as $k=>$v) { 
				     $objectInArray = (array)$v;
                    switch($v->status) {
                        case 1 : $status = "Active"; break;
                        case 2 : $status = "Inactive"; break;
						case 3 : $status = "On Process"; break;
						case 4 : $status = "Complete"; break;
						default : $status = "Pending"; break;
                    }
                ?>
                    <li id="item_<?=$v->id?>">
                        <table class="table table-condensed" style="margin-bottom:0;" >
                            <tbody>

                                <tr>
                                                            <?php
                                                            for($i = 0; $i < count($template_custom_head) - 1; $i++) {
                                                                if ($template_custom_head[$i] == "Status") {
                                                            ?>
                                                            <td class="center" width="<?php echo $template_custom_head_width[$i]; ?>">
                                                                <span class="label  <?php if($v->status == 1){ ?>label-success<?php }else{ ?>  label-danger <?php } ?>"><?php echo $status; ?></span>
                                                            </td>
                                                            <?php
                                                                } else {
                                                                    if ($template_custom_data[$i][0] == "#") {
                                                            ?>
                                                            <td width="<?php echo $template_custom_head_width[$i]; ?>">
                                                                <?php
                                                                        $data = explode("#", $template_custom_data[$i]);
                                                                        $realData = explode("@", $data[1]);
                                                                        $splitedData = explode("_id", $realData[0]);
                                                                        
                                                                        $joinResult = $db->query("SELECT " . $realData[1] . " FROM " . $splitedData[0] . " WHERE id = " . $objectInArray[$realData[0]]);
                                                                        if (count($joinResult) > 0) {
                                                                            echo $joinResult[0][$realData[1]];
                                                                        } else {
                                                                            echo "";
                                                                        }
                                                                ?>
                                                            </td>
                                                            <?php
                                                                    } else if ($template_custom_data[$i][0] == "@") {
                                                                        $data = explode("@", $template_custom_data[$i]);
                                                                        $realData = explode("#", $data[1]);
                                                            ?>
                                                            <td width="<?php echo $template_custom_head_width[$i]; ?>">
                                                                <?php if($objectInArray[$realData[0]] !="" ){ ?>
                                                                <img src="<?php echo $image_path . $objectInArray[$realData[0]]; ?>" height="<?php echo $realData[1]; ?>" width="100%" >
                                                                <?php } ?>
                                                            </td>
                                                            <?php } else if ($template_custom_data[$i][0] == "%") {
                                                                        $data = explode("%", $template_custom_data[$i]);
                                                                        $realData = explode("#", $data[1]);
                                                             ?>
                                                            <td width="<?php echo $template_custom_head_width[$i]; ?>">

                                                                <iframe width="100%" height="115" src="<?php echo $objectInArray[$realData[0]]; ?>" frameborder="0" ></iframe>
                                                            </td>
                                                            <?php            
                                                                    } else if ($template_custom_data[$i][0] == "*") {
                                                                        $data = explode("*", $template_custom_data[$i]);
                                                            ?>
                                                            <td width="<?php echo $template_custom_head_width[$i]; ?>">
                                                                <a target="_blank" href="<?php echo $image_path . $objectInArray[$data[1]]; ?>">Open PDF</a>
                                                            </td>
                                                            <?php
                                                                    } else {
                                                            ?>
                                                            <td width="<?php echo $template_custom_head_width[$i]; ?>">
                                                                <?php 
                                                        
                                                                   
                                                                echo $objectInArray[$template_custom_data[$i]]; 
                                                                
                                                                ?>
                                                            </td>
                                                            <?php            
                                                                    }
                                                                }
                                                            }
                                                            ?>
                                                            
                                                            <td class="center">
                                                                <?php
                                                                    if (isset($template_customer_action)) {
                                                                        for($j = 0; $j < count($template_customer_action); $j++) {
                                                                ?>
                                                                <a class="<?php echo $template_customer_action_btn[$j]; ?>" href="<?php echo $template_customer_action_link[$j] . "id=" . $v->id; ?>">
                                                                    <i class="<?php echo $template_customer_action_icon[$j]; ?>"></i>
                                                                    <?php echo $template_customer_action[$j]; ?>
                                                                </a>
                                                                <?php
                                                                        }
                                                                    }
                                                                ?>
                                                                <a class="btn btn-info" href="edit.php?id=<?php echo $v->id; ?>&page=<?php echo $currentPage; ?>">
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
