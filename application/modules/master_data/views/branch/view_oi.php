<!DOCTYPE html>
<html lang="en">
<head>
    <base href="<?php echo base_url(); ?>" />
    <title><?php echo $site_title; ?></title>
    <link href="userdata/site-profile/<?php echo $site_favicon; ?>" rel="shortcut icon" />
    <link rel="stylesheet" href="templates/css/bootstrap.min.css" />
    <link rel="stylesheet" href="templates/css/font-awesome.min.css" />
    <link rel="stylesheet" href="templates/css/main.css" />
    <link rel="stylesheet" href="templates/css/jquery.jOrgChart.css" />
</head>

<body>
    <noscript>
        <div class="js-disabled">
            <div class="msg"><?php echo lang('lbl_javascript_is_not_enabled');?></div>
        </div>
    </noscript>
    <div class="container">
        <table class="table-info">
        	<tr>
        		<th><?php echo lang('lbl_code'); ?></th>
        		<td>: <?php echo $branch_oi->kode; ?></td>
        	</tr>
        	<tr>
        		<th><?php echo lang('lbl_branch'); ?></th>
        		<td>: <?php echo $branch_oi->branch; ?></td>
        	</tr>
        	<tr>
        		<th><?php echo lang('lbl_abbreviation'); ?></th>
        		<td>: <?php echo $branch_oi->singkatan; ?></td>
        	</tr>
        </table>
        <table class="table table-bordered table-striped table-hover table-custom">
        	<thead>
        		<tr>
        			<th><?php echo lang('lbl_distributor'); ?></th>
        			<th><?php echo lang('lbl_code'); ?></th>
        			<th><?php echo lang('lbl_branch'); ?></th>
        			<th><?php echo lang('lbl_abbreviation'); ?></th>
        		</tr>
        	</thead>
        	<tbody>
        		<?php foreach($branch as $o){ ?>
        		<tr>
        			<td><?php echo $o->kode_distributor.' : '.$o->distributor; ?></td>
        			<td><?php echo $o->kode; ?></td>
        			<td><?php echo $o->branch; ?></td>
        			<td><?php echo $o->singkatan; ?></td>
        		</tr>
        		<?php } ?>
        	</tbody>
        </table>
    </div>
    <script type="text/javascript" src="templates/js/jquery.min.js"></script>
    <script type="text/javascript" src="templates/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="templates/js/global.js"></script>
    <script type="text/javascript" src="templates/js/jquery-ui.min.js"></script>
    <script type="text/javascript" src="templates/js/jquery.jOrgChart.js"></script>
    <script type="text/javascript" src="templates/js/applications/organogram/history_view.js"></script>
</body>
</html>