<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo $title; ?></div>
            </div>
            <div class="pull-right">
                <?php if($access['delete']) { ?>
                <a class="btn btn-danger btn-xs" id="btn-delete-selected"><i class="fa fa-trash"></i> &nbsp; <?php echo lang('lbl_delete_selected_data'); ?></a>
                <?php } if($access['input']) { ?>
                <a class="btn btn-primary btn-xs btn-input" data-value="0"><i class="fa fa-plus"></i> &nbsp; <?php echo lang('lbl_add_new'); ?></a>
                <?php } ?>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="tab-content">
    	<div class="tab-pane active" id="tab1">
            <table class="table table-striped table-bordered table-hover table-custom" id="datatable">
                <thead>
                    <tr>
                        <th width="10px"><input type="checkbox" id="chk_all" /></th>
                        <th width="150px"><?php echo lang('lbl_trademark'); ?></th>
                        <th width="150px"><?php echo lang('lbl_regnumber'); ?></th>
                        <th width="150px"><?php echo lang('lbl_regname'); ?></th>
                        <th width="100px"><?php echo lang('lbl_regdate'); ?></th>
                        <th width="100px"><?php echo lang('lbl_effective'); ?></th>
                        <th width="100px"><?php echo lang('lbl_duedate'); ?></th>
                        <th width="200px"><?php echo lang('lbl_docori'); ?></th>
                        <th width="200px"><?php echo lang('lbl_doccopy'); ?></th>
                        <th width="200px"><?php echo lang('lbl_email'); ?></th>
                		<th width="200px"><?php echo lang('lbl_ccemail'); ?></th>
                        <th width="300px"><?php echo lang('lbl_file'); ?></th>
                        <th width="40px" class="text-center status"><?php echo lang('lbl_status'); ?></th>
                        <th width="100px" class="text-center action"><?php echo lang('lbl_action'); ?></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<lang key="upload" value="<?php echo lang('lbl_upload'); ?>"></lang>
