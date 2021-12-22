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
            <a class="dropdown-toggle btn btn-default btn-xs" data-toggle="dropdown">
                <img src="application/language/<?php echo $cur_language;?>/flag.png" alt="<?php echo $cur_language;?>" /> &nbsp;
                <?php echo ucwords($cur_language); ?> <span class="caret"></span>
            </a>
            <ul class="dropdown-menu dropdown-language" role="menu">
                <?php foreach($language as $l){ ?>
                <li><a data-value="<?php echo $l; ?>">
                    <img src="application/language/<?php echo $l;?>/flag.png" alt="<?php echo $l;?>" /> &nbsp;
                    <?php echo ucwords($l); ?>
                </a></li>
                <?php } ?>
            </ul>
        </div>
        <div class="clearfix"></div>
        <div class="login-body">
        	<h4 class="text-center"><?php echo $site_title; ?></h4>
        	<h5 class="text-center"><?php echo $site_description; ?></h5>
        	<br />
            <div class="alert alert-success alert-dismissible fade in hidden" role="alert">
                <span class="msg"></span>
            </div>
            <form id="form" class="form-horizontal" method="post" action="login/do_login">
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                    <input type="text" class="form-control" autocomplete="off" name="username" placeholder="<?php echo lang('lbl_username'); ?>" autocomplete="off" />
                </div>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                    <input type="password" class="form-control" autocomplete="off" name="password" placeholder="<?php echo lang('lbl_password'); ?>" />
                </div>
                
                <div class="input-group">
                 <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                <select class="form-control" id="panel_tahun" name ="panel_tahun" >
                    <?php foreach($tahun as $d){ ?>
                    <option value="<?php echo $d->tahun; ?>"<?php if($d->tahun == date('Y')+1) echo ' selected'; ?>><?php echo $d->tahun; ?> </option>
                    <?php } ?>
                </select>                </div>
                
                <div class="row">
                    <div class="col-xs-6">
                        <div class="checkbox">
                            <label><input type="checkbox" name="remember" value="1" /> &nbsp;<?php echo lang('lbl_remember_me'); ?></label>
                        </div>
                    </div>
                    <div class="col-xs-6">
                        <input type="submit" value="<?php echo lang('lbl_sign_in'); ?>" class="btn btn-primary btn-xs pull-right" />
                    </div>
                </div>
                <div class="clearfix"></div>
            </form>
        </div>
        <div class="login-footer">
            <a href="#" id="btn-forgot"><?php echo lang('lbl_forgot_password'); ?>?</a>
        </div>
    </div>
  <lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>
    <div class="modal fade dialog" id="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal-content-one">
                <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <h4 class="modal-title" id="myModalLabel"><?php echo lang('lbl_forgot_password'); ?></h4>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success alert-dismissible fade in" role="alert">
                        <span class="msg"></span>
                    </div>
                    <form class="form-horizontal form-label-left" method="post" action="login/forgot_password" id="form-forgot">
                        <div class="item form-group">
                        	<div class="col-md-12">
                            	<div class="input-group">
                                    <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                                    <input type="email" class="form-control" autocomplete="off" name="email" id="forgot-email" placeholder="<?php echo lang('lbl_enter_your_email'); ?>" required />
                                </div>
							</div>
						</div>                                            
                        <div class="form-group">
                            <div class="col-md-12">
                                <button id="send" type="submit" class="btn btn-info btn-xs btn-block"><?php echo lang('lbl_reset_password'); ?></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade dialog" id="modal-dialog" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal-content-one">
                <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <h4 class="modal-title" id="myModalLabel"><?php echo lang('lbl_information'); ?></h4>
                </div>
                <div class="modal-body"></div>
                <div class="modal-footer">
                    <a class="btn btn-default btn-xs pull-right" onclick="$('#modal-dialog').modal('hide'); return false;"><?php echo lang('lbl_ok'); ?></a>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="templates/js/jquery.min.js"></script>
    <script type="text/javascript" src="templates/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="templates/js/jquery.browser.min.js"></script>
    <script type="text/javascript" src="templates/js/global.js"></script>
    <script type="text/javascript" src="templates/js/applications/auth/login.js"></script>
</body>
</html>