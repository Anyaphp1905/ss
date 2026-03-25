<?php
/*
template_edit_list
*/
include "../inc/isLogin.php";
include "../inc/config.php";

require_once("../inc/SCDatabaseOperation.php");
require_once("../inc/model/" . $template_model_name . ".php");

$db = getDatabaseOperation();

$id = addslashes($_REQUEST["id"]);
$arr = $db->read($template_model_name, "id = " . $id);
$editObj = $arr[0];

?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <?php include "component/license.php"; ?>
            <meta charset="<?php echo CHARSET; ?>">
            <title>
                <?php echo TITLE; ?>
            </title>
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <meta name="description" content="<?php echo $content_description; ?>">
            <meta name="author" content="<?php echo $content_author; ?>">

            <!-- The styles -->

            <?php include "bootstrap-css.php"; ?>
                <!-- The styles -->



    </head>

    <body>
        <!-- topbar starts -->
        <?php include "component/topbar.php"; ?>
            <!-- topbar ends -->
            <div class="container-fluid">
                <div class="row-fluid">

                    <!-- left menu starts -->
                    <!--/span-->
                    <?php include "component/navleft.php"; ?>
                        <!-- left menu ends -->

                        <noscript>
                            <div class="alert alert-block span10">
                                <h4 class="alert-heading">Warning!</h4>
                                <p>You need to have <a href="http://en.wikipedia.org/wiki/JavaScript" target="_blank">JavaScript</a> enabled to use this site.</p>
                            </div>
                        </noscript>

                        <div id="content" class="span10">
                            <!-- content starts -->


                            <div>
                                <ul class="breadcrumb">
                                    <li>
                                        <a href="../index.php">Home</a> <span class="divider">/</span>
                                    </li>
                                    <li>
                                        <a href="index.php"><?php echo $template_view_title ?></a><span class="divider">/</span>
                                    </li>
                                    <li>
                                        <a href="#">Edit</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="row-fluid ">
                                <div class="box span12">
                                    <div class="box-header well" data-original-title>

                                    </div>
                                    <div class="box-content">
                                        <form class="form-add-group" id="form-add-group">
                                            <fieldset>
                                                <legend><?php echo $template_view_title ?></legend>
                                                <div class="control-group">
                                                    <label class="control-label" for="name_en">Name in English</label>
                                                    <div class="controls">
                                                        <input type="text" class="span6 typeahead" id="name_en" name="name_en" value="<?php echo stripslashes($editObj->name_en); ?>">

                                                    </div>
                                                </div>

                                                <div class="control-group">
                                                    <label class="control-label" for="name_th">Name in Thai</label>
                                                    <div class="controls">
                                                        <input type="text" class="span6 typeahead" id="name_th" name="name_th" value="<?php echo stripslashes($editObj->name_th); ?>">

                                                    </div>
                                                </div>

                                                <hr/>

                                                <div class="control-group">
                                                    <label class="control-label">Status</label>
                                                    <div class="controls">
                                                        <label class="radio">
                                                            <input type="radio" name="status" id="optionsRadios1" value="1" <?php if($editObj->status==1){ ?>checked
                                                            <?php } ?> > Active
                                                        </label>
                                                        <div style="clear:both"></div>
                                                        <label class="radio">
                                                            <input type="radio" name="status" id="optionsRadios2" value="2" <?php if($editObj->status==2){ ?>checked
                                                            <?php } ?> > Inactive
                                                        </label>
                                                    </div>
                                                </div>



                                                <div class="form-actions">
                                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                                    <button type="button" onclick="history.back();" class="btn">Cancel</button>
                                                    <input name="id" type="hidden" id="id" value="<?php echo $id; ?>">
                                                </div>
                                            </fieldset>
                                        </form>

                                    </div>
                                </div>
                                <!--/span-->

                            </div>
                            <!--/row-->




                            <!-- content ends -->
                        </div>
                        <!--/#content.span10-->
                </div>
                <!--/fluid-row-->

                <hr>

                <div class="modal hide fade" id="myModal">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">×</button>
                        <h3>Settings</h3>
                    </div>
                    <div class="modal-body">
                        <p>Here settings can be configured...</p>
                    </div>
                    <div class="modal-footer">
                        <a href="#" class="btn" data-dismiss="modal">Close</a>
                        <a href="#" class="btn btn-primary">Save changes</a>
                    </div>
                </div>

                <footer>
                    <?php include "component/footer.php"; ?>
                </footer>

            </div>
            <!--/.fluid-container-->

            <!-- external javascript-->
            <?php  include "bootstrap-js.php"; ?>

                <!-- Validate plugin -->
                <script src="../js/jquery.validate.min.js"></script>

    </body>

    </html>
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