<lang key="allowed_file" value="<?php echo lang('lbl_allowed_file'); ?>"></lang>
<lang key="timeout" value="<?php echo lang('lbl_timeout'); ?>"></lang>
<lang key="datatable" value="<?php echo $datatable; ?>"></lang>
<lang key="datatable_additional" value="<?php echo $datatable_additional; ?>"></lang>
<lang key="add_new" value="<?php echo lang('lbl_add_new'); ?>"></lang>
<lang key="edit" value="<?php echo lang('lbl_edit'); ?>"></lang>
<lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>
<lang key="are_you_sure_to_delete_this_data" value="<?php echo lang('lbl_are_you_sure_to_delete_this_data'); ?>"></lang>
<lang key="no_data_selected" value="<?php echo lang('lbl_no_data_selected'); ?>"></lang>
<lang key="datas_selected" value="<?php echo lang('lbl_datas_selected'); ?>"></lang>
<lang key="are_you_sure_to_delete_the_selected_data" value="<?php echo lang('lbl_are_you_sure_to_delete_the_selected_data'); ?>"></lang>
<lang key="are_you_sure_to_merge_the_selected_data" value="<?php echo lang('lbl_are_you_sure_to_merge_the_selected_data'); ?>"></lang>
<lang key="must_be_at_least_2_data_selected" value="<?php echo lang('lbl_must_be_at_least_2_data_selected'); ?>"></lang>
<lang key="must_be_in_the_same_branch" value="<?php echo lang('lbl_must_be_in_the_same_branch')?>"></lang>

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
                <form class="form-horizontal form-label-left" method="post" action="documents/trademark/save" id="form">
                    <input type="hidden" name="id" value="0" id="id" />
                		
                    <div class="item form-group">
                    	<label class="control-label col-md-2 col-sm-3 col-xs-12" for="merkdg">
                            <?php echo lang('lbl_trademark'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" name="merkdg" id="merkdg" class="form-control col-md-9 col-xs-12" autocomplete="off" required />
                        </div>
                    </div>   
                    
                    <div class="item form-group">
                    	<label class="control-label col-md-2 col-sm-3 col-xs-12" for="nodaftar">
                            <?php echo lang('lbl_regnumber'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" name="nodaftar" id="nodaftar" class="form-control col-md-9 col-xs-12" autocomplete="off" required />
                        </div>
                    </div>   
                    
                    <div class="item form-group">
                    	<label class="control-label col-md-2 col-sm-3 col-xs-12" for="pendaftar">
                            <?php echo lang('lbl_regname'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" name="pendaftar" id="pendaftar" class="form-control col-md-9 col-xs-12" autocomplete="off" required />
                        </div>
                    </div>   
                    
                    <div class="item form-group">
                    	<label class="control-label col-md-2 col-sm-3 col-xs-12" for="tgldaftar">
                            <?php echo lang('lbl_regdate'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="tgldaftar" class="form-control datepicker" name="tgldaftar" autocomplete="off" value="<?php echo date("Y-m-d"); ?>"  type="text" placeholder= "dd-mm-yyyy"  />
                        </div>
                    </div>   
                           
                    
                    <div class="item form-group">
                    	<label class="control-label col-md-2 col-sm-3 col-xs-12" for="tglterima">
                            <?php echo lang('lbl_recdate'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="tglterima" class="form-control datepicker" name="tglterima" autocomplete="off" value="<?php echo date("Y-m-d"); ?>"  type="text" placeholder= "dd-mm-yyyy"  />
                        </div>
                    </div>   
                    
                    <div class="item form-group">
                    	<label class="control-label col-md-2 col-sm-3 col-xs-12" for="periode1">
                            <?php echo lang('lbl_effective'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="periode1" class="form-control datepicker" name="periode1" autocomplete="off" value="<?php echo date("Y-m-d"); ?>"  type="text" placeholder= "dd-mm-yyyy"  />
                        </div>
                    </div>   
                    
                    <div class="item form-group">
                    	<label class="control-label col-md-2 col-sm-3 col-xs-12" for="periode2">
                            <?php echo lang('lbl_duedate'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="periode2" class="form-control datepicker" name="periode2" autocomplete="off" value="<?php echo date("Y-m-d"); ?>"  type="text" placeholder= "dd-mm-yyyy"  />
                        </div>
                    </div>   
                    
                    <div class="item form-group">
                    	<label class="control-label col-md-2 col-sm-3 col-xs-12" for="reviewdt">
                            <?php echo lang('lbl_reviewdate'); ?>
                        </label>
                        <div class="col-md-8 col-sm-8 col-xs-12">
                            <input id="reviewdt" class="form-control datepicker" name="reviewdt" autocomplete="off" value="<?php echo date("Y-m-d"); ?>"  type="text" placeholder= "dd-mm-yyyy"  />
                        </div>
                    </div>   
                    
                    <div class="item form-group">
                    	<label class="control-label col-md-2 col-sm-3 col-xs-12" for="docori">
                            <?php echo lang('lbl_docori'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" name="docori" id="docori" class="form-control col-md-9 col-xs-12" autocomplete="off" required />
                        </div>
                    </div>   
                    
                    <div class="item form-group">
                    	<label class="control-label col-md-2 col-sm-3 col-xs-12" for="doccopy">
                            <?php echo lang('lbl_doccopy'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" name="doccopy" id="doccopy" class="form-control col-md-9 col-xs-12" autocomplete="off" required />
                        </div>
                    </div>   

                    <div class="item form-group">
                    	<label class="control-label col-md-2 col-sm-3 col-xs-12" for="email">
                            <?php echo lang('lbl_email'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <input type="text" name="email" id="email" class="form-control col-md-9 col-xs-12" autocomplete="off" required />
                        </div>
                    </div>   

                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="ccemail">
                            <?php echo lang('lbl_ccemail'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <textarea input type ="textarea" id="ccemail" class="form-control col-md-7 col-xs-12" name="ccemail" autocomplete="off" value="" type="text" placeholder="Gunakan tanda pemisah koma (,) dan spasi untuk pengisian lebih dari satu email" ></textarea>         
                        </div>
                    </div>
                                        
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="status">
                            <?php echo lang('lbl_status'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <div class="radio inline-block">
                                <label>
                                    <input type="radio" name="status" id="status1" value="1" checked /> <?php echo lang('lbl_active'); ?>
                                </label>
                            </div>
                            <div class="radio inline-block">
                                <label>
                                    <input type="radio" name="status" id="status0" value="0" /> <?php echo lang('lbl_inactive'); ?>
                                </label>
                            </div>
                        </div>
                    </div>                          
                                        
                    <div class="item form-group">
                        <label class="control-label col-md-2 col-sm-3 col-xs-12" for="file">
                            <?php echo lang('lbl_file'); ?>
                        </label>
                        <div class="col-md-9 col-sm-9 col-xs-12">
                            <div class="input-group">
                                <input id="file-name" type="text" class="form-control"  disabled="" />
                                <input id="dokumen" name="file" type="hidden" class="form-control"/>
                                <input id="old_dokumen" name="old_file" type="hidden" class="form-control" />
                            <span class="input-group-btn">
                                <label id="btn-upload" class="btn btn-xs btn-info" for="upload-file"><?php echo lang('lbl_upload'); ?></label>
                            </span>
                            </div>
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