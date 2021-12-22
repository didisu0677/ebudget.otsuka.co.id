<!DOCTYPE html>
<html lang="en">

<head>
    <base href="<?php echo base_url(); ?>" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

	<title><?php echo $company_initial.' | '.$title_site; ?></title>
	<link href="userdata/profile_site/<?php echo $logo_site; ?>" rel="shortcut icon" />  
        
    <link href="templates/css/bootstrap.min.css" rel="stylesheet">

    <link href="templates/fonts/css/font-awesome.min.css" rel="stylesheet">
    <link href="templates/css/animate.min.css" rel="stylesheet">

    <!-- Custom styling plus plugins -->
    <link href="templates/css/custom.css" rel="stylesheet">
    <link href="templates/css/icheck/flat/green.css" rel="stylesheet">


    <script src="templates/js/jquery.min.js"></script>
    <script src="templates/js/bootstrap.min.js"></script>
    <script type="text/javascript">
    function close_dialog(){
        $('#modal-dialog').modal('hide');
        return false;
    }
    $(document).ready(function(){
        $('form').submit(function(){
            $.ajax({
                url         : 'home/unlock',
                data        : $(this).serialize(),
                type        : 'POST',
                dataType    : 'json',
                success     : function(response){
                    if(response.message == 'ok'){
                        location.reload();
                    }else{
                        $('#modal-dialog').modal('show');
                    }
                }
            });
            return false;
        });
    });
    </script>

    <!--[if lt IE 9]>
        <script src="../assets/js/ie8-responsive-file-warning.js"></script>
        <![endif]-->

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
          <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
          <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->

</head>


<body class="nav-md">

    <div class="container body">

        <div class="main_container">

            <!-- page content -->
            <div>
                <div class="col-middle">
                    <div class="text-center">
                        <h1 class="error-number">
							<img src="userdata/profile_site/<?php echo $logo_site; ?>" />
						</h1>
                        <h2><?php echo $company_initial; ?></h2>
                        <div>
                            <form class="unlock-form">
                                <div class="col-xs-12 form-group">
                               		<img src="userdata/user/thumb/<?php echo $user_thumb; ?>" />
                                    <div class="input-group">
                                        <input type="password" name="password" id="password" class="form-control" placeholder="<?php echo lang('lbl_password'); ?>" autofocus>
                                        <span class="input-group-btn">
			                            	<button type="submit" class="btn btn-info" type="button"><i class="fa fa-unlock"></i></button>
                        				</span>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                            </form>
                        </div>
                        <div>
                            <a href="logout" class="btn btn-danger"><i class="fa fa-sign-out"></i> <?php echo lang('lbl_sign_out'); ?></a>
                        </div>                        
                    </div>
                </div>
            </div>
            <!-- /page content -->

        </div>
        <!-- footer content -->
    </div>

    <div class="modal fade dialog" id="modal-dialog" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content modal-content-one">
                <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <h4 class="modal-title" id="myModalLabel"><?php echo lang('lbl_information'); ?></h4>
                </div>
                <div class="modal-body"><?php echo lang('msg_wrong_password'); ?></div>
                <div class="modal-footer">
                    <a class="btn btn-default pull-right" onclick="close_dialog()"><?php echo lang('lbl_ok'); ?></a>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>