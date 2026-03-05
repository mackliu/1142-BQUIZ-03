<?php include_once "db.php";

foreach($_POST['id'] as $key => $id){
    if(isset($_POST['del']) && in_array($id,$_POST['del'])){
        //刪除
        $Movie->del($id);
    }else{
        //更新
        $row=$Movie->find($id);
        $row['rank']=$_POST['rank'][$key];
        $row['sh']=(isset($_POST['sh']) && in_array($id,$_POST['sh']))?1:0;
        $Movie->save($row);
    }
}

to("../admin.php?do=movie");
?>