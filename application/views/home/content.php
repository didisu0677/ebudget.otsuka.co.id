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
<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo 'HOME'; ?></div>
            </div>

            <div class="clearfix"></div>
        </div>
    </div>
<body>
    <noscript>
        <div class="js-disabled">
            <div class="msg"><?php echo lang('lbl_javascript_is_not_enabled');?></div>
        </div>
    </noscript>
    <div class="home-bg"<?php if($picture) echo 'style="background-image: url(userdata/home/'.$picture.')"'; ?>></div>
    <div class="navigation-bar">
        <a href="home" class="brand-logo">
            <img src="userdata/site-profile/<?php echo $site_logo; ?>" alt="" />
        </a>
        <div class="container-fluid">
            <div class="navbar-header">
                <button class="navbar-toggle collapsed" aria-controls="navbar" aria-expanded="false" data-target="#navbar" data-toggle="collapse" type="button">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
            </div>
            <div class="collapse navbar-collapse" id="navbar">
                <?php echo $menu; ?>
            </div>
            <div class="navigation-right">
                <div class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <img src="application/language/<?php echo $cur_language;?>/flag.png" class="flag" alt="<?php echo $cur_language;?>" />
                        <span><?php echo ucwords($cur_language); ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-language pull-right">
                        <li class="dropdown-header"><?php echo lang('lbl_language'); ?></li>
                        <?php foreach($language as $l) { ?>
                        <li><a data-value="<?php echo $l; ?>"><img src="application/language/<?php echo $l;?>/flag.png" alt="<?php echo $l;?>" /> <?php echo ucwords($l); ?></a></li>
                        <?php } ?>
                    </ul>
                </div>
                <div class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <img alt="" src="userdata/user/default.png">
                        <span><?php echo $user_name; ?></span>
                    </a>
                    <ul class="dropdown-menu pull-right">
                        <li class="dropdown-header"><?php echo lang('lbl_profile'); ?></li>
                        <li><a href="profile/edit_profile"><i class="fa fa-user"></i> <?php echo lang('lbl_edit_profile'); ?></a></li>
                        <li><a href="profile/change_password"><i class="fa fa-lock"></i> <?php echo lang('lbl_change_password'); ?></a></li>
                        <li class="divider" role="separator"></li>
                        <li><a href="logout"><i class="fa fa-sign-out"></i> <?php echo lang('lbl_sign_out'); ?></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="main-content">
    	<div class="container">
    		<div class="pull-left">
        	 	<h4><?php echo $site_title; ?></h4>
        	 	<h5><?php echo $site_description; ?></h5>
    	 	</div>
    	 	<div class="pull-right">
    	 		<h6><?php echo langDate(); ?></h6>
    	 	</div>
    	 	<div class="clearfix"></div>
    	 	<h3 class="text-center"><?php echo strtoupper(lang('lbl_welcome').' '.$user_name); ?></h3>
    	 	<div class="info-user">
    	 		<?php if($password == md5('otsuka')){ ?>
                	<div class="alert alert-warning" style="margin-top: 10px; width: 90%; margin-left: auto; margin-right: auto;">
                		<button type="button" class="close" data-dismiss="alert" aria-label="Close" style="font-size: 16px;"><span aria-hidden="true">&times;</span></button>
                		<i class="fa fa-exclamation-triangle"></i> <?php echo lang('lbl_your_account_using_default_password').'. '.lang('lbl_please_change_your_password'); ?>
                	</div>
    	 		<?php } ?>
    	 		<h5 class="text-center"><?php echo lang('lbl_information_your_account'); ?></h5>
    	 		<table class="table table-bordered table-home">
    	 			<tr>
    	 				<td width="40%"><?php echo lang('lbl_logged_as'); ?></td>
    	 				<td><?php echo isset($group->nama) ? $group->nama : " "; ?></td>
    	 			</tr>
    	 			<tr>
    	 				<td><?php echo lang('lbl_division'); ?></td>
    	 				<td><?php echo $divisi?></td>
    	 			</tr>
    	 		</table>
    	 		<h6 class="text-center"><?php echo $tagline; ?></h6>
    	 	</div>
    	</div>
    </div>
    
    <script type="text/javascript" src="templates/js/jquery.min.js"></script>
    <script type="text/javascript" src="templates/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="templates/js/global.js"></script>
</body>
</html>