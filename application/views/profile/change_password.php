<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo lang('lbl_change_password'); ?></div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="fixed-content">
    	<div class="container">
            <form class="form-horizontal form-label-left content-padding" method="post" action="profile/save_change_password" id="form">
                <div class="alert alert-success alert-dismissible fade in" role="alert">
                    <span class="msg"></span>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="old_password">
                        <?php echo lang('lbl_old_password'); ?>
                    </label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <input type="password" name="old_password" id="old_password" class="form-control" required autocomplete="off" />
                    </div>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="password">
                        <?php echo lang('lbl_new_password'); ?>
                    </label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <input type="password" name="password" id="password" class="form-control" required autocomplete="off" />
                    </div>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="confirm">
                        <?php echo lang('lbl_confirm_new_password'); ?>
                    </label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <input type="password" id="confirm" class="form-control" autocomplete="off" />
                    </div>
                </div>
                <div class="item form form-group">
                    <div class="col-md-6 col-md-offset-2">
                        <button id="send" type="submit" class="btn btn-success btn-xs"><?php echo lang('lbl_change_password'); ?></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<lang key="confirm_password_incorrect" value="<?php echo lang('lbl_confirm_password_incorrect'); ?>"></lang>
<lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>