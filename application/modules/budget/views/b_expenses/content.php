<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo $title; ?></div>
            </div>
            <div class="pull-right">

                <?php if($access['input']) { ?>
                <a class="btn btn-primary btn-xs btn-input" data-value="0"><i class="fa fa-plus"></i> &nbsp; <?php echo lang('lbl_add_new'); ?></a>
                <?php } ?>
            </div>
            <div class="clearfix"></div>
        </div>
        <div class="row-panel">
            <form class="form-panel">
                
                <label><?php echo lang('lbl_branch'); ?></label>
                <select class="form-control" id="panel_branch">
                    <?php foreach($branch as $d){ ?>
                    <option value="<?php echo $d->kode_branch; ?>"><?php echo $d->branch_name; ?></option>
                    <?php } ?>
                </select>
                
                <label><?php echo lang('lbl_division'); ?></label>
                <select class="form-control" id="panel_kode_divisi">
                    <?php foreach($divisi as $d){ ?>
                    <option value="<?php echo $d->noaccount; ?>"><?php echo $d->keterangan; ?></option>
                    <?php } ?>
                </select>
               <label><?php echo lang('lbl_year'); ?></label>
                <select class="form-control" id="panel_year">
                    <?php for($i = date('Y'); $i >= $start_year; $i--){ ?>
                    <option value="<?php echo $i; ?>"<?php if($i == date('Y')) echo ' selected'; ?>><?php echo $i; ?></option>
                    <?php } ?>
                </select>
                
            </form>
        </div>
    </div>
    <table class="table table-striped table-bordered table-hover table-custom" id="datatable">
        <thead>
            <tr>
                <th width="10px"><?php echo lang('lbl_number'); ?></th>
                <th width="60px"><?php echo lang('lbl_account'); ?></th>
                <th width="200px"><?php echo lang('lbl_accname'); ?></th>
                <th class="align-right" width="80px"><?php echo 'YTD'. ' ' . $i.' '; ?></th>
                <th class="align-right" width="80px"><?php echo lang('lbl_estimate'). ' ' . lang('lbl_'.strtolower(date('F',strtotime(post('tahun'))))); ?></th>
				<th class="align-right" width="80px"><?php echo lang('lbl_budget'). ' ' . lang('lbl_'.strtolower(date('F',strtotime(post('tahun'))))); ?></th>
                <th class="align-right" width="80px"><?php echo 'Over'. ' ' . lang('lbl_'.strtolower(date('F',strtotime(post('tahun').'-'.sprintf('%02d',$i).'-01')))).' '; ?></th>
                <th class="align-right" width="80px"><?php echo lang('lbl_increase'). ' ' . lang('lbl_'.strtolower(date('F',strtotime(post('tahun').'-'.sprintf('%02d',$i).'-01')))).' '; ?></th>
                <?php for($i=1; $i<=12; $i++){ ?>

	            	<th class="align-right" width="80px">	<?php echo lang('lbl_budget') . ' ' . lang('lbl_'.strtolower(date('F',strtotime('2016-'.$i.'-01')))) ;?></th>

                <?php } ?>
                    
                <th class="align-right" width="80px"><?php echo 'Budget 2018'; ?></th>    
                <th class="align-center status"></th>
                
                

            </tr>
        </thead>
    </table>
</div>


