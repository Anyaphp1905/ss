<?php
/*
SCAPIManager

API for web.
*/
include "config.php";

require_once("model/setting.php");
require_once("model/user.php");
require_once("model/permission.php");
require_once("model/section.php");
require_once("model/portfolio.php");
require_once("model/portfolio_gallery.php");
require_once("model/client.php");
require_once("model/setmenu.php");
require_once("model/transaction_log.php");
require_once("SCDatabaseOperation.php");
require_once("pagination.php");
require_once("class.upload.php");
require 'PHPMailerAutoload.php';

$action = $_POST["action"];

function create($table) {
    $db = getDatabaseOperation();
    
    $array = array();
    
    if (class_exists($table)) {
        $obj = new $table;
        
        $obj->order_index = -1;
        $obj->created_at = date("Y-m-d H:i:s");
        $obj->updated_at = date("Y-m-d H:i:s");
        
         
        if ($table == "user") {
            include "config.php";
            
            $obj->username = trim(strtolower($_POST["username"]));
            $obj->password = md5(trim($_POST["password"]) . $hash);
            $obj->email = $_POST["email"];
            $obj->status = $_POST["status"];
        }
		

	    /* SECTION */
		
        if ($table == "section") {
          $obj->name_en = $_POST["name_en"];
          $obj->name_th = $_POST["name_th"];
          $obj->detail_en = $_POST["detail_en"];
          $obj->detail_th = $_POST["detail_th"];
          $obj->status = $_POST["status"];
        }

        /* PORTFOLIO */
		
        if ($table == "portfolio") {
            $obj->name_en = $_POST["name_en"];
            $obj->name_th = $_POST["name_th"];
            $obj->status = $_POST["status"];
        }

        /* PORTFOLIO GALLERY */
		
        if ($table == "portfolio_gallery") {
            $obj->portfolio_id = $_POST["portfolio_id"];
            $obj->image_path = saveImage("image_path", "portfolio_gallery", 1500, 1000, "");
            $obj->name_en = $_POST["name_en"];
            $obj->name_th = $_POST["name_th"];
            $obj->status = $_POST["status"];
        }


        /* CLIENT */
		
        if ($table == "client") {
            $obj->image_path = saveImage("image_path", "client", 190, 190, "");
            $obj->name_en = $_POST["name_en"];
            $obj->name_th = $_POST["name_th"];
            $obj->status = $_POST["status"];
          }


        /* SETMENU */
		
        if ($table == "setmenu") {
            $obj->image_path = saveImage("image_path", "setmenu", 800, 1195, "");
            $obj->name_en = $_POST["name_en"];
            $obj->name_th = $_POST["name_th"];
            $obj->description_en = $_POST["description_en"];
            $obj->description_th = $_POST["description_th"];
            $obj->status = $_POST["status"];
          }  




        $result = $db->create($obj, array("id"));
        if ($result) {
            makeLog("create", $table, $result);
            
            if ($table == "user") {
                $isSuccess = true;
                
                for($i = 1; $i <= 5; $i++) {
                    $permission = new tb_permission();
                    $permission->order_index = 0;
                    $permission->created_at = date("Y-m-d H:i:s");
                    $permission->updated_at = date("Y-m-d H:i:s");
                    $permission->user_id = $result;
                    $permission->rule = $i;
                    $permission->status = 2;
                    
                    foreach($_POST["user_permission"] as $k=>$v) {
                        if ($v == $i) {
                            $permission->status = 1;
                            break;
                        }
                    }
                    
                    $result_permission = $db->create($permission, array("id"));
                    if ($result_permission) {
                        makeLog("create", "tb_permission", $result_permission);
                    } else {
                        $isSuccess = false;
                        break;
                    }
                }
                
                if ($isSuccess) {
                    $array["result"] = "success";
                    $array["message"] = "create " . $table . " with id " . $result;
                } else {
                    $array["result"] = "fail";
                    $array["message"] = "can not create tb_permission";
                }
            } else {
                $array["result"] = "success";
                $array["message"] = "create " . $table . " with id " . $result;
            }
        } else {
            $array["result"] = "fail";
            $array["message"] = "can not create " . $table;
        }
        
    } else {
        $array["result"] = "fail";
        $array["message"] = $table . " is not exists";
    }
                              
    echo json_encode($array);
}

function read($table) {
    //not use now.
}

