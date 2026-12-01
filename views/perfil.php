<form action="">
    <?php
    if($user['img_user'] == NULL)
    {
        $url = __DIR__ . '/../img_user/no_img_user.png';
        echo "<img src=";
    }
    else
    {
    $img = base64_encode($user['img_user']);
        echo "<img src='data:image/jpeg;base64,$img ' width='300'>";
    }
    ?>
    <label for=""></label>
    <input type="text" name="" id="">


    <label for=""></label>
    <input type="file" name="" id="">

</form>