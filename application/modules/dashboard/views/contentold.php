<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo $title; ?></div>
            </div>
            <div class="pull-right">
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="row-panel">
            <form class="form-panel">
                <label><?php echo lang('lbl_year'); ?></label>
                <select class="form-control" id="tahun" onchange="get_chart(); get_chart_ytd();">
                    <?php for($i=date('Y'); $i >= $start_year; $i--){ ?>
                    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php } ?>
                </select>
                <label><?php echo lang('lbl_view_by'); ?></label>
                <select class="form-control" id="tipe" onchange="get_chart(); get_chart_ytd();">
                    <option value="val"><?php echo lang('lbl_value'); ?></option>
                    <option value="qty"><?php echo lang('lbl_qty'); ?></option>
                </select>
                <label><?php echo lang('lbl_frequency'); ?></label>
                <select class="form-control" id="frekuensi">
                    <option value="y"><?php echo lang('lbl_yearly'); ?></option>
                    <option value="c1"><?php echo lang('lbl_cycle').' 1'; ?></option>
                    <option value="c2"><?php echo lang('lbl_cycle').' 2'; ?></option>
                    <option value="c3"><?php echo lang('lbl_cycle').' 3'; ?></option>
                </select>
            </form>
        </div>
        <div class="row-panel">
            <ul class="breadcrumb">
            	<li><a href="0"><?php echo strtoupper(lang('lbl_dashboard')); ?></a></li>
            </ul>
        </div>
        <div class="row-panel no-border full-width-tabs">
            <ul  class="nav nav-tabs">
                <li class="active">
                    <a href="#tab1" data-toggle="tab"><?php echo lang('lbl_yearly'); ?></a>
                </li>
                <li>
                    <a href="#tab2" data-toggle="tab">YTD</a>
                </li>
            </ul>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="fixed-content">
    	<div class="tab-content">
            <div class="tab-pane content-padding active" id="tab1">
		    	<div style="margin-top: 10px; margin-right: auto; margin-left: auto; width: 98%;">
                	<div class="alert alert-info" style="margin-top: 10px; width: 90%; margin-left: auto; margin-right: auto;">
	            		<button type="button" class="close" data-dismiss="alert" aria-label="Close" style="font-size: 16px;"><span aria-hidden="true">&times;</span></button>
                		<i class="fa fa-info-circle"></i> <?php echo lang('lbl_click_the_target_bar_to_see_details').' '.lang('lbl_or_click_the_actually_bar_to_see_monthly_performance'); ?>
                	</div>
        			<div id="graph"></div>
        			<div style="width: 94%; margin-left:auto; margin-right: auto; margin-bottom: 10px; overflow: auto;">
            			<div class="pull-right">
            				<a class="btn btn-xs btn-success btn-download"><i class="fa fa-download"></i> &nbsp; <?php echo lang('lbl_download_table_as_excel'); ?></a>
            			</div>
	        			<div class="clearfix"></div>
        			</div>
				    <div id="table" style="width: 94%; margin-left:auto; margin-right: auto; margin-bottom: 10px; overflow: auto;"></div>
        		</div>
        	</div>
            <div class="tab-pane content-padding" id="tab2">
		    	<div style="margin-top: 10px; margin-right: auto; margin-left: auto; width: 98%;">
        			<div class="panel panel-default">
        				<div class="panel-heading form-panel">
							<label><?php echo lang('lbl_month'); ?></label>
							<select class="form-control" id="bulan" onchange="get_chart_ytd();">
                                <?php for($i = 1; $i <= 12; $i++){ ?>
                                <option value="<?php echo sprintf('%02d',$i); ?>"<?php if(sprintf('%02d',$i) == date('m')) echo ' selected'; ?>><?php echo lang('lbl_'.strtolower(date('F',strtotime(date('Y').'-'.sprintf('%02d',$i).'-01')))); ?></option>
                                <?php } ?>
							</select>
						</div>
        				<div class="panel-body">
        					<div id="graph-ytd"></div>
                			<div class="pull-right">
                				<a class="btn btn-xs btn-success btn-download"><i class="fa fa-download"></i> &nbsp; <?php echo lang('lbl_download_table_as_excel'); ?></a>
                			</div>
    	        			<div class="clearfix"></div>
        					<div id="table-ytd" style="overflow: auto;"></div>
        				</div>
        			</div>
        		</div>
        	</div>
    	</div>
	</div>
</div>
<div class="overlay-wrap hidden">
	<div class="overlay-shadow"></div>
	<div class="overlay-content">
		<div class="spinner"></div>
		<p><?php echo lang('lbl_please_wait'); ?>...</p>
	</div>
</div>