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
    <lang define="<?php echo $site_lang; ?>"></lang>
    <div class="container">
        <table class="table-info">
        	<tr>
        		<th><?php echo lang('lbl_code'); ?></th>
        		<td>: <?php echo $pricelist->kode_produk; ?></td>
        	</tr>
        	<tr>
        		<th><?php echo lang('lbl_product'); ?></th>
        		<td>: <?php echo $pricelist->nama_produk; ?></td>
        	</tr>
        	<tr>
        		<th><?php echo lang('lbl_last_update'); ?></th>
        		<td>: <?php echo langDate($pricelist->last_update); ?></td>
        	</tr>
        </table>
        <table class="table table-bordered table-striped table-hover table-custom">
        	<thead>
        		<tr>
        			<th><?php echo lang('lbl_distributor'); ?></th>
        			<th><?php echo lang('lbl_code'); ?></th>
        			<th><?php echo lang('lbl_product'); ?></th>
        			<th class="text-center"><?php echo lang('lbl_sector'); ?></th>
        			<th class="text-center"><?php echo lang('lbl_date'); ?></th>
        			<th class="text-center"><?php echo lang('lbl_manufacturer_selling_price'); ?></th>
        			<th class="text-center"><?php echo lang('lbl_pharmacy_selling_price'); ?></th>
        		</tr>
        	</thead>
        	<tbody>
        		<?php foreach($product as $o){ ?>
        		<tr>
        			<td rowspan="<?php echo count($sector); ?>"><?php echo $o->kode_distributor.' : '.$o->distributor; ?></td>
        			<td rowspan="<?php echo count($sector); ?>"><?php echo $o->kode; ?></td>
        			<td rowspan="<?php echo count($sector); ?>"><?php echo $o->nama; ?></td>
        			<?php foreach($sector as $k => $s){ 
        			if($k > 0) echo '<tr>'; ?>
        			<td><?php echo $s->sector; ?></td>
        			<td class="text-center"><?php echo $tanggal[$o->id_produk][$s->kode]; ?></td>
        			<td class="text-right"><?php echo $hjp[$o->id_produk][$s->kode]; ?></td>
        			<td class="text-right"><?php echo $hna[$o->id_produk][$s->kode]; ?></td>
	        		</tr>
        			<?php } ?>
        		<?php } ?>
        	</tbody>
        </table>
        <h5><?php echo lang('lbl_history'); ?></h5>
        <table class="table table-bordered table-striped table-hover table-custom">
        	<thead>
        		<tr>
        			<th><?php echo lang('lbl_distributor'); ?></th>
        			<th><?php echo lang('lbl_product'); ?></th>
        			<th><?php echo lang('lbl_sector'); ?></th>
        			<th class="text-center"><?php echo lang('lbl_manufacturer_selling_price'); ?></th>
        			<th class="text-center"><?php echo lang('lbl_pharmacy_selling_price'); ?></th>
        		</tr>
        	</thead>
        	<tbody>
        		<?php foreach($history_date as $hd){ ?>
        		<tr>
        			<td colspan="5" style="background: #383838; color: #fff">
        				<?php echo lang('lbl_valid_date').' : '.langDate($hd->tanggal); ?>
        			</td>
        		</tr>
        		<?php foreach($history_price[$hd->tanggal] as $hp){ ?>
        		<tr>
        			<td><?php echo $hp->kode_distributor.' : '.$hp->distributor; ?></td>
        			<td><?php echo $hp->kode_produk.' : '.$hp->produk; ?></td>
        			<td><?php echo $hp->kode_sector.' : '.$hp->sector; ?></td>
        			<td class="text-right"><?php echo number_format($hp->hjp,2,'.',','); ?></td>
        			<td class="text-right"><?php echo number_format($hp->hna,2,'.',','); ?></td>
        		</tr>
        		<?php }} ?>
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