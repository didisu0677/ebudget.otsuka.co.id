<!DOCTYPE html>
<html lang="en">
<head>
    <base href="<?php echo base_url(); ?>" />
    <title><?php echo $site_title.' | '.$site_company; ?></title>
    <link href="userdata/site-profile/<?php echo $site_favicon; ?>" rel="shortcut icon" />
    <link rel="stylesheet" href="templates/css/bootstrap.min.css" />
    <link rel="stylesheet" href="templates/css/font-awesome.min.css" />
    <link rel="stylesheet" href="templates/css/main.css" />
    <?php
        if(isset($css))
            if(is_array($css))
                foreach($css as $c)
                    echo '<link rel="stylesheet" href="'.$c.'" />';
            else
                echo '<link rel="stylesheet" href="'.$css.'" />';            
    ?>    
</head>

<body>
    <noscript>
        <div class="js-disabled">
            <div class="msg"><?php echo lang('lbl_javascript_is_not_enabled');?></div>
        </div>
    </noscript>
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