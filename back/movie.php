<style>
.movie-item{
    display:flex;
    align-items:center;
    margin-bottom:3px;
    background:#eee;
    padding:2px;
    width:95%;
    margin:3px auto;
}
</style>
<button onclick="location.href='?do=add_movie'">新增電影</button>
<hr>
<div style='overflow:auto;height:440px;'>
<form action="./api/edit_movie.php" method="post">
<?php 
$movies=$Movie->all(" order by `rank`");

foreach($movies as $idx => $movie):
?>

<div class='movie-item'>
<div style="width:80px;">
    <img src="upload/<?=$movie['poster'];?>" style="width:70;height:90px;">
</div>
<div style="width:150px;">
    分級: <img src="icon/03C0<?=$movie['level'];?>.png" alt=""></div>
<div style="width:400px;flex:1">
    <div style="display:flex;">
        <div style="width:33.3%">
            片名:<?=$movie['name'];?>
        </div>
        <div style="width:33.3%">
            片長:<?php
            echo floor($movie['length']/60);
            echo ":";
            echo $movie['length']%60;
            ;?>
        </div>
        <div style="width:33.3%">
            上映時間:<?=$movie['ondate'];?>
        </div>
    </div>
    <div style="text-align:right;">
        <input type="checkbox" name="sh[]" value="<?=$movie['id'];?>" <?=($movie['sh']==1)?'checked':'';?>>顯示 
        <input type="number" name="rank[]" value="<?=$movie['rank'];?>">
        <input type="checkbox" name="del[]" value="<?=$movie['id'];?>">刪除
        <button onclick="location.href='?do=edit_movie&id=<?=$movie['id'];?>'">編輯電影</button>
    </div>
    <div>
        劇情簡介: <?=$movie['intro'];?>
    </div>
</div>
</div>
<input type="hidden" name="id[]" value="<?=$movie['id'];?>">
<?php
endforeach;
?>
<input type="submit" value="確定">
</form>
</div>