<lang key="edit" value="<?php echo lang('lbl_edit'); ?>"></lang>
<lang key="quantity" value="<?php echo lang('lbl_quantity'); ?>"></lang>
<lang key="remove" value="<?php echo lang('lbl_remove'); ?>"></lang>
<lang key="datatable" value="<?php echo $datatable; ?>"></lang>
<lang key="datatable_additional" value="<?php echo $datatable_additional; ?>"></lang>
<lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>
<lang key="distribution_quantity_can_not_be_less_or_more_than" value="<?php echo lang('lbl_distribution_quantity_can_not_be_less_or_more_than'); ?>"></lang>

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
                <form class="form-horizontal form-label-left" method="post" action="budget/b_expenses/save" id="form">
                	<input type="hidden" name="id" id="id" />
                	<input type="hidden" name="tabel" id="tabel" />
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="branch">
                            <?php echo lang('lbl_branch'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="entity" class="form-control col-md-7 col-xs-12" name="entity" autocomplete="off" value="" type="text" disabled />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="cost_center">
                            <?php echo lang('lbl_cost_center'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="cost_center" class="form-control col-md-7 col-xs-12" name="cost_center" autocomplete="off" value="" type="text" disabled />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="gl_account">
                            <?php echo lang('lbl_gl_account'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="gl_account" class="form-control col-md-7 col-xs-12" name="gl_account" autocomplete="off" value="" type="text" disabled />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="description">
                            <?php echo lang('lbl_gl_description'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="gl_description" class="form-control col-md-7 col-xs-12" name="gl_description" autocomplete="off" value="" type="text" disabled />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="nip">
                            <?php echo lang('lbl_employee'); ?>
                        </label>
                        <div class="col-md-5 col-sm-5 col-xs-5">
                            <select id="nip" class="form-control col-md-7 col-xs-12" name="nip[]" required></select>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <input type="number" name="jml[]" class="form-control col-md-7 col-xs-12 jml" autocomplete="off" placeholder="<?php echo lang('lbl_quantity'); ?>" required />
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                        	<a href="javascript:;" id="add-employee" class="btn btn-xs btn-primary"><i class="fa fa-plus"></i> <?php echo lang('lbl_add'); ?></a>
                        </div>
                    </div>
                    <div id="employee-list"></div>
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
<div class="modal fade dialog" id="modal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                <form class="form-horizontal form-label-left" method="post" action="transaction/apks/save_edit" id="edit_form">
                	<input type="hidden" name="id" id="edit_id" />
                	<input type="hidden" name="tabel" id="edit_tabel" />
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="edit_distributor">
                            <?php echo lang('lbl_distributor'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="edit_distributor" class="form-control col-md-7 col-xs-12" name="distributor" autocomplete="off" value="" type="text" disabled />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="edit_branch">
                            <?php echo lang('lbl_branch'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="edit_branch" class="form-control col-md-7 col-xs-12" name="branch" autocomplete="off" value="" type="text" disabled />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="edit_kode">
                            <?php echo lang('lbl_code'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="edit_kode" class="form-control col-md-7 col-xs-12" name="kode" autocomplete="off" value="" type="text" disabled />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="edit_outlet">
                            <?php echo lang('lbl_outlet'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="edit_outlet" class="form-control col-md-7 col-xs-12" name="outlet" autocomplete="off" value="" type="text" disabled />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="edit_alamat">
                            <?php echo lang('lbl_address'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="edit_alamat" class="form-control col-md-7 col-xs-12" name="alamat" autocomplete="off" value="" type="text" disabled />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="edit_produk">
                            <?php echo lang('lbl_product'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="edit_produk" class="form-control col-md-7 col-xs-12" name="produk" autocomplete="off" value="" type="text" disabled />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="edit_qty">
                            <?php echo lang('lbl_quantity'); ?>
                        </label>
                        <div class="col-md-3 col-sm-3 col-xs-6">
                            <input id="edit_qty" class="form-control col-md-7 col-xs-12" name="qty" autocomplete="off" value="" type="text" disabled />
                        </div>
                        <div class="col-md-3 col-sm-3 col-xs-6" id="edit-unit">
                            <?php echo lang('lbl_box'); ?>
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="edit_alasan">
                            <?php echo lang('lbl_reason'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input id="edit_alasan" class="form-control col-md-7 col-xs-12" name="alasan" autocomplete="off" value="" type="text" required />
                        </div>
                    </div>
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="edit_nip">
                            <?php echo lang('lbl_employee'); ?>
                        </label>
                        <div class="col-md-5 col-sm-5 col-xs-5">
                            <select id="edit_nip" class="form-control col-md-7 col-xs-12" name="nip[]" required></select>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                            <input type="number" name="jml[]" class="form-control col-md-7 col-xs-12 edit_jml" autocomplete="off" placeholder="<?php echo lang('lbl_quantity'); ?>" required />
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                        	<a href="javascript:;" id="edit_add-employee" class="btn btn-xs btn-primary"><i class="fa fa-plus"></i> <?php echo lang('lbl_add'); ?></a>
                        </div>
                    </div>
                    <div id="edit_employee-list"></div>
                    <br />
                    <div class="form-group">
                        <div class="col-md-6 col-md-offset-2">
                            <button id="edit_send" type="submit" class="btn btn-success btn-xs"><?php echo lang('lbl_save'); ?></button>
                            <button type="reset" class="btn btn-danger btn-xs" onclick="$('#modal2').modal('hide'); return false;"><?php echo lang('lbl_cancel'); ?></button>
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