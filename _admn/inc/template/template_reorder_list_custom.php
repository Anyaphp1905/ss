<?php
/*
template_index_list_custom
*/
include "../inc/isLogin.php";
include "../inc/config.php";

require_once("../inc/SCDatabaseOperation.php");
require_once("../inc/model/" . $template_model_name . ".php");

$db = getDatabaseOperation();

$arr = $db->read($template_model_name, isset($template_model_where) ? $template_model_where : "", "order_index", "", "");

?>
<?php require('component/header.php'); ?>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
                <style>
                    ul.list-drag {
                        list-style: none;
                        margin: 0;
                        padding: 0;
                    }
                    
                    ul.list-drag li {
                        list-style: none;
                        margin: 0;
                        padding: 0;
                    }
                </style>

                     <div class="box-content">
                                    <table class="table table-condensed">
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
                                            }
                                        ?>
                                            <li id="item_<?=$v->id?>">
                                                <table class="table table-condensed" style="margin-bottom:0;">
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
                                                                <img src="<?php echo $image_path . $objectInArray[$realData[0]]; ?>" height="<?php echo $realData[1]; ?>" class="img-responsive">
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
                                                                <?php echo $objectInArray[$template_custom_data[$i]]; ?>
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
                                </div>
                            </div>
                            
                            <!-- content ends -->
                        </div>
                        <!--/#content.span10-->
                </div>
                <!--/fluid-row-->

               
            </div>
            <!--/.fluid-container-->

    <script type="text/javascript">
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


        $(document).ready(function () {
            $(".box-content ul").sortable({
                opacity: 0.6,
                cursor: 'move',
                update: function (event, ui) {
                    var order = $(this).sortable("serialize");

                    var formData = new FormData();
                    formData.append("action", "reorder");
                    formData.append("table", "<?php echo $template_model_name ?>");
                    formData.append("order", order);

                    $.ajax({
                        url: "../inc/SCAPIManager.php",
                        type: "POST",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false
                    }).done(function (res) {
                        console.log(res);
                    });
                }
            });
        }); // end document.ready
    </script>