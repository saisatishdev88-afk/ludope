<?php
require_once 'header.php';
$userid = $_GET['userid'];
$sql = mysqli_query($reader_conn, "SELECT * FROM users WHERE id='" . $userid . "'");
if (isset($_GET["approve_status"])) {

    $status = $_GET["approve_status"];
    $userid = $_GET["userid"];

    if ($status != '') {

        $sqlr = "UPDATE `users` SET logout_request = '$status',logout = 'YES',device_id = '' where id='$userid'";
        mysqli_query($conn, $sqlr);
    }

    echo '<script>window.location.href="logout_requests.php"</script>';
}
$limit = 40;  // Number of entries to show in a page.
// Look for a GET variable page if not found default is 1.
if (isset($_GET["page"])) {
    $pn = $_GET["page"];
} else {
    $pn = 1;
};

$start_from = ($pn - 1) * $limit;
$i = $start_from;
?>

<!-- Content Wrapper. Contains page content -->

<div class="content-wrapper" style="min-height: 837px;">

    <!-- Content Header (Page header) -->

    <section class="content-header">

        <h1>

            Logout requests
        </h1>

        <ol class="breadcrumb">

            <li><a href="list_user.php"><i class="fa fa-dashboard"></i> Home</a></li>

            <li><a href="#">User</a></li>

            <li class="active"> Logout requests</li>

        </ol>

    </section>



    <!-- Main content -->

    <section class="content">

        <div class="row">

            <!-- right column -->

            <div class="col-md-12">

                <!-- Horizontal Form -->

                <div class="box box-info">

                    <div class="box-header with-border">
                        <?php
                        $pending = mysqli_num_rows(mysqli_query($reader_conn, "SELECT * from users where logout_request='pending'"));
                        $approved = mysqli_num_rows(mysqli_query($reader_conn, "SELECT * from users where logout_request='approved'"));
                        ?>
                        <h3 class="box-title"><a href="logout_requests.php?status=pending">Pending : <?php echo $pending; ?></a></h3>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <h3 class="box-title"><a href="logout_requests.php?status=approved">Approved : <?php echo $approved; ?></a></h3>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;


                    </div>

                    <!-- /.box-header -->

                    <!-- form start -->







                    <div class="form-horizontal">

                        <div class="box-body">






                            <div class="table-responsive">
                                <?php
                                if ($_GET['getway'] != '' && $_GET['kycid'] != '') {
                                    ?>
                                    <table id="example1" class="table table-bordered table-striped  table-hover">
                                        <?php $user = mysqli_fetch_assoc($sql); ?>
                                        <?php if ($_GET['getway'] == 'UpiId') { ?> <tr > <th>Upi Name</th> <td><?php echo $user['upi_name']; ?></td> </tr>
                                            <tr > <th>Name</th> <td><?php echo $user['name']; ?></td> </tr>
                                            <tr> <th>Pan Number</th> <td><?php echo $user['panno']; ?></td> </tr>
                                        <?php } ?>
    <!--<tr <?php if ($getwayto == 'paypal') { ?> class="btn-info" <?php } ?>> <th>Paypal</th> <td><?php echo $user['paypal']; ?></td> </tr>-->


                                    </table> <?php } else { ?>


                                    <table id="example1" class="table table-bordered table-striped  table-hover">
                                        <thead>
                                            <tr>
                                                <th>Sno</th>
                                                <th>Username</th>

                                                <th>Mobile</th>


                                                <th>Status</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($_GET['status'] == '') {
                                                $status = 'pending';
                                            } else {
                                                $status = $_GET['status'];
                                            }
                                            $kycinfo = mysqli_query($reader_conn, "SELECT * from users where logout_request='$status' order by id DESC LIMIT $start_from, $limit");
                                            ?>
                                            <?php
                                            while ($kycin = mysqli_fetch_assoc($kycinfo)) {
                                                ?>

                                                <tr>
                                                    <td><?= ++$i ?></td>
                                                    <td><?php echo $kycin['name']; ?></td>
                                                    <td><?php echo $kycin['mobile']; ?></td>





                                                    <td><?php if ($kycin['logout_request'] == 'pending') { ?>
                                                            <a class="btn btn-warning" data-toggle="modal" data-target="#myModal<?php echo $kycin['id']; ?>" role="button">Pending</a>
                                                        <?php } else if ($kycin['logout_request'] == 'approved') {
                                                            ?>
                                                            Approved&nbsp;&nbsp;&nbsp;&nbsp;


                                                            <?php
                                                        }
                                                        ?></td>


                                                </tr>

                                            <div id="myModal<?php echo $kycin['id']; ?>" class="modal fade" role="dialog">
                                                <div class="modal-dialog">

                                                    <!-- Modal content-->
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            <h4 class="modal-title">Are you sure you want to approve</h4>
                                                        </div>
                                                        <div class="modal-body">
                                                            <h4 class="modal-title">Username: <?= $kycin['name'] ?></h4>
                                                            <form method="get" action="logout_requests.php">
                                                                <input type="hidden" value="<?php echo $kycin['id']; ?>" name="userid" />
                                                                <input type="hidden" value="<?= $date1 ?>" name="date1" />
                                                                <input type="hidden" value="<?= $date2 ?>" name="date2" />
                                                                <select name="approve_status" class="form-control" readonly>
                                                                    <option value="approved">Approved</option>
                                                                </select>

                                                        </div>
                                                        <div class="modal-footer">
                                                            <input type="submit" class="btn btn-danger" value="Yes">
                                                            <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
                                                        </div>
                                                        </form>
                                                    </div>

                                                </div>
                                            </div>







                                        <?php } ?>
                                        </tbody>
                                    </table>
                                <?php } ?>
                            </div>
                        </div>
                        <!-- /.box-body -->

                    </div>


                    <!-- /.box-footer -->
                    <ul class="pagination">
                        <?php
                        $sqla = "SELECT COUNT(*) FROM users where logout_request='" . $_GET['status'] . "'";

                        $rs_result = mysqli_query($conn, $sqla);
                        $row = mysqli_fetch_row($rs_result);
                        $total_records = $row[0];

                        $total_pages = ceil($total_records / $limit);
                        $perPage = 20; // Number of items per page
                        $totalPages = ceil($total_records / $perPage); // Calculate total number of pages
                        $currentPage = isset($_GET['page']) ? $_GET['page'] : 1; // Get current page, default is 1
