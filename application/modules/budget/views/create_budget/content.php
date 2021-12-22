<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo $title; ?></div>
            </div>

            <div class="pull-right">                
                <?php if($access['input']) { ?>
                <a class="btn btn-primary btn-xs btn-input" data-value="0"><i class="fa fa-plus"></i> &nbsp; <?php echo lang('lbl_create_newbudget'); ?></a>
                <?php } ?>
            </div>

            
            <div class="clearfix"></div>
        
 
    </div>
</div>
    <table class="table table-striped table-bordered table-hover table-custom" id="datatable">
        <thead>
            <tr>
                <th width="10px"><?php echo lang('lbl_number'); ?></th>
                <th><?php echo lang('lbl_transaction_table'); ?></th>
                <th width="200px" class="align-center"><?php echo lang('lbl_status'); ?></th>
                <th width="150px" class="align-center action"><?php echo lang('lbl_action'); ?></th>
            </tr>
        </thead>
    </table>
</div>

<lang key="datatable" value="<?php echo $datatable; ?>"></lang>
<lang key="add_new" value="<?php echo lang('lbl_create_newbudget'); ?>"></lang>
<lang key="edit" value="<?php echo lang('lbl_edit'); ?>"></lang>
<lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>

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
                <form class="form-horizontal form-label-left" method="post" action="budget/create_budget/save" id="form">
                    <input type="hidden" name="id" value="0" id="id" />
                    <div class="item form-group">
                        <label class="control-label col-md-3 col-sm-4 col-xs-12" for="tahun">
                            <?php echo lang('lbl_year'); ?>
                        </label>
                        <div class="col-md-5 col-sm-5 col-xs-12">
                            <input id="tahun" class="form-control col-md-7 col-xs-12" name="tahun" autocomplete="off" value="<?php echo date('Y')+1; ?>" type="number" required />
                            <input type="hidden" name="tabel" id="tabel" value="0" />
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