function update($table) {
    $db = getDatabaseOperation();
    
    $array = array();
    
    if (class_exists($table)) {
        $obj = new $table;
        $ignoredArray = array();
        
        $obj->id = $_POST["id"];
        $obj->updated_at = date("Y-m-d H:i:s");
        array_push($ignoredArray, "id", "order_index", "created_at");
        
        $resultOld = $db->read($table, "id=" . $obj->id);
        if(count($resultOld) > 0) {
            $objOld = $resultOld[0];
        }
        
       
        
        if ($table == "setting") {
            $obj->name_en = $_POST["name_en"];
            $obj->name_th = $_POST["name_th"];
            $obj->meta_keyword_en = $_POST["meta_keyword_en"];
            $obj->meta_keyword_th = $_POST["meta_keyword_th"];
            $obj->meta_description_en = $_POST["meta_description_en"];
            $obj->meta_description_th = $_POST["meta_description_th"];
            $obj->gg_rel_author = $_POST["gg_rel_author"];
            $obj->og_title = $_POST["og_title"];
            $obj->og_image = saveImage("og_image", "setting", 800, 600, $objOld->og_image);
            if ($obj->og_image == "") array_push($ignoredArray, "og_image");
            $obj->og_url = $_POST["og_url"];
            $obj->og_site_name = $_POST["og_site_name"];
            $obj->og_type = $_POST["og_type"];
        }

		

        /* SECTION */

            if ($table == "section") {
                $obj->name_en = $_POST["name_en"];
                $obj->name_th = $_POST["name_th"];
                $obj->detail_en = $_POST["detail_en"];
                $obj->detail_th = $_POST["detail_th"];
                $obj->status = $_POST["status"];
        }
  
          

        /* PORTFOLIO */
		
        if ($table == "portfolio") {
            $obj->name_en = $_POST["name_en"];
            $obj->name_th = $_POST["name_th"];
            $obj->status = $_POST["status"];
        }

        /* PORTFOLIO GALLERY */
		
        if ($table == "portfolio_gallery") {
            $obj->portfolio_id = $_POST["portfolio_id"];
            $obj->image_path = saveImage("image_path", "portfolio_gallery", 1500, 1000, $objOld->image_path);
            if($obj->image_path =="")  array_push($ignoredArray, "image_path");
            $obj->name_en = $_POST["name_en"];
            $obj->name_th = $_POST["name_th"];
            $obj->status = $_POST["status"];
        }


        /* CLIENT */
		
        if ($table == "client") {
            $obj->image_path = saveImage("image_path", "client", 190, 190, $objOld->image_path);
            if($obj->image_path =="")  array_push($ignoredArray, "image_path");
            $obj->name_en = $_POST["name_en"];
            $obj->name_th = $_POST["name_th"];
            $obj->description_en = $_POST["description_en"];
            $obj->description_th = $_POST["description_th"];
            $obj->status = $_POST["status"];
          }

        
        /* SETMENU */
		
        if ($table == "setmenu") {
            $obj->image_path = saveImage("image_path", "setmenu", 800, 1195, $objOld->image_path);
            if($obj->image_path =="")  array_push($ignoredArray, "image_path");
            $obj->name_en = $_POST["name_en"];
            $obj->name_th = $_POST["name_th"];
            $obj->description_en = $_POST["description_en"];
            $obj->description_th = $_POST["description_th"];
            $obj->status = $_POST["status"];
          }  


        

          if ($table == "user") {
            if (isset($_POST["password"])) { //change password
                include "config.php";
                
                $db = getDatabaseOperation();
                
                $strSQL = "SELECT * FROM " . $table . " WHERE username='" . $_SESSION["s_user_username"] . "' AND password='" . md5(trim($_POST["old_password"]) . $hash) . "'";
                
                $arr = $db->query($strSQL);
                
                if (count($arr) > 0) {
                    $obj = $objOld;
                    $obj->password = md5(trim($_POST["password"]) . $hash);
                } else {
                    $array["result"] = "fail";
                    $array["message"] = "Invalid old password";
                    
                    die(json_encode($array));
                }
            } else { //change permission
                array_push($ignoredArray, "username", "password", "email");
                $obj->status = $_POST["status"];
            }
        }
        
        $result = $db->update($obj, $ignoredArray);
        if ($result) {
            makeLog("update", $table, $result);
            
          if ($table == "tb_user" && !isset($_POST["password"])) {
                $isSuccess = true;
                
                $permission_array = $db->read("tb_permission", "user_id=" . $obj->id);
                foreach($permission_array as $k=>$v) {
                    $v->status = 2;
                    
                    foreach($_POST["user_permission"] as $k2=>$v2) {
                        if ($v->rule == $v2) {
                            $v->status = 1;
                            break;
                        }
                    }
                    
                    $result_permission = $db->update($v);
                    if ($result_permission) {
                        makeLog("update", "tb_permission", $result_permission);
                    } else {
                        $isSuccess = false;
                        break;
                    }
                }
                
                if ($isSuccess) {
                    $array["result"] = "success";
                    $array["message"] = "update " . $table . " with id " . $result;
                } else {
                    $array["result"] = "fail";
                    $array["message"] = "can not update tb_permission";
                }
            } else {
                $array["result"] = "success";
                $array["message"] = "update " . $table . " with id " . $result;
            }
            
        } else {
            $array["result"] = "fail";
            $array["message"] = "can not update " . $table;
        }
        
    } else {
        $array["result"] = "fail";
        $array["message"] = $table . " is not exists";
    }
	
	
                              
    echo json_encode($array);
}

