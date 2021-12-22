<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo lang('lbl_edit_profile'); ?></div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="fixed-content">
    	<div class="container">
            <form class="form-horizontal form-label-left content-padding" method="post" action="profile/save_edit_profile" id="form">
                <div class="alert alert-success alert-dismissible fade in" role="alert">
                    <span class="msg"></span>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="nip">
                        <?php echo lang('lbl_employee_id'); ?>
                    </label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <input type="text" name="nip" id="nip" class="form-control" value="<?php echo $user_nip; ?>" required autocomplete="off" readonly />
                    </div>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="nama">
                        <?php echo lang('lbl_name'); ?>
                    </label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <input type="text" name="nama" id="nama" class="form-control" value="<?php echo $user_name; ?>" required autocomplete="off" readonly />
                    </div>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="email">
                        <?php echo lang('lbl_email'); ?>
                    </label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <input type="email" name="email" id="email" class="form-control" value="<?php echo $user_email; ?>" required autocomplete="off" />
                    </div>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="telepon">
                        <?php echo lang('lbl_phone'); ?>
                    </label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <input type="text" name="telepon" id="telepon" class="form-control" value="<?php echo $user_telepon; ?>" autocomplete="off" />
                    </div>
                </div>
                <div class="item form form-group">
                    <div class="col-md-6 col-md-offset-2">
                        <button id="send" type="submit" class="btn btn-success btn-xs"><?php echo lang('lbl_save'); ?></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>