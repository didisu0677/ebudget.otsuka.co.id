<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo $title; ?></div>
            </div>
            <div class="pull-right">
                     
                <?php if($access['input']) { ?>
            		<button type="button" class="btn btn-xs btn-success" id="popover-clone" data-placement="left">
					<i class="fa fa-clone"></i> &nbsp; <?php echo lang('lbl_copy_budget'); ?>
					</button>
	            <?php } ?>
	     	                
                <?php if($access['delete']) { ?>
                <a class="btn btn-danger btn-xs" id="btn-delete-selected"><i class="fa fa-trash"></i> &nbsp; <?php echo lang('lbl_delete_selected_data'); ?></a>
                <?php } if($access['input']) { ?>
                <a class="btn btn-primary btn-xs btn-input" id="btn-add-new" data-value="0"><i class="fa fa-plus"></i> &nbsp; <?php echo lang('lbl_add_new'); ?></a>
                <?php } ?>

               	<button class="btn btn-success btn-xs" type="button" id="export"><?php echo lang('lbl_export_to_excel'); ?></button>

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
            <form class="form-panel">
                <label><?php echo lang('lbl_year'); ?></label>
                <select class="form-control" id="panel_tahun" name ="panel_tahun">
                    <?php foreach($tahun as $d){ ?>
                    <option value="<?php echo $d->tahun; ?>"><?php echo $d->tahun; ?></option>
                    <?php } ?>
                </select>
                
                <span class="month-panel">                   
                <label><?php echo lang('lbl_branch'); ?></label>
                <select class="form-control" id="panel_branch" name="panel_branch">
                    <?php foreach($branch as $d){ ?>
    	                <option value="<?php echo $d->kode_branch; ?>"><?php echo $d->branch_name; ?></option>
                    <?php } ?>
                </select>                
                </span>
                
                <label><?php echo lang('lbl_division'); ?></label>
                <select class="form-control" id="panel_kode_divisi" name="panel_kode_divisi">
                    <?php foreach($divisi as $d){ ?>
                    <option value="<?php echo $d->noaccount; ?>"><?php echo $d->keterangan; ?></option>
                    <?php } ?>
                </select>
             </form>
        </div>
    </div>
    
    
    <div class="fixed-content">
        <table class="table table-striped table-bordered table-hover table-custom">
            <thead>
                <tr>
                    <th width="10px"><input type="checkbox" id="chk_all" /></th>
                    <th><?php echo lang('lbl_account'); ?></th>
                    <th class ="text-center" width ="80px"><?php echo 'YTD'; ?></th>
                    <th class ="text-center" width ="80px"><?php echo lang('lbl_estimate'); ?></th>
					<th class ="text-center" width ="80px"><?php echo lang('lbl_budget2').post('tahun'); ?></th>
					<th class ="text-center" width ="80px"><?php echo lang('lbl_over'); ?></th>
					<th class ="text-center" width ="80px"><?php echo lang('lbl_increase'); ?></th>
                    <?php 
                    for($i=1;$i<=12;$i++) {
	            		echo '<th class ="text-center" width ="80px" >'.lang('lbl_'.strtolower(date('F',strtotime('2017'.'-'.sprintf('%02d',$i).'-01')))).'</th>';
	        		}
	        		?>
	        		<th width="80px" class="text-center"><?php echo lang('lbl_totalbgt'); ?></th>
                    <th width="40px" class="text-center">#</th>
                    <th width="70px" class="text-center"><?php echo lang('lbl_action'); ?></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<lang key="add_new" value="<?php echo lang('lbl_add_new'); ?>"></lang>
<lang key="edit" value="<?php echo lang('lbl_edit'); ?>"></lang>
<lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>
<lang key="are_you_sure_to_delete_this_data" value="<?php echo lang('lbl_are_you_sure_to_delete_this_data'); ?>"></lang>
<lang key="no_data_selected" value="<?php echo lang('lbl_no_data_selected'); ?>"></lang>
<lang key="datas_selected" value="<?php echo lang('lbl_datas_selected'); ?>"></lang>
<lang key="are_you_sure_to_delete_the_selected_data" value="<?php echo lang('lbl_are_you_sure_to_delete_the_selected_data'); ?>"></lang>

<lang key="remove" value="<?php echo lang('lbl_remove'); ?>"></lang>
<lang key="organogram_successfully_cloned" value="<?php echo lang('lbl_organogram_successfully_cloned'); ?>"></lang>
<lang key="can_not_do_a_clone_on_the_same_year" value="<?php echo lang('lbl_can_not_do_a_clone_on_the_same_year'); ?>"></lang>
<lang key="organogram_not_empty" value="<?php echo lang('lbl_organogram_not_empty'); ?>"></lang>
<lang key="are_you_sure_to_remove_organogram" value="<?php echo lang('lbl_are_you_sure_to_remove_this_organogram'); ?>"></lang>

<lang key="division" value="<?php echo lang('lbl_division'); ?>"></lang>
<lang key="period" value="<?php echo lang('lbl_budget') .' '.lang('lbl_period'); ?>"></lang>
<lang key="branch" value="<?php echo lang('lbl_branch'); ?>"></lang>
<lang key="budget_successfully_cloned" value="<?php echo lang('lbl_budget_successfully_cloned'); ?>"></lang>




