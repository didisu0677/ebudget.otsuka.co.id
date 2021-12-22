<!DOCTYPE html>
<html lang="en">
<head>
    <base href="<?php echo base_url(); ?>" />
    <title><?php echo $site_title.' | '.$site_company; ?></title>
    <link href="userdata/site-profile/<?php echo $site_favicon; ?>" rel="shortcut icon" />
    <link rel="stylesheet" href="templates/css/bootstrap.min.css" />
    <link rel="stylesheet" href="templates/css/font-awesome.min.css" />
    <link rel="stylesheet" href="templates/css/main.css" />
</head>

<body class="login">
    <noscript>
        <div class="js-disabled">
            <div class="msg"><?php echo lang('lbl_javascript_is_not_enabled');?></div>
        </div>
    </noscript>
    <div class="login-panel">
        <div class="brand-logo">
            <img src="userdata/site-profile/<?php echo $site_logo; ?>" alt="" />
        </div>
        <div class="btn-group btn-language pull-right">
        </div>
        <div class="clearfix"></div>
        <div class="login-body">
        	<h4 class="text-center"><?php echo lang('lbl_reset_password'); ?></h4>
        	<br />
            <div class="alert alert-success alert-dismissible fade in hidden" role="alert">
                <span class="msg"></span>
            </div>
            <form id="form" class="form-horizontal" method="post" action="login/do_reset_password">
            	<input type="hidden" name="id" value="<?php echo $id; ?>" />
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                    <input type="password" id="password" class="form-control" autocomplete="off" name="password" placeholder="<?php echo lang('lbl_new_password'); ?>" />
                </div>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                    <input type="password" id="confirm" class="form-control" autocomplete="off" placeholder="<?php echo lang('lbl_confirm_new_password'); ?>" />
                </div>
                <div class="row">
                    <div class="col-xs-12">
                        <input type="submit" value="<?php echo lang('lbl_reset_password'); ?>" class="btn btn-primary btn-xs pull-right" />
                    </div>
                </div>
                <div class="clearfix"></div>
            </form>
        </div>
    </div>
    <lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>
    <lang key="confirm_password_incorrect" value="<?php echo lang('lbl_confirm_password_incorrect'); ?>"></lang>
    <script type="text/javascript" src="templates/js/jquery.min.js"></script>
    <script type="text/javascript" src="templates/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="templates/js/global.js"></script>
    <script type="text/javascript" src="templates/js/applications/auth/reset_password.js"></script>
</body>
</html>