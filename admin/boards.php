<?php
require_once 'header.php';

//$sql_no = mysqli_query($reader_conn, "SELECT * from boards");
//$user = mysqli_fetch_array($sql_no);
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Boards
             <!--<small>advanced tables</small>-->
        </h1>
        <ol class="breadcrumb">
            <li><a href="boards.php"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Boards</a></li>
            <li class="active">Index</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <!-- Info boxes -->




        <div class="box-body">
            <div class="table-responsive">
                <a href="add_tournament.php?action=add"><button class="btn btn-primary" style="float: right;">Add</button></a>
                <table id="example1" class="table table-bordered   table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Board type</th>
                            <th>Entry fee</th>
                            <th> Prize money</th>
                            <th>Grace time in mins</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $touserinfo = mysqli_query($reader_conn, "SELECT * from boards");

                        while ($user = mysqli_fetch_assoc($touserinfo)) {
                            ?>

                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?php echo $user['board_type']; ?></td>
                                <td><?php echo $user['entry_fee']; ?></td>
                                <td><?php echo $user['prize_money']; ?></td>
                                <td><?php echo $user['grace_time']; ?></td>


                                <td><a href><button class="btn btn-danger">Edit</button></a>

                                </td>




                            </tr>
                        <?php }
                        ?>
                    </tbody>



                </table>

            </div>



        </div>

    </section>
    <!-- /.content -->


</div>
<?php require_once 'footer.php'; ?>




</body>
</html>