<div class="modal fade dialog" id="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-one">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
            <h4 class="modal-title" id="myModalLabel"></h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-success alert-dismissible fade in" role="alert">
                    <span class="msg"></span>
                </div>
                <form class="form-horizontal form-label-left" method="post" action="budget/set_budget/save" id="form">
                    <div class="item form-group">

                        <div class="col-md-10 col-sm-10 col-xs-12">
                            <input type="hidden" name="id" id="id" value="" />
                    		<input type="hidden" name="gl_description" id="gl_description" /> 
                    		<input type="hidden" name="tahun_budget" id="tahun_budget" /> 
                    		<input type="hidden" name="level1" id="level1" value =0 /> 
                    		<input type="hidden" name="level2" id="level2" value =0 /> 
                    		<input type="hidden" name="level3" id="level3" value =0 />
                    		<input type="hidden" name="entity" id="entity" /> 
                    		<input type="hidden" name="cost_center" id="cost_center" />
                    		<input type="hidden" name="parent_id" id="parent_id" value="" />


                        </div>
                    </div>

                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="gl_account">
                            <?php echo lang('lbl_gl_account'); ?>
                        </label>
                        <div class="col-md-10 col-sm-10 col-xs-12">
                        <select class="form-control" id="gl_account" name ="gl_account" >
                            <?php foreach($gl_account as $d){ ?>
                            <option value="<?php echo $d->acctmfg1; ?>"><?php echo strtoupper($d->acctname); ?></option>
                            <?php } ?>
                        </select>
                        </div>
                    </div>
                                                            
                                                         
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="entity">
                            <?php echo lang('lbl_branch'); ?>
                        </label>
                        <div class="col-md-10 col-sm-10 col-xs-12">
                        <select class="form-control" id="entity2" name="entity2">
                            <?php foreach($branch as $d){ ?>
                            <option value="<?php echo $d->kode_branch; ?>"><?php echo $d->branch_name; ?></option>
                            <?php } ?>
                        </select>                
                        </div>                                     
                    </div>                   
                     
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="cost_center">
                            <?php echo lang('lbl_cost_center'); ?>
                        </label>
                        <div class="col-md-10 col-sm-10 col-xs-12">
                        	<select class="form-control" id="cost_center2" name="cost_center2" >
                                <?php foreach($divisi as $d){ ?>
                                <option value="<?php echo $d->noaccount; ?>"><?php echo $d->keterangan; ?> </option>
                                <?php } ?>
                        	</select>
                        </div>
                    </div>                   


                    <div id="item_name1" ></div>              

                    <div class="item form-group">
               
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="item_name">
                            <?php echo lang('lbl_budget_item'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="item_name" class="form-control" name="item_name" autocomplete="off" value="" type="text" required placeholder=" type for autocomplete search for use item name that have been used " />
                            <input type="hidden" id="hide_ot">
                        </div>
                    </div>

					<div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="ytd_cur">
                            <?php echo 'Ytd (actual)'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="ytd_cur" class="form-control text-right money" name="ytd_cur" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>
                    
					<div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="estimate">
                            <?php echo lang('lbl_estimate').' (Act)'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="estimate" class="form-control text-right money" name="estimate" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>
                    
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="B_01">
                            <?php echo 'Budget-Jan'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="B_01" class="form-control text-right money" name="B_01" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>
                    
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="B_02">
                            <?php echo 'Budget-Feb'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="B_02" class="form-control text-right money" name="B_02" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>
					
					<div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="B_03">
                            <?php echo 'Budget-Mar'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="B_03" class="form-control text-right money" name="B_03" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>
					
					<div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="B_04">
                            <?php echo 'Budget-Apr'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="B_04" class="form-control text-right money" name="B_04" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>
					
					<div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="B_05">
                            <?php echo 'Budget-May'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="B_05" class="form-control text-right money" name="B_05" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>
					
					<div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="B_06">
                            <?php echo 'Budget-Jun'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="B_06" class="form-control text-right money" name="B_06" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>

					<div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="B_07">
                            <?php echo 'Budget-Jul'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="B_07" class="form-control text-right money" name="B_07" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>
					
					<div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="B_08">
                            <?php echo 'Budget-Aug'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="B_08" class="form-control text-right money" name="B_08" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>
					
					<div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="B_09">
                            <?php echo 'Budget-Sep'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="B_09" class="form-control text-right money" name="B_09" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>
					
					<div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="B_10">
                            <?php echo 'Budget-Oct'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="B_10" class="form-control text-right money" name="B_10" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>

                 	<div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="B_11">
                            <?php echo 'Budget-Nov'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="B_11" class="form-control text-right money" name="B_11" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>

					<div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="B-12">
                            <?php echo 'Budget-Dec'; ?>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <input id="B_12" class="form-control text-right money" name="B_12" autocomplete="off" value="" type="text"  />
                        </div>
                    </div>
                                        
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-2 col-xs-12" for="urutan">
                            <?php echo lang('lbl_order'); ?>
                        </label>
                        <div class="col-md-2 col-sm-2 col-xs-6">
                            <input id="urutan" class="form-control col-md-7 col-xs-12" name="urutan" autocomplete="off" value="" type="number" required />
                        </div>
                    </div>
 
                    <br />
                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-2">
                            <button id="send" type="submit" class="btn btn-success btn-xs"><?php echo lang('lbl_save'); ?></button>
                            <button type="reset" class="btn btn-danger btn-xs" onclick="$('#modal').modal('hide'); return false;"><?php echo lang('lbl_cancel'); ?></button>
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