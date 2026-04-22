<?php
require_once 'header.php';
$userid = $_GET['kycid'];
$getwayto = $_GET['getway'];
$sql = mysqli_query($reader_conn, "SELECT * FROM kyc WHERE user_id='" . $userid . "'");
if (isset($_GET["approve_status"])) {

    $status = $_GET["approve_status"];
    $reason = $_GET["reason"];
    $userid = $_GET["kid"];

    if ($status != '') {

        $sqlr = "UPDATE `kyc` SET status = '$status',reason = '$reason' where kid='$userid'";
        mysqli_query($conn, $sqlr);
    }

    echo '<script>window.location.href="kyc.php"</script>';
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

            KYC
        </h1>

        <ol class="breadcrumb">

            <li><a href="list_user.php"><i class="fa fa-dashboard"></i> Home</a></li>

            <li><a href="#">User</a></li>

            <li class="active">KYC</li>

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
                        $pending = mysqli_num_rows(mysqli_query($reader_conn, "SELECT * from kyc where status='pending'"));
                        $approved = mysqli_num_rows(mysqli_query($reader_conn, "SELECT * from kyc where status='Approved'"));
                        $rejected = mysqli_num_rows(mysqli_query($reader_conn, "SELECT * from kyc where status='Rejected'"));
                        ?>
                        <h3 class="box-title"><a href="kyc.php?status=pending">Pending : <?php echo $pending; ?></a></h3>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <h3 class="box-title"><a href="kyc.php?status=Approved">Approved : <?php echo $approved; ?></a></h3>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <h3 class="box-title"><a href="kyc.php?status=Rejected">Rejected : <?php echo $rejected; ?></a></h3>

                        <div class="box-tools"><a href="list_user.php" class="btn btn-primary">User View</a></div>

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
                                    <form method="get">
                                        <input type="hidden" name="page" value="<?php
//                                    if (isset($_GET['page'])) {
//                                        echo $_GET['page'];
//                                    } else {
                                        echo '1';
//                                    }
                                        ?>" />
                                        <div class="col-md-3">
                                            <input type="text" name="mobile" class="form-control" placeholder="Mobile Number" value="<?php
                                            if (isset($_GET['mobile'])) {
                                                echo $_GET['mobile'];
                                            }
                                            ?>"  />
                                        </div>

                                        <div class="col-md-2">
                                            <input type="text" name="date1" class="form-control" id="dt1" placeholder="From yyyy-mm-dd" value="<?php
                                            if (isset($_GET['date1'])) {
                                                echo $_GET['date1'];
                                            }
                                            ?>"/>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="text" name="date2" class="form-control" id="dt2" placeholder="To yyyy-mm-dd" value="<?php
                                            if (isset($_GET['date2'])) {
                                                echo $_GET['date2'];
                                            }
                                            ?>"/>
                                            <input type="hidden" name="status" class="form-control" id="dt2"  value="<?php
                                            if (isset($_GET['status'])) {
                                                echo $_GET['status'];
                                            }
                                            ?>"/>
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search</button>
                                            <a target="_blank" href="kyc_export.php?&date1=<?= $_GET['date1']; ?>&date2=<?= $_GET['date2']; ?>&status=<?= $_GET['status'] ?>" ><div class="btn btn-success"><i class="fa fa-file-excel-o"></i> Export</div></a>

                                        </div>



                                    </form>
                                    <a href="kyc.php"><button type="submit" class="btn btn-primary">Reset</button></a>

                                    <table id="example1" class="table table-bordered table-striped  table-hover">
                                        <thead>
                                            <tr>
                                                <th>Sno</th>
                                                <th>User</th>  <th> Name</th>

                                                <th>PAN No.</th>
                                                <th>AADHAAR No.</th>
        <!--                                                <th>AADHAAR Image</th>
                                                <th>PAN Image</th>-->


                                                <th> Date </th>
                                                <th>Status</th>
                                                <?php if ($_GET['status'] == 'Rejected') { ?>
                                                    <th>Reject reason</th>
                                                <?php } ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if ($_GET['mobile'] != '') {

                                                $uinfo = mysqli_fetch_array(mysqli_query($reader_conn, "SELECT * FROM users WHERE mobile='" . $_GET['mobile'] . "'"));
                                                if ($uinfo['id'] > 0) {
                                                    $kycinfo = mysqli_query($reader_conn, "SELECT * from kyc where user_id='" . $uinfo['id'] . "' order by kid DESC LIMIT $start_from, $limit");
                                                }
                                            }
                                            if ($_GET['date1'] != '' && $_GET['date2'] != '') {

                                                $date1 = $_GET['date1'];
                                                $date2 = $_GET['date2'];

                                                $where = "CAST(kyc.datetime AS DATE) BETWEEN '$date1' AND '$date2'";
                                                $uinfo = mysqli_query($reader_conn, "SELECT * FROM kyc WHERE " . $where . " and status='" . $_GET['status'] . "' LIMIT $start_from, $limit");

                                                $kycinfo = $uinfo;
                                            } else if ($_GET['date1'] != '') {
                                                $date1 = $_GET['date1'];
                                                $date2 = $_GET['date1'];
                                                $where = "CAST(kyc.datetime AS DATE) BETWEEN '$date1' AND '$date2'";
                                                $uinfo = mysqli_query($reader_conn, "SELECT * FROM kyc WHERE " . $where . "");

                                                $kycinfo = $uinfo;
                                            } else if ($_GET['date2'] != '') {
                                                $date1 = $_GET['date2'];
                                                $date2 = $_GET['date2'];
                                                $where = "CAST(kyc.datetime AS DATE) BETWEEN '$date1' AND '$date2'";
                                                $uinfo = mysqli_query($reader_conn, "SELECT * FROM kyc WHERE " . $where . "");

                                                $kycinfo = $uinfo;
                                            } else {
                                                if ($_GET['mobile'] == '') {
                                                    if ($_GET['status'] == '') {
                                                        $status = 'pending';
                                                    } else {
                                                        $status = $_GET['status'];
                                                    }
                                                    $kycinfo = mysqli_query($reader_conn, "SELECT * from kyc where status='$status' order by kid DESC LIMIT $start_from, $limit");
                                                }
                                            }
                                            ?>
                                            <?php
                                            while ($kycin = mysqli_fetch_assoc($kycinfo)) {

                                                $userid = $kycin['user_id'];
                                                $uinfo = mysqli_query($reader_conn, "SELECT * FROM users WHERE id='" . $userid . "'");
                                                $userinfo = mysqli_fetch_assoc($uinfo);
                                                ?>

                                                <tr>
                                                    <td><?= ++$i ?></td>
                                                    <td><?php echo $userinfo['name']; ?> - <?php echo $userinfo['mobile']; ?></td>
                                                    <td><?php echo $kycin['name']; ?></td>
                                                    <td><?php echo $kycin['panno']; ?></td>
                                                    <td><?php echo $kycin['aadhaar']; ?></td>
            <!--                                                    <td><?php if (!empty($kycin['aadhar_image'])) { ?>
                                                                                                                                                                                                                    <a href="<?php echo '../uploads/' . $kycin['aadhar_image']; ?>" target="_blank"><img src="<?php echo '../uploads/' . $kycin['aadhar_image']; ?>" style="width: 60px;height: 60px;"></a><?php
                                                    } else {
                                                        'No file'
                                                        ?><?php } ?></td>


                                                    <td><?php if (!empty($kycin['pan_image'])) { ?>
                                                                                                                                                                                                                    <a href="<?php echo '../uploads/' . $kycin['pan_image']; ?>" target="_blank"><img src="<?php echo '../uploads/' . $kycin['pan_image']; ?>" style="width: 60px;height: 60px;"></a><?php
                                                    } else {
                                                        '<a>No file</a>'
                                                        ?><?php } ?></td>-->



                                                    <td>

                                                        <?php
                                                        $date = $kycin['datetime'];

                                                        $timestamp = strtotime($date);

                                                        echo $slot_key = date("d M Y ", $timestamp);
                                                        ?></td>
                                                    <td><?php if ($kycin['status'] == 'pending') { ?>
                                                            <a class="btn btn-warning" data-toggle="modal" data-target="#myModal<?php echo $kycin['kid']; ?>" role="button">Pending</a>
                                                        <?php } else if ($kycin['status'] == 'Approved') {
                                                            ?>
                                                            Approved&nbsp;&nbsp;&nbsp;&nbsp;<a class="btn btn-primary" data-toggle="modal" data-target="#myModal<?php echo $kycin['kid']; ?>" role="button">Edit</a>


                                                            <?php
                                                        } else if ($kycin['status'] == 'Rejected') {
                                                            ?>
                                                            Rejected&nbsp;&nbsp;&nbsp;&nbsp;<a class="btn btn-primary" data-toggle="modal" data-target="#rejectModal<?php echo $kycin['kid']; ?>" role="button">Edit</a>

                                                            <?php
                                                        }
                                                        ?></td>
                                                    <?php if ($kycin['status'] == 'Rejected') {
                                                        ?>
                                                        <td><?= $kycin['reason'] ?></td>

                                                    <?php }
                                                    ?>

                                                </tr>

                                            <div id = "myModal<?php echo $kycin['kid']; ?>" class = "modal fade" role = "dialog">
                                                <div class = "modal-dialog">

                                                    <!--Modal content-->
                                                    <div class = "modal-content">
                                                        <div class = "modal-header">
                                                            <button type = "button" class = "close" data-dismiss = "modal">&times;
                                                            </button>
                                                            <h4 class = "modal-title">Name : <?php echo $kycin['name'];
                                                    ?></h4>
                                                            <h4 class="modal-title">Aadhar No : <?php echo $kycin['aadhaar']; ?></h4>

                                                            <h4 class="modal-title">Pan No : <?php echo $kycin['panno']; ?></h4>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form id="kycForm<?php echo $kycin['kid']; ?>" method="get" action="kyc.php">
                                                                <input type="hidden" value="<?php echo $kycin['kid']; ?>" name="kid" />
                                                                <select id="approveStatus<?php echo $kycin['kid']; ?>" name="approve_status" class="form-control">

                                                                    <option value="Approved">Approve</option>
                                                                    <option value="Rejected">Reject</option>


                                                                </select> <br>


                                                                <textarea id="reason<?php echo $kycin['kid']; ?>" name="reason" class="form-control" placeholder="Reason"></textarea><br>


                                                                <input type="submit" class="btn btn-success" />
                                                            </form>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>


                                            <div id="rejectModal<?php echo $kycin['kid']; ?>" class="modal fade" role="dialog">
                                                <div class="modal-dialog">

                                                    <!-- Modal content-->
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            <h4 class="modal-title">Name : <?php echo $kycin['name']; ?></h4>
                                                            <h4 class="modal-title">Aadhar No : <?php echo $kycin['aadhaar']; ?></h4>

                                                            <h4 class="modal-title">Pan No : <?php echo $kycin['panno']; ?></h4>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form id="kycForm<?php echo $kycin['kid']; ?>" method="get" action="kyc.php">
                                                                <input type="hidden" value="<?php echo $kycin['kid']; ?>" name="kid" />
                                                                <select id="approveStatus<?php echo $kycin['kid']; ?>" name="approve_status" class="form-control">

                                                                    <option value="Approved">Approve</option>

                                                                </select> <br>


                                                                <input type="submit" class="btn btn-success" />
                                                            </form>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                        </div>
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

                    <!--                        <div class="box-footer">


                                                <button type="submit" onclick="goBack()" id="submittrns"  class="btn btn-info">Back</button>


                                            </div>-->
                    <!--                        <script>
                                                function goBack() {
                                                    window.history.back();
                                                }
                                            </script>-->
                    <!-- /.box-footer -->
                    <ul class="pagination">
                        <?php
                        if ($_GET['date1'] != '' && $_GET['date2'] != '') {

                            $date1 = $_GET['date1'];
                            $date2 = $_GET['date2'];

                            $where = "CAST(kyc.datetime AS DATE) BETWEEN '$date1' AND '$date2'";
                            $sqla = "SELECT COUNT(*) FROM kyc WHERE " . $where . " and status='" . $_GET['status'] . "'";
                        } else {
                            $sqla = "SELECT COUNT(*) FROM kyc where status='" . $_GET['status'] . "'";
                        }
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

