<?php
require_once 'header.php';
extract($_POST);
extract($_GET);

if (isset($_POST) && $_POST['hidid'] != '') {

    $meta_title = $_POST['meta_title'];
    $meta_description = $_POST['meta_description'];
    $meta_tags = $_POST['meta_tags'];
    $updated_at = date('Y-m-d H:i:s');
    mysqli_query($conn, "update `meta_content` set `meta_title`='$meta_title',`meta_description`='$meta_description',`meta_tags`='$meta_tags',`updated_at`='$updated_at' where id='$hidid'");
    header('location:meta_content.php?msg=user_update');
    unset($_POST);
}

$limit = 20;  // Number of entries to show in a page.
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
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Meta content
             <!--<small>advanced tables</small>-->
        </h1>
        <ol class="breadcrumb">
            <li><a href="meta_content.php"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">  Meta content</a></li>
            <li class="active">Index</li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <!--<button type="button" class="btn btn-info"  name="export" id="export_to_excel" onClick="exportexcel();">Export To Excel</button>-->
                <?php
                if (isset($_GET) && $_GET['action'] == 'edit') {
                    $det = mysqli_fetch_array(mysqli_query($reader_conn, "SELECT * from meta_content where id='" . $_GET['id'] . "'"));
                    ?>

                    <form action="meta_content.php" method="post" name="form1" onSubmit="return valid()" enctype="multipart/form-data">
                        <table class="table table-responsive table-bordered">


                            <tr><td><label>Meta title</label></td>
                                <td>
                                    <input type="text" class="form-control number" id="meta_title" name="meta_title" value="<?php echo $det['meta_title']; ?>" required>
                                </td></tr>
                            <tr><td><label>Meta description</label></td>
                                <td>
                                    <textarea type="text" class="form-control" rows="5" id="meta_description" name="meta_description"><?= $det['meta_description'] ?></textarea>
                                </td></tr>

                            <tr><td><label>Meta keywords</label></td>
                                <td>
                                    <input type="text" class="form-control" id="meta_tags" name="meta_tags" value="<?php echo $det['meta_tags']; ?>">
                                </td></tr>




                            <tr><td colspan="2">
                                    <input type="hidden" name="hidid" value="<?php echo $det['id']; ?>">
                                    <button type="submit" name="Submit" value="Update" class="btn bg-yellow btn-block">Update</button>
                                </td></tr></table>
                    </form><?php } else { ?>
                    <div class="box">

                        <?php
                        if ($_GET['msg'] == 'user_update') {
                            ?>
                            <div class="alert alert-success  alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                Updated successfully.
                            </div>
                            <?php
                        }
                        ?>

                        <!-- /.box-header -->

                        <div class="box-body table-responsive">
                            <table id="" class="table table-striped table-bordered nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Page</th>
                                        <th>Meta title</th>
                                        <th>Meta description</th>
                                        <th>Meta keywords</th>
                                        <th>Edit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
//                                echo "SELECT * FROM users WHERE id!=1 $where ORDER BY id DESC LIMIT $start_from, $limit";
                                    $sqlnew = mysqli_query($reader_conn, "SELECT * FROM meta_content ORDER BY id DESC");
//$sql = "SELECT COALESCE(g.total_games,0) as total_games,COALESCE(gw.total_winning,0) as total_winning,COALESCE(wd.total_withdrawal,0) as total_withdrawal,COALESCE(d.total_desposite,0) as total_desposite, users.* FROM users LEFT JOIN (SELECT userid, COUNT(id) as total_games from gamebet where status = 'completed' GROUP BY gamebet.userid) g on g.userid = users.id LEFT JOIN (SELECT userid,SUM(wng_amount) as total_winning from gamebet where losewin = 'winner') gw on gw.userid = users.id LEFT JOIN (SELECT uid,SUM(amount) as total_withdrawal from payment where trnstype = 'withdrawal') wd on wd.uid = users.id LEFT JOIN (SELECT uid,SUM(amount) as total_desposite from payment where trnstype = 'desposite' and status = 'Success') d on d.uid = users.id WHERE users.id!=1 $where $order_by LIMIT $start_from, $limit";
                                    //$sqlnew = mysqli_query($conn, $sql);
                                    while ($user = mysqli_fetch_assoc($sqlnew)) {
                                        ?>
                                        <tr>
                                            <td><?= ++$i; ?></td>
                                            <td><?php echo $user['page']; ?></td>
                                            <td><?php echo $user['meta_title']; ?></td>
                                            <td><?php echo $user['meta_description']; ?></td>
                                            <td><?php echo $user['meta_tags']; ?></td>
                                            <td><a href="meta_content.php?action=edit&id=<?php echo $user['id'] ?>" class="btn btn-success">Edit</a></td>


                                        </tr>
                                    <?php } ?>




                                </tbody>

                            </table>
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


<script type="text/javascript">
    function delete1()
    {
        if (window.confirm("Confirm delete"))
        {
            return true;
        } else
            return false;
    }
    jQuery(".deleteuser").on('click', (function (e) {
        var checkstr = confirm('are you sure you want to delete this?');
        if (checkstr == true) {
            // do your code
        } else {
            e.preventDefault();
        }
    }));


    $(document).ready(function () {
        var table = $('#example').DataTable({
            responsive: true,
            "pageLength": 50
        });

        new $.fn.dataTable.FixedHeader(table);
    });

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
