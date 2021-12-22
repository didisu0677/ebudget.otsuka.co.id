<!DOCTYPE html>
<html lang="en">
<head>
    <base href="<?php echo base_url(); ?>" />
    <title>403</title>
    <link rel="stylesheet" href="templates/css/bootstrap.min.css" />
    <link rel="stylesheet" href="templates/css/font-awesome.min.css" />
    <link rel="stylesheet" href="templates/css/main.css" />
</head>

<body>
    <div class="container">
        <h1 class="error-number">403</h1>
        <h2><?php echo lang('lbl_no_access'); ?></h2>
        <p><?php echo lang('lbl_your_account_cant_access_this_website'); ?>.</p>
        <div>
            <a href="logout" class="btn btn-danger btn-sm"><i class="fa fa-sign-out"></i> &nbsp;<?php echo lang("lbl_sign_out"); ?></a>
        </div>
    </div>

</body>

</html>