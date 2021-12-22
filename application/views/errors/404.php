<!DOCTYPE html>
<html lang="en">
<head>
    <base href="<?php echo base_url(); ?>" />
    <title><?php echo $site_title; ?></title>
    <link href="userdata/site-profile/<?php echo $site_favicon; ?>" rel="shortcut icon" />
    <link rel="stylesheet" href="templates/css/bootstrap.min.css" />
    <link rel="stylesheet" href="templates/css/font-awesome.min.css" />
    <link rel="stylesheet" href="templates/css/main.css" />
</head>

<body>
    <div class="container">
        <h1 class="error-number">404</h1>
        <h2><?php echo lang('lbl_page_not_found'); ?></h2>
        <p><?php echo lang('lbl_the_page_you_are_looking_for_is_not_found'); ?>.</p>
        <div>
            <a href="home" class="btn btn-default btn-sm"><i class="fa fa-home"></i> &nbsp; <?php echo lang("lbl_back_to_home"); ?></a>
        </div>
    </div>
</body>

</html>