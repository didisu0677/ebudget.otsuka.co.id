<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo $title; ?></div>
            </div>
            <div class="pull-right">
                     
                <?php if($access['input']) { ?>
                	<?php if($lock == 0 and $user_status == 1) { ?>
                     	<a class="btn btn-xs btn-primary" id="btn-inputbudget"><?php echo 'Save Value Budget'; ?></a>
                 	<?php } ?>
  	            <?php } ?>
	     	                
               	<button class="btn btn-success btn-xs" type="button" id="export"><?php echo lang('lbl_export_to_excel'); ?></button>
                <a class="btn btn-info btn-xs btn-import"><i class="fa fa-download"></i> &nbsp; <?php echo lang('lbl_import'); ?></a>

            </div>
            
            <div class="clearfix"></div>
            
            
            <div id="content-clone" class="hidden">
            	<form class="form-panel">
            		<label><?php echo lang('lbl_copy_budgetfrom'); ?></label>
            		<div class="input-group">
	            		<select name="team_clone" class="form-control">
	            		<?php foreach($tahun as $d){ ?>
                    		<option value="<?php echo $d->tahun; ?>"><?php echo $d->tahun; ?></option>
                    	<?php } ?>
	            		</select>
	            		<span class="input-group-btn">
		            		<input type="submit" class="btn btn-success btn-xs btn-clone" value="<?php echo lang('lbl_copy'); ?>" />
	            		</span>
            		</div>
            	</form>
            </div>
        </div>

        <div class="row-panel">        
            <form class="form-panel" id="panel-tab2">
                <label><?php echo lang('lbl_year'); ?></label>
                <input id="v_year" class="form-control" name="v_year" autocomplete="off" value="" type="text" readonly />

                <label><?php echo lang('lbl_branch'); ?></label>
                <input id="v_branch" class="form-control" name="v_branch" autocomplete="off" value="" type="text" readonly />

                <label><?php echo lang('lbl_department'); ?></label>
                <input id="v_department" class="form-control" name="v_department" autocomplete="off" value="" type="text" readonly />

                <?php if($user_id_group <= 2) { ?>
                <label><?php echo 'Alocated to'; ?></label>

                <select id="alocated_subaccount" class="form-control" name="alocated_subaccount" required>
                    <option value=""></option>
                </select>
                <?php } ?>
                <label><?php echo lang('lbl_view'); ?></label>
                <select class="form-control" id="panel_view" name="panel_view">
                    <option value="1"><?php echo lang('lbl_only_allowed_account'); ?></option>
                    <option value="0"><?php echo lang('lbl_all'); ?></option>
                </select>
                <a class="btn btn-info btn-xs btn-refresh"><i class="fa fa-refresh"></i> &nbsp; <?php echo 'refresh'; ?></a>
                      
            </form>
        </div>

    	<div class="row-panel no-border full-width-tabs">
            <ul class="nav nav-tabs datatable-tabs" id ="tabUL">
                <li class="active">
                    <a href="#tab1" data-toggle="tab"><?php echo 'Info Budget Owner'; ?></a>
                </li>
                <li>
                    <a href="#tab2" data-toggle="tab"><?php echo 'Detail Budget'; ?></a>
                </li>
            </ul>
            <div class="clearfix"></div>
        </div>
    </div>

    <div class="fixed-content">
        <div class="tab-content">
            <div class="tab-pane active" id="tab1">
                </br>                    	       
                <form class="form-horizontal form-label-left container" method="post" action="budget/set_budget_byacc/save" id="form">            
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <div class="panel panel-default">
                                </br>
                                   <div class ="item form form-group">
                                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="lstuser">
                                            <?php echo 'Switch User '; ?>
                                        </label>
                                        <div class="col-md-9 col-sm-9 col-xs-12">
                                            <select id="lstuser" class="form-control col-md-8 col-xs-12" name="lstuser" onchange="get_profile($(this).val(),'form')">
                                            <option value=""></option>
                                                <?php foreach($lstuser as $d){ ?>
                                                <option value="<?php echo $d->id; ?>"><?php echo $d->username ." : ". $d->nama ." | ". $d->nama_alokasi ; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    
                                    
                                <div class="item form form-group">
                                    <label class="control-label col-md-2 col-sm-3 col-xs-12" for="id">
                                        <?php echo lang('lbl_username'); ?>
                                    </label>
                                    <div class="col-md-2 col-sm-2 col-xs-12">
                                        <input type="text" name="username" id="username" class="form-control" value="" required autocomplete="off" />
                                    </div>

                                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="nama">
                                        <?php echo lang('lbl_name'); ?>
                                    </label>
                                    <div class="col-md-5 col-sm-3 col-xs-12">
                                        <input type="text" name="nama" id="nama" class="form-control" value="" required autocomplete="off" />
                                    </div>
                                </div>
                                <div class="item form form-group">
                                    <label class="control-label col-md-2 col-sm-3 col-xs-12" for="cost_center">
                                        <?php echo lang('lbl_division'); ?>
                                    </label>
                                    <div class="col-md-2 col-sm-2 col-xs-12">
                                        <input type="text" name="bisunit" id="bisunit" class="form-control" value="" required autocomplete="off" />
                                    </div>

                                    <label class="control-label col-md-2 col-sm-3 col-xs-12" for="cost_center">
                                        <?php echo lang('lbl_cost_center'); ?>
                                    </label>
                                    <div class="col-md-5 col-sm-3 col-xs-12">
                                        <input type="text" name="cost_center" id="cost_center" class="form-control" value="" required autocomplete="off" />
                                    </div>
                                </div>
                                <div class="item form form-group">
                                    <label class="control-label col-md-2 col-sm-3 col-xs-12" for="panel_tahun">
                                        <?php echo lang('lbl_budget_year'); ?>
                                    </label>

                                    <div class="col-md-2 col-sm-2 col-xs-12">
                                        <input type="text" name="panel_tahun" id="panel_tahun" class="form-control" value="" required autocomplete="off" />
                                    </div>

                                    <label class="control-label col-md-2 col-sm-3 col-xs-12" for="alokasi">
                                        <?php echo 'Alocation Type'; ?>
                                    </label>
                                    <div class="col-md-5 col-sm-3 col-xs-12">
                                        <select id="alokasi" class="form-control col-md-7 col-xs-12" name="alokasi">
                                            <?php foreach($alokasi as $d){ ?>
                                            <option value="<?php echo $d->id_alokasi; ?>"><?php echo $d->nama_alokasi; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>	
                                <div class ="item form form-group">
                                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="divisi">
                                        <?php echo 'Department'; ?>
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select id="divisi" class="form-control col-md-8 col-xs-12" name="divisi">
    											<option value=""></option>
                                        </select>
                                    </div>
                                </div>
                                <div class ="item form form-group">
                                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="divisi">
                                        <?php echo 'Product Charge'; ?>
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select id="sub_account" class="form-control col-md-8 col-xs-12" name="sub_account">
                                            <option value=""></option>	
                                        </select>
                                    </div>
                                </div>
                                <div class ="item form form-group">
                                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="branch">
                                        <?php echo 'Branch'; ?>
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select id="branch" class="form-control col-md-8 col-xs-12" name="branch">
                                            <option value=""></option>	
                                        </select>
                                    </div>
                                </div>
                                <div class="item form form-group">
                                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="account">
                                        <?php echo 'Account'; ?>
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select id="account" class="form-control col-md-8 col-xs-12" name="account[]" multiple="multiple" required>
                                            <option value=""></option>
                                            <?php foreach($m_account as $g){ ?>
                                            <option value="<?php echo $g->acctmfg1; ?>"><?php echo $g->acctname ; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <?php if($user_id_group <> 2 and $user_id_group <> 5 and $user_id_group <> 4 and $lock == 0 and $user_status == 1)  { ?>
                                <div class="item form form-group">
                                    <div class="col-md-12">
                                        <button id="btn-show" type="submit" class="btn btn-block btn-primary btn-xs"><?php echo 'Input Item Budget'; ?></button>                                 
                                    </div>
                                </div>
                                <?php } ?>
                            </div>

       
                            <?php if($user_id_group == 0 and $lock == 0) { ?>
                            <div class="row">
                                <div class="col-md-12">
                                    <button id="btn-alocation" type="submit" class="btn btn-block btn-primary btn-xs"><?php echo lang('lbl_alocation_process'); ?></button>
                                </div>
                            </div>
</br>
                        	<div class ="item form form-group">
                                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="divisi">
                                        <?php echo 'Product Charge'; ?>
                                    </label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select id="team" class="form-control col-md-8 col-xs-12" name="team" >
                                            <option value=""></option>	
                                        </select>
                                    </div>
                                </div>
                            <div class="spinner-ln" id="loader">
                                <div class="rect1"></div>
                                <div class="rect2"></div>
                                <div class="rect3"></div>
                                <div class="rect4"></div>
                                <div class="rect5"></div>
                            </div>
                            <?php } ?>
                          </div>
                    </div>
                </form>
            </div>
            <div class="tab-pane" id="tab2">	
                <table class="table table-bordered table-custom table-hover table-freeze fixed-header table-download" col-freeze="1">

                    <thead>
                        <tr>

                            <th class ="text-center" width ="400px"> <?php echo lang('lbl_account'); ?></th>
                            <?php 
                            for($i=1;$i<=12;$i++) {
                                echo '<th class ="text-center" width ="50px" >'.lang('lbl_'.strtolower(date('F',strtotime('2017'.'-'.sprintf('%02d',$i).'-01')))).'</th>';
                            }
                            ?>
                            <th width="80px" class="text-center"><?php echo lang('lbl_totalbgt'); ?></th>
                            <th class ="text-center" width ="50px"><?php echo 'Actual s/d '. lang('lbl_'.strtolower(date('F',strtotime($bulan_actual)))); ?></th>
                            <th class ="text-center" width ="50px"><?php echo lang('lbl_estimate'); ?></th>
                            <th class ="text-center" width ="80px"><?php echo lang('lbl_budget2').post('tahun'); ?></th>
                            <th class ="text-center" width ="40px"><?php echo lang('lbl_achievement'); ?></th>
                            <th class ="text-center" width ="40px"><?php echo lang('lbl_increase'); ?></th>

                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<lang key="no_edited_data" value="<?php echo lang('lbl_no_edited_data'); ?>"></lang>
<lang key="reason_for_the_change_of_data_on_behalf_of" value="<?php echo lang('lbl_reason_for_the_change_of_data_on_behalf_of'); ?>"></lang>
<div class="overlay-wrap hidden">
    <div class="overlay-shadow"></div>
    <div class="overlay-content">
        <div class="spinner"></div>
        <p><?php echo lang('lbl_please_wait'); ?>...</p>
    </div>
</div>


<div class="modal fade dialog" id="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-one">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <h4 class="modal-title" id="myModalLabel"><?php echo lang('lbl_inputbudget'); ?></h4>
            </div>
            <div class="modal-body">
                <form class="form-horizontal form-label-left" method="post" action="#" id="form2">
                    <div class="form-group">
                        <label class="col-xs-12"><strong><?php echo lang('lbl_are_you_sure_to_save_this_data'); ?> : </strong></label>
                    </div>
                    <div id="form-content"></div>
                    <br />
                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-4 col-sm-offset-5">
                            <button id="send" type="submit" class="btn btn-success btn-xs"><?php echo lang('lbl_save'); ?></button>
                            <button type="reset" class="btn btn-danger btn-xs" onclick="$('#modal').modal('hide'); return false;"><?php echo lang('lbl_cancel'); ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<lang key="upload" value="<?php echo lang('lbl_upload'); ?>"></lang>
<lang key="allowed_file" value="<?php echo lang('lbl_allowed_file'); ?>"></lang>
<lang key="timeout" value="<?php echo lang('lbl_timeout'); ?>"></lang>
<lang key="datatable" value="<?php echo $datatable; ?>"></lang>
<lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>

<div class="modal fade dialog" id="modal-import" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-one">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('lbl_import'); ?></h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-success alert-dismissible fade in" role="alert">
                    <span class="msg"></span>
                </div>
                <form class="form-horizontal form-label-left" method="post" action="budget/set_budget_byacc/import" id="form-import">
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="file">
                            <?php echo lang('lbl_file'); ?> (*.csv)
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <div class="input-group">
                                <input class="form-control" id="nama_file" disabled>
                                <input type="hidden" name="file" id="link_file" />
                                <span class="input-group-btn">
                                    <label class="btn btn-xs btn-info" id="btn-upload" for="upload-file">Upload</label>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="delimiter">
                            <?php echo lang('lbl_delimiter'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select class="form-control" name="delimiter">
                                <option value=","><?php echo lang('lbl_comma'); ?> (,)</option>
                                <option value=";"><?php echo lang('lbl_semicolon'); ?> (;)</option>
                            </select>
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="import_department">
                            <?php echo lang('lbl_department'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <select class="form-control" name="import_department" id="import_department">
                            </select>
                        </div>
                    </div>
                    <div id="div_import_type">
                        <div class="item form-group">
                            <label class="control-label col-md-2 col-sm-3 col-xs-12" for="import_charge">
                                <?php echo lang('lbl_charge_product'); ?>
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <select class="form-control" name="import_charge" id="import_charge">
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div id="div_import_type">
                        <div class="item form-group">
                            <label class="control-label col-md-2 col-sm-3 col-xs-12" for="import_branch">
                                <?php echo lang('lbl_branch'); ?>
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <select class="form-control" name="import_branch" id="import_branch">
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div id="div_import_type">
                        <div class="item form-group">
                            <label class="control-label col-md-2 col-sm-3 col-xs-12" for="import_alokasi">
                                <?php echo 'Alocation Type'; ?>
                            </label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <select class="form-control" name="import_alokasi" id="import_alokasi">
                                    <?php foreach($alokasi as $d){ ?>
                                    <option value="<?php echo $d->id_alokasi; ?>"><?php echo $d->nama_alokasi; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <br />
                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-2">
                            <button id="send-import" type="submit" class="btn btn-success btn-xs"><?php echo lang('lbl_import'); ?></button>
                            <button type="reset" class="btn btn-danger btn-xs" onclick="$('#modal-import').modal('hide'); return false;"><?php echo lang('lbl_cancel'); ?></button>
                        </div>
                    </div>
                </form>
                <form id="file-upload" action="upload/upload_file" method="POST" enctype="multipart/form-data" class="hidden">
                    <input type="file" name="file" id="upload-file" />
                    <input type="hidden" name="dokumen" value="dokumen"/>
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
<div class="modal fade dialog" id="modal-confirm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-one">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('lbl_confirm'); ?></h4>
            </div>
            <div class="modal-body"></div>
            <div class="modal-footer">
                <div class="pull-right">
                    <a class="btn btn-success btn-xs" id="confirm-yes" onclick=""><?php echo lang('lbl_yes'); ?></a>
                    <a class="btn btn-danger btn-xs" onclick="$('#modal-confirm').modal('hide'); return false;"><?php echo lang('lbl_no'); ?></a>
                </div>
                <div class="clearfix"></div>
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