// Determine the range of pages to display
                        $range = 3; // Number of page links to show on each side of current page

                        $start = max(1, $currentPage - $range);
                        $end = min($totalPages, $currentPage + $range);

// Display "Previous" link if not on the first page
                        if ($currentPage > 1) {
                            echo '<li><a href="?page=' . ($currentPage - 1) . '&date1=' . $_GET['date1'] . '&date2=' . $_GET['date2'] . '&status=' . $_GET['status'] . '">Previous</a></li>';
                        }

// Display page links
                        for ($i = $start; $i <= $end; $i++) {
                            if ($i == $currentPage) {
                                echo '<li class="active"><a>' . $i . '</a></li>';
                            } else {
                                echo '<li><a href="?page=' . $i . '&date1=' . $_GET['date1'] . '&date2=' . $_GET['date2'] . '&status=' . $_GET['status'] . '">' . $i . '</a></li>';
                            }
                        }

// Display "Next" link if not on the last page
                        if ($currentPage < $totalPages) {
                            echo '<li><a href="?page=' . ($currentPage + 1) . '&date1=' . $_GET['date1'] . '&date2=' . $_GET['date2'] . '&status=' . $_GET['status'] . '">Next</a></li>';
                        }
                        ?>
                    </ul>

                </div>

                <!-- /.box -->

            </div>

            <!--/.col (right) -->

        </div>

        <!-- /.row -->

    </section>

    <!-- /.content -->

</div>

<!-- /.content-wrapper -->
<?php require_once 'footer.php'; ?>


<script>

    jQuery("#submittrns").on('click', (function (e) {
        alert();
        e.preventDefault();
        var name = $('#name').val();
        var email = $('#Email').val();
        var mobile = $('#Phone').val();
        var password = $('#password').val();
        var insert = $('#insert').val();
        var userid = $('#userid').val();

        $.ajax({
            url: "ajax.php",
            type: "POST",
            data: {name: name, email: email, mobile: mobile, insert: insert, userid: userid, password: password},
            success: function (responsedate)
            {
                alert(responsedate);

            }
        });



    }));
</script>



<script>
    function toggleReason(kid) {

        var approveStatus = document.getElementById('approveStatus' + kid);
        var reason = document.getElementById('reason' + kid);

        if (approveStatus.value === 'Rejected') {
            reason.style.display = 'block';
        } else {
            if (approveStatus.value === 'pending') {
                reason.style.display = 'block';
            } else {
                reason.style.display = 'none';
            }
        }
    }
</script>

<script>
//    $(function () {
//        $(".datepicker").datepicker({dateFormat: 'yy-mm-dd'});
//    });

    $(document).ready(function () {
        $("#dt1").datepicker({
            dateFormat: "yy-mm-dd",
            onSelect: function () {
                var dt2 = $('#dt2');
                var startDate = $(this).datepicker('getDate');
                //add 30 days to selected date
                startDate.setDate(startDate.getDate() + 180);
                var minDate = $(this).datepicker('getDate');
                var dt2Date = dt2.datepicker('getDate');
                //difference in days. 86400 seconds in day, 1000 ms in second
                var dateDiff = (dt2Date - minDate) / (86400 * 1000);

                //dt2 not set or dt1 date is greater than dt2 date
                if (dt2Date == null || dateDiff < 0) {
                    dt2.datepicker('setDate', minDate);
                }
                //dt1 date is 30 days under dt2 date
                else if (dateDiff > 30) {
//                    dt2.datepicker('setDate', startDate);
                }
                //sets dt2 maxDate to the last day of 30 days window
                dt2.datepicker('option', 'maxDate', startDate);
                //first day which can be selected in dt2 is selected date in dt1
                dt2.datepicker('option', 'minDate', minDate);
            }
        });
        $('#dt2').datepicker({
            dateFormat: "yy-mm-dd",
        });
    });
</script>

</body>
</html>

