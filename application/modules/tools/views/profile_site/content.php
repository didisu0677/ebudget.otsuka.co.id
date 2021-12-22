<div class="main-content screen-fix">
    <div class="panel-page">
        <div class="row-panel">
            <div class="pull-left">
                <div class="title-page"><?php echo $title; ?></div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
    <div class="fixed-content">
    	<div class="container">
            <form class="form-horizontal form-label-left content-padding" method="post" action="tools/profile_site/save" id="form">
                <div class="alert alert-success alert-dismissible fade in" role="alert">
                    <span class="msg"></span>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="judul">
                        <?php echo lang('lbl_title'); ?>
                    </label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <input type="text" name="judul" id="judul" class="form-control" value="<?php echo $site_title; ?>" required autocomplete="off" />
                    </div>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="deskripsi">
                        <?php echo lang('lbl_description'); ?>
                    </label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <input type="text" name="deskripsi" id="deskripsi" class="form-control" value="<?php echo $site_description; ?>" required autocomplete="off" />
                    </div>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="perusahaan">
                        <?php echo lang('lbl_company_name'); ?>
                    </label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <input type="text" name="perusahaan" id="perusahaan" class="form-control" value="<?php echo $site_company; ?>" required autocomplete="off" />
                    </div>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="logo">
                        <?php echo lang('lbl_logo'); ?><br />
                        <small><?php echo lang('lbl_recomended'); ?> : 150 x 58 (px)<small>
                    </label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <div class="thumbnail">
                            <img src="userdata/site-profile/<?php echo $site_logo; ?>" id="image-upload" />
                        </div>
                        <br />
                        <label for="upload-icon" class="btn btn-info btn-xs" id="btn-upload"><?php echo lang('lbl_upload'); ?></label>
                        <input type="hidden" name="icon" id="icon" value="" />
                        <input type="hidden" name="old_icon" id="icon-old" value="<?php echo $site_logo; ?>" />
                    </div>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="textarea">
                        <?php echo lang('lbl_favicon'); ?><br />
                        <small><?php echo lang('lbl_recomended'); ?> : 32 x 32 (px)<small>
                    </label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <div class="thumbnail">
                            <img src="userdata/site-profile/<?php echo $site_favicon; ?>" id="image-upload2" />
                        </div>
                        <br />
                        <label for="upload-icon2" class="btn btn-info btn-xs" id="btn-upload2"><?php echo lang('lbl_upload'); ?></label>
                        <input type="hidden" name="icon2" id="icon2" value="" />
                        <input type="hidden" name="old_icon2" id="icon-old2" value="<?php echo $site_favicon; ?>" />
                    </div>
                </div>
                <div class="item form form-group">
                    <label class="control-label col-md-2 col-sm-2 col-xs-12" for="tahun_mulai">
                        <?php echo lang('lbl_start_year'); ?>
                    </label>
                    <div class="col-md-3 col-sm-3 col-xs-12">
                        <input type="number" min="2000" max="<?php echo date('Y'); ?>" name="tahun_mulai" id="tahun_mulai" class="form-control" value="<?php echo $start_year; ?>" required autocomplete="off" />
                    </div>
                </div>
                <br />
                <div class="item form form-group">
                    <div class="col-md-6 col-md-offset-2">
                        <button id="send" type="submit" class="btn btn-success btn-xs"><?php echo lang('lbl_save'); ?></button>
                    </div>
                </div>
            </form>
            <form id="file-upload" action="upload/upload_image_crop2" method="POST" enctype="multipart/form-data" class="hidden">
                <input type="hidden" name="file" value="temp_folder">
                <input type="hidden" name="image_width" value="150">
                <input type="hidden" name="image_height" value="58">
                <input type="hidden" name="r" value="54">
                <input type="hidden" name="g" value="142">
                <input type="hidden" name="b" value="224">
                <input type="file" name="image" id="upload-icon"/>
            </form>
            <form id="file-upload2" action="upload/upload_image_crop2" method="POST" enctype="multipart/form-data" class="hidden">
                <input type="hidden" name="file" value="temp_folder2">
                <input type="hidden" name="image_width" value="32">
                <input type="hidden" name="image_height" value="32">
                <input type="file" name="image" id="upload-icon2"/>
            </form>
        </div>
    </div>
</div>

<lang key="please_wait" value="<?php echo lang('lbl_please_wait'); ?>"></lang>
<lang key="upload" value="<?php echo lang('lbl_upload'); ?>"></lang>
