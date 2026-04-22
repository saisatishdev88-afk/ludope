<?php
require_once 'header.php';

if (isset($_POST) && $_POST['Submit'] == 'Add') {
    $created_at = date('Y-m-d H:i:s');
    $board = $_POST['board'];
    $date = $_POST['date'];
    mysqli_query($conn, "INSERT INTO `boards_data` (`board_id`,`date`,`created_at`) VALUES ('$board','$date','$created_at')");
    $pp = mysqli_insert_id();

    header('location:boards.php?msg=user_update');
}
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Add board
              <!--<small>advanced tables</small>-->
        </h1>
        <ol class="breadcrumb">
            <li><a href="boards.php"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#"> Add board</a></li>
            <li class="active">Index</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <!--<button type="button" class="btn btn-info"  name="export" id="export_to_excel" onClick="exportexcel();">Export To Excel</button>-->
                <?php if (isset($_GET) && $_GET['action'] == 'add') { ?>

                    <form action="" method="post" onSubmit="return valid()" enctype="multipart/form-data">
                        <table class="table table-responsive table-bordered">


                            <tr><td><label>Board</label></td>
                                <td>
                                    <select name="board" id="board" class="form-control">
                                        <option value="1">Quick</option>
                                        <option value="2">Classic</option>
                                        <option value="3">Rush</option>
                                    </select>
                                </td></tr>
                            <tr><td><label>Date</label></td>
                                <td>
                                    <input type="date" class="form-control" id="date" name="date" required>
                                </td></tr>

                            <tr><td><label>Time</label></td>
                                <td>
                                    <input type="time" class="form-control" id="time" name="time" required>
                                </td></tr>



                            <tr><td colspan="2">
                                    <button type="submit" name="Submit" value="Add" class="btn bg-yellow btn-block">Add</button>
                                </td></tr></table>
                    </form>






                </div>

            <?php } ?>


            <!-- /.box-body -->
        </div>
        <!-- /.box -->
</div>
<!-- /.col -->
</div>
<!-- /.row -->
</section>
<!-- /.content -->


</div>
<?php require_once 'footer.php'; ?>



</body>
</html>
