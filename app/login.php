<!DOCTYPE html>
<html>
    <body>
        <?php if ( isset($_GET['err']) && !empty($_GET['err']) ){
         echo $_GET['err'];   
        }
        ?>
        <form method='POST' action='controleur1.php'>
            <input name='login'type='text'>
            <input type='password' name='password'>
        <button>OK</button>
    </form>
</body>
</html>