function reorder($table) {
    $db = getDatabaseOperation();
    
    $array = array();

    if (class_exists($table)) {
        $itemArray = explode("&", $_POST['order']);
        
        $order = 0;
        foreach($itemArray as $value) {
            $item = explode("=", $value);
            
            $strSQL = "UPDATE " . $table . " SET order_index = ".$order." WHERE id = ".$item[1];
            $db->exec($strSQL);

            $order++;
        }
        
        $array["result"] = "succes";
        $array["message"] = "reorder " . $table;
        
    } else {
        $array["result"] = "fail";
        $array["message"] = $table . " is not exists";
    }
                              
    echo json_encode($array);
}

function delete($table) {
    $db = getDatabaseOperation();
    
    $array = array();
    
    if (class_exists($table)) {
        $obj = new $table;
        
        $obj->id = $_POST["id"];
        
		if ($table == "portfolio") {
            $resultOld0 = $db->read("portfolio_gallery", "portfolio_id=" . $obj->id);
            if(count($resultOld0) > 0) {
                $objOld0 = $resultOld0[0]; 
                        unlink("../../data/" . $objOld0->image_path);
            }

            $resultOld = $db->read($table, "id=" . $obj->id);
            if(count($resultOld) > 0) {
                $objOld = $resultOld[0]; 
				        unlink("../../data/" . $objOld->image_path);
            }
        }


        if ($table == "portfolio_gallery") {
            $resultOld = $db->read($table, "id=" . $obj->id);
            if(count($resultOld) > 0) {
                $objOld = $resultOld[0]; 
                unlink("../../data/" . $objOld->image_path);
            }
        }

        if ($table == "client") {
            $resultOld = $db->read($table, "id=" . $obj->id);
            if(count($resultOld) > 0) {
                $objOld = $resultOld[0]; 
                unlink("../../data/" . $objOld->image_path);
            }
        }


        if ($table == "setmenu") {
            $resultOld = $db->read($table, "id=" . $obj->id);
            if(count($resultOld) > 0) {
                $objOld = $resultOld[0]; 
                unlink("../../data/" . $objOld->image_path);
            }
        }


        $result = $db->delete($obj);
        if ($result) {
            makeLog("delete", $table, $result);
            
            if ($table == "user") {
                $isSuccess = true;
                $permission_array = $db->read("permission", "user_id=" . $obj->id);
                foreach($permission_array as $k=>$v) {
                    $resultForDelete = $db->delete($v);
                    
                    if ($resultForDelete) {
                        makeLog("delete", "permission", $resultForDelete);
                    } else {
                        $isSuccess = false;
                        break;
                    }
                }
                
                if ($isSuccess) {
                    $array["result"] = "success";
                    $array["message"] = "delete " . $table . " with id " . $result;
                } else {
                    $array["result"] = "fail";
                    $array["message"] = "can not delete tb_permission";
                }
            }
        } else {
            $array["result"] = "fail";
            $array["message"] = "can not delete " . $table;
        }
        
    } else {
        $array["result"] = "fail";
        $array["message"] = $table . " is not exists";
    }
                              
    echo json_encode($array);
}



function makeLog($action, $table, $idForLog) {
    $db = getDatabaseOperation();
    
    $newLog = new transaction_log();
    
    $newLog->order_index = 0;
    $newLog->created_at = date("Y-m-d H:i:s");
    $newLog->updated_at = date("Y-m-d H:i:s");
    $newLog->section = $table;
    $newLog->detail = $action . " id " . $idForLog . " by " . $_SESSION["s_user_username"];
    $newLog->ip = $_SERVER['REMOTE_ADDR'];
    
    $db->create($newLog, array("id"));
}

function saveImage($name, $folder, $w, $h, $oldName) {
    if(!empty($_FILES[$name]["tmp_name"])) {
		
		$file_ext = explode('.',$_FILES[$name]["tmp_name"]);
		$file_ext_count=count($file_ext);
		$cnt=$file_ext_count-1;
		$file_extension= $file_ext[$cnt];


        
        $p = "../../data/" . $folder . "/";
        //echo "../../data/" . $oldName;
        if($oldName != "") unlink("../../data/" . $oldName);
		
        $handle = new Upload($_FILES[$name]);
		
        if ($handle->uploaded) {
            $handle->file_new_name_body    = date("ymdHis") . "_" . $name;
			if($file_extension != "svg"){
                if($w !=0){
                $handle->image_resize          = true;
                $handle->image_ratio_fill      = true;
                $handle->image_x               = $w;
                $handle->image_y               = $h;
                //$handle->image_background_color = '#000000';
                }
			}
            $handle->Process($p);
            if ($handle->processed) {
                $upload_path = $handle->file_dst_name;
                $handle->Clean();
                
                return $folder . "/" . $upload_path;
            }
        }    
    }
    
    return "";
}

function savePDF($name, $folder, $oldName) {
    if(!empty($_FILES[$name]["tmp_name"])) {
        
        $p = "../../data/" . $folder . "/";
        //echo "../../data/" . $oldName;
        if($oldName != "") unlink("../../data/" . $oldName);
        $handle = new Upload($_FILES[$name]);
        
        if ($handle->uploaded) {
            $handle->file_new_name_body    = date("ymdHis") . "_" . $name;
            $handle->Process($p);
            if ($handle->processed) {
                $upload_path = $handle->file_dst_name;
                $handle->Clean();
                
                return $folder . "/" . $upload_path;
            }
        }    
    }
    
    return "";
}


function sendMail($subject,$email,$name,$message)
{
	//Create a new PHPMailer instance
$mail = new PHPMailer;
//Tell PHPMailer to use SMTP
$mail->isSMTP();

//Enable SMTP debugging
// 0 = off (for production use)
// 1 = client messages
// 2 = client and server messages
$mail->SMTPDebug = 0;

//Ask for HTML-friendly debug output
$mail->Debugoutput = 'html';

//Set the hostname of the mail server
$mail->Host = 'smtp.gmail.com';
// use
// $mail->Host = gethostbyname('smtp.gmail.com');
// if your network does not support SMTP over IPv6

//Set the SMTP port number - 587 for authenticated TLS, a.k.a. RFC4409 SMTP submission
$mail->Port = 587;

//Set the encryption system to use - ssl (deprecated) or tls
$mail->SMTPSecure = 'tls';

//Whether to use SMTP authentication
$mail->SMTPAuth = true;

//Username to use for SMTP authentication - use full email address for gmail
$mail->Username = "bsacthailand.dev@gmail.com";

//Password to use for SMTP authentication
$mail->Password = "Dev@2016";

//Set who the message is to be sent from
$mail->setFrom('bsacthailand.dev@gmail.com', 'BSAC Thailand');

//Set an alternative reply-to address
//$mail->addReplyTo('replyto@example.com', 'First Last');

//Set who the message is to be sent to
$mail->addAddress($email, $name);

//Set the subject line
$mail->Subject = $subject;

//Read an HTML message body from an external file, convert referenced images to embedded,
//convert HTML into a basic plain-text alternative body
$mail->msgHTML($message);
//Replace the plain text body with one created manually
$mail->AltBody = 'This is a plain-text message body';


//send the message, check for errors
if (!$mail->send()) {
    echo "Mailer Error: " . $mail->ErrorInfo;
} else {
    echo "Message sent!";
}
}



function getYoutubeDuration($youtube_url) {
    $youtube_url_splited = explode("watch?v=", $youtube_url);
    if (count($youtube_url_splited) > 1) {
        $youtube_data = file_get_contents("https://www.googleapis.com/youtube/v3/videos?id=" . $youtube_url_splited[1] . "&part=contentDetails&key=AIzaSyBnCc_pOY1gODAgHKjIWDCJS5-05SCzUnA");
        $youtube_data = json_decode($youtube_data, true);
    
        return $youtube_data["items"][0]["contentDetails"]["duration"];
    } else {
        return "";
    }   
}

switch ($action) {    
    case "create":
        create($_POST["table"]);
        break;
    case "read": //not use now.
        read($_POST["table"]);
        break;
    case "update":
        update($_POST["table"]);
        break;
    case "delete":
        delete($_POST["table"]);
        break;
    case "reorder":
        reorder($_POST["table"]);
        break;
	case "changepwd":
        changepwd($_POST["table"]);
        break;		
    default:
        //Maybe do something
}
?>