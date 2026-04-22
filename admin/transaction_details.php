<?php
include('db_config.php');
include_once('../easebuzz-lib/easebuzz_payment_gateway.php');

$MERCHANT_KEY = "792H2W69M0";
$SALT = "ISGVH9YOFW";
$ENV = "prod";   // set environment name

$easebuzzObj = new Easebuzz($MERCHANT_KEY, $SALT, $ENV);

$txnid = $_GET['txnid'];

$amount = $_GET['amount'];
$name = $_GET['name'];
$email = $_GET['email'];
$phone = $_GET['phone'];

$postData = array(
    "txnid" => $txnid,
    "amount" => $amount,
    "firstname" => $name,
    "email" => $email,
    "phone" => $phone,
);

$responseData = $easebuzzObj->transactionAPI($postData);
$paydata = json_decode(json_encode($responseData), true);  // Decode as associative array

$data = json_decode($paydata);

require_once 'header.php';
?>

<div class="content-wrapper" style="min-height: 837px;">
    <!-- Content Header (Page header) -->
    <!-- Main content -->
    <section class="content" style="margin-left: 20%;">
        <h3>
            Easebuzz payment status
             <!--<small>advanced tables</small>-->
        </h3>
        <div class="row" >
            <!-- right column -->
            <div class="col-md-8">
                <!-- Horizontal Form -->
                <div class="box box-info">
                    <!-- /.box-header -->
                    <!-- form start -->
                    <section class="content">
                        <!-- Info boxes -->
                        <div class="box-body">
                            <div class="table-responsive" style="padding-top: 20px">
                                <table id="example1" class="table table-bordered table-striped table-hover">
                                    <thead>
<!--                                        <tr>
                                            <th>Txnid</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Message from easebuzz</th>
                                        </tr>-->
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><span style="font-weight: 600;">Txnid:</span>
                                                <?= htmlspecialchars($data->msg->txnid) ?>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td><span style="font-weight: 600;">Amount:</span> <?= htmlspecialchars($data->msg->amount) ?></td>
                                        </tr>
                                        <tr>
                                            <td><span style="font-weight: 600;">Status:</span> <?= htmlspecialchars($data->msg->status) ?></td>
                                        </tr>
                                        <tr>
                                            <td><span style="font-weight: 600;">Message from easebuzz:</span> <?= htmlspecialchars($data->msg->error) ?></td>
                                        </tr>

                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </section>
                </div>
                <!-- /.box -->
            </div>
            <!--/.col (right) -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>