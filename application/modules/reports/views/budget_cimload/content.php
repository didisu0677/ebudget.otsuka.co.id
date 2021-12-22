<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo $title; ?></div>
            </div>
             
            <div class="clearfix"></div>
   
     <div class="fixed-content">
        <div class="tab-content">
            <div class="tab-pane active" id="tab1">
                </br>                    	       
                <form class="form-horizontal form-label-left container" method="post" action="reports/budget_cimload/Budget_cimload2" id="form">            
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <div class="panel panel-default">
                                </br>
                                
                                   <div class="item form form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="tahun">
                                            <?php echo lang('lbl_year'); ?>
                                        </label>
                                        <div class="col-md-2 col-sm-5 col-xs-12">
                                            <input id="tahun" class="form-control col-md-7 col-xs-12" name="tahun" autocomplete="off" value="<?php echo date('Y'); ?>" type="number" required />
                                        </div>
                                    </div>    
                                   <div class ="item form form-group">
                                        <label class="control-label col-md-4 col-sm-4 col-xs-12" for="cost_center">
                                            <?php echo 'Cost Center '; ?>
                                        </label>
                                        <div class="col-md-6 col-sm-9 col-xs-12">
                                            <select id="cost_center" class="form-control col-md-8 col-xs-12" name="cost_center" onchange="get_profile($(this).val(),'form')">
                                                <option value="">ALL</option>
                                                <?php foreach($cost_center as $d){ ?>
                                                <option value="<?php echo $d->noaccount ?>"><?php echo $d->noaccount ." : ". $d->keterangan  ; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                             <br>      
                             <div class="row">
                                <div class="col-md-12">
                                    <button id="btn-cimload" type="submit" class="btn btn-block btn-primary btn-xs"><?php echo 'Export budget to excel'; ?></button>
                                </div>
                            </div>  

                    </div>
                </form>
            </div>
   
        	</div>

    
</div>

