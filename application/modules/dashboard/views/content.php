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
                <select class="form-control" id="panel_tahun" name ="panel_tahun">
                    <?php foreach($tahun as $d){ ?>
                    <option value="<?php echo $d->tahun; ?>"><?php echo $d->tahun; ?></option>
                    <?php } ?>
                </select>
                
                <span class="month-panel">  
                
                <label><?php echo lang('lbl_division'); ?></label>
                <select class="form-control" id="panel_bisunit" name="panel_bisunit">
                    <option value="0"><?php echo lang('lbl_all'); ?></option>
                    <?php foreach($bisunit as $d){ ?>
                    <option value="<?php echo $d->kode; ?>"><?php echo $d->divisi; ?></option>
                    <?php } ?>
                </select>    
            </form>
        </div>
        <div class="row-panel">
            <ul class="breadcrumb">
            	<li><a href="0"><?php echo strtoupper(lang('lbl_dashboard')); ?></a></li>
            </ul>
        </div>
     </div>
    <div class="fixed-content">
 
		    	<div style="margin-top: 10px; margin-right: auto; margin-left: auto; width: 98%;">
                    			<div id="graph"></div>
  				    <div id="table" style="width: 94%; margin-left:auto; margin-right: auto; margin-bottom: 10px; overflow: auto;"></div>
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