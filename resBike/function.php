<?php
define('MB', 1048576);

function filterreq($request){
    return htmlspecialchars(strip_tags($_POST[$request]));
}

function uploadimag($imagereq) {
    global $messagerror;

    if (isset($_FILES[$imagereq]) && !empty($_FILES[$imagereq]['name'])) {
        $imagename  = rand(1, 1000000) . $_FILES[$imagereq]['name'];
        $imagetemp  = $_FILES[$imagereq]['tmp_name'];
        $imagesize  = $_FILES[$imagereq]['size'];
        $allowext   = array("jpg", "png", "jpeg");
        $strtoarray = explode('.', $imagename);
        $ext        = strtolower(end($strtoarray));

        if (!in_array($ext, $allowext)) {
            $messagerror[] = 'ext';
        }

        if ($imagesize > 10 * MB) {
            $messagerror[] = 'size';
        }

        if (empty($messagerror)) {
            move_uploaded_file($imagetemp, "../imageUpload/" . $imagename);
            return $imagename;
        } else {
            return 'fail';
        }
    } else {
        return 'no_file_uploaded';
    }
}

// function uploadimag($imagereq){
//  global $messagerror ; 

//     $imagename     = rand(1 ,1000000) .$_FILES[$imagereq]['name'];
//     $imagetemp    =  $_FILES[$imagereq]['tmp_name'];
//     $imagesize    =  $_FILES[$imagereq]['size'];
//     $allowext     =  array("jpg", "png", "jpeg");
//     $strtoarray   =  explode('.', $imagename);
//     $ext          =  end($strtoarray);
//     $ext          =  strtolower($ext); 

//     if(!empty($imagename) && !in_array($ext, $allowext)){
//         $messagerror[] = 'ext';

//     } 
//     if($imagesize > 10 * MB) {
//         $messagerror[] = 'size';
//     }
//     if(empty($messagerror)){
//         move_uploaded_file($imagetemp, "../imageUpload/".$imagename );
//         return $imagename ; 
//     }else{
//       return 'fail' ; 
//     }
// }


function deletfile($dir, $imagename){
    if(file_exists($dir."/".$imagename)){
        unlink($dir."/".$imagename);
    }else{ 
        print_r($imagename);
        echo ' file not exist' ;
    }
}

?>