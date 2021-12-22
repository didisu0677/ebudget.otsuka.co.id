<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Upload extends MY_Controller {
	function __construct(){
		parent::__construct();
		if(!is_dir(FCPATH . "userdata/temp/")){
		    $oldmask = umask(0);
		    mkdir(FCPATH . "userdata/temp/",0777);
		    umask($oldmask);
		}		
	}
	public function index(){
		$image_width = $this->input->post('image_width');
		$image_height = $this->input->post('image_height');
		$file_target = $this->input->post('file');
		if($this->session->userdata($file_target) != FALSE)
			$temp_folder = $this->session->userdata($file_target);
		else {
			$folder = uniqid();
			$this->session->set_userdata($file_target,$folder);
			$temp_folder = $this->session->userdata($file_target);
		}
		if(!is_dir(FCPATH . "userdata/temp/".$temp_folder)){
		    $oldmask = umask(0);
			mkdir(FCPATH . "userdata/temp/".$temp_folder,0777);
            umask($oldmask);
		}
		$files = glob(FCPATH . "userdata/temp/".$temp_folder."/{,.}*", GLOB_BRACE);
		foreach($files as $file){ 
			if(is_file($file))
				@unlink($file);
		}
		
        $config['upload_path'] = FCPATH . "userdata/temp/$temp_folder/";
        $config['allowed_types'] = 'gif|jpg|png|jpeg|bmp';
        $config['max_size']   = '5000';
        $config['overwrite']  = 'TRUE';

        $this->load->library('upload');
        $this->upload->initialize($config);
        $this->upload->do_upload('image');
        $upload = $this->upload->data();
        if ($upload) {
            $path = $upload['file_path'];
            $ext = $upload['file_ext'];
            $name = $upload['file_name'];
            $newname = uniqid();
            $neworig = $newname . md5(date('YmdHis')) . $ext;
            rename($upload['full_path'], $path . $neworig);
            $uploaded = "userdata/temp/$temp_folder/$neworig";
            
            $config['image_library']    = 'gd2';
            $config['source_image']     = $uploaded;
            $config['maintain_ratio']   = TRUE;
            $config['width']            = $image_width;
            $config['height']           = $image_height;

            $this->load->library('image_lib', $config); 
            $this->image_lib->resize();
            chmod($uploaded,0777);
            echo $uploaded;
        } else {
            echo "assets/images/nopohoto.png";
        }
	}
	
	public function upload_image_crop(){
	    $image_width   = $this->input->post('image_width');
	    $image_height  = $this->input->post('image_height');
	    $image_width2  = $image_width;
	    $image_height2 = $image_height;
	    $file_target   = $this->input->post('file');
	    if($this->session->userdata($file_target) != FALSE)
	        $temp_folder = $this->session->userdata($file_target);
	    else {
	        $folder = uniqid();
	        $this->session->set_userdata($file_target,$folder);
	        $temp_folder = $this->session->userdata($file_target);
	    }
	    if(!is_dir(FCPATH . "userdata/temp/".$temp_folder)){
	        $oldmask = umask(0);
	        mkdir(FCPATH . "userdata/temp/".$temp_folder,0777);
	        umask($oldmask);
	    }
	    $files = glob(FCPATH . "userdata/temp/".$temp_folder."/{,.}*", GLOB_BRACE);
	    foreach($files as $file){
	        if(is_file($file))
	            @unlink($file);
	    }
	
	    $config['upload_path'] = FCPATH . "userdata/temp/$temp_folder/";
	    $config['allowed_types'] = 'gif|jpg|png|jpeg|bmp';
	    $config['max_size']   = '5000';
	    $config['overwrite']  = 'TRUE';
	
	    $this->load->library('upload');
	    $this->upload->initialize($config);
	    $this->upload->do_upload('image');
	    $upload = $this->upload->data();
	    if ($upload) {
	        $path = $upload['file_path'];
	        $ext = $upload['file_ext'];
	        $name = $upload['file_name'];
	        $newname = uniqid();
	        $neworig = $newname . md5(date('YmdHis')) . $ext;
	        rename($upload['full_path'], $path . $neworig);
	        $uploaded = "userdata/temp/$temp_folder/$neworig";	
	        chmod($uploaded,0777);
	        
	        $targ_w     = $image_width;
	        $targ_h     = $image_height;
	        
	        $ext = pathinfo($uploaded, PATHINFO_EXTENSION);
	         
	        $size      = getimagesize($uploaded);
	        $width     = $size[0];
	        $height    = $size[1];
	        $mime      = $size['mime'];
	        $x = 0;
	        $y = 0;
	        if($width != $image_width || $height != $image_height) {
    	        if($width > $height) {
    	            $tmp_height    = $height / $targ_h;
    	            $t_width       = $width;
    	            $width         = $targ_w * $tmp_height;
    	            $y = 0;
    	            $x = ($t_width - $width) / 2;
    	        }else{
    	            $tmp_width     = $width / $targ_w;
    	            $t_height      = $height;
    	            $height        = $targ_h * $tmp_width;
    	            $x = 0;
    	            $y = ($t_height - $height) / 2;
    	        }
    	        
    	        if($mime == 'image/jpeg')
                    $img_r  = imagecreatefromjpeg($uploaded);
                else if($mime == 'image/png')
                    $img_r  = imagecreatefrompng($uploaded);
                else if($mime == 'image/gif')
                    $img_r  = imagecreatefromgif($uploaded);
                else if($mime == 'image/wbmp')
                    $img_r  = imagecreatefromwbmp($uploaded);
                
    	        $dst_r = ImageCreateTrueColor( $targ_w, $targ_h );
    	        imagecopyresampled($dst_r,$img_r,0,0,$x,$y,$targ_w,$targ_h,$width,$height);
    	        imagejpeg($dst_r,$uploaded,95);
	        }
	        echo $uploaded;
	    } else {
	        echo "assets/images/nopohoto.png";
	    }
	}
	
	public function upload_image_crop2(){
	    $image_width   = $this->input->post('image_width');
	    $image_height  = $this->input->post('image_height');
	    $image_width2  = $image_width;
	    $image_height2 = $image_height;
	    $rgb_r         = ($this->input->post('r')) ? $this->input->post('r') : 255;
	    $rgb_g         = ($this->input->post('g')) ? $this->input->post('g') : 255;
	    $rgb_b         = ($this->input->post('b')) ? $this->input->post('b') : 255;
	    $file_target   = $this->input->post('file');
	    if($this->session->userdata($file_target) != FALSE)
	        $temp_folder = $this->session->userdata($file_target);
	    else {
	        $folder = uniqid();
	        $this->session->set_userdata($file_target,$folder);
	        $temp_folder = $this->session->userdata($file_target);
	    }
	    if(!is_dir(FCPATH . "userdata/temp/".$temp_folder)){
	        $oldmask = umask(0);
	        mkdir(FCPATH . "userdata/temp/".$temp_folder,0777);
	        umask($oldmask);
	    }
	    $files = glob(FCPATH . "userdata/temp/".$temp_folder."/{,.}*", GLOB_BRACE);
	    foreach($files as $file){
	        if(is_file($file))
	            @unlink($file);
	    }
	
	    $config['upload_path'] = FCPATH . "userdata/temp/$temp_folder/";
	    $config['allowed_types'] = 'gif|jpg|png|jpeg|bmp';
	    $config['max_size']   = '5000';
	    $config['overwrite']  = 'TRUE';
	
	    $this->load->library('upload');
	    $this->upload->initialize($config);
	    $this->upload->do_upload('image');
	    $upload = $this->upload->data();
	    if ($upload) {
	        $path = $upload['file_path'];
	        $ext = $upload['file_ext'];
	        $name = $upload['file_name'];
	        $newname = uniqid();
	        $neworig = $newname . md5(date('YmdHis')) . $ext;
	        $neworigjpg = $newname . md5(date('YmdHis')) . ".jpg";
	        rename($upload['full_path'], $path . $neworig);
	        $uploaded = "userdata/temp/$temp_folder/$neworig";
	        $uploadedjpg = "userdata/temp/$temp_folder/$neworigjpg";
	        chmod($uploaded,0777);
	         
	        $targ_w     = $image_width;
	        $targ_h     = $image_height;
	         
	        $ext = pathinfo($uploaded, PATHINFO_EXTENSION);
	
	        $size      = getimagesize($uploaded);
	        $width     = $size[0];
	        $height    = $size[1];
	        $mime      = $size['mime'];
	        $x = 0;
	        $y = 0;
	        if($width != $image_width || $height != $image_height) {
	            if($width > $height) {
	                $tg_w  = $targ_w;
	                $tmp_h = $targ_w / $width;
	                $tg_h  = $tmp_h * $height;
	            } else {
	                $tg_h  = $targ_h;
	                $tmp_w = $targ_h / $height;
	                $tg_w  = $tmp_w * $width;
	            }    	        
	             
	            if($mime == 'image/jpeg')
	                $img_r  = imagecreatefromjpeg($uploaded);
                else if($mime == 'image/png')
                    $img_r  = imagecreatefrompng($uploaded);
                else if($mime == 'image/gif')
                    $img_r  = imagecreatefromgif($uploaded);
                else if($mime == 'image/wbmp')
                    $img_r  = imagecreatefromwbmp($uploaded);
	
                $dst_r  = ImageCreateTrueColor( $tg_w, $tg_h );

                $white  = imagecolorallocate($dst_r, $rgb_r, $rgb_g, $rgb_b);
                imagefill($dst_r, 0, 0, $white);
                imagecopyresampled($dst_r,$img_r,0,0,$x,$y,$tg_w,$tg_h,$width,$height);
                
                imagejpeg($dst_r,$uploadedjpg,95);
                
                $width      = $tg_w;
                $height     = $tg_h;
                if($width > $height) {
                    $tmp_width     = $width / $targ_w;
                    $t_height      = $height;
                    $height        = $targ_h * $tmp_width;
                    $y             = -(($height - $t_height) / 2);
                    $x             = 0;
                }else{
                    $tmp_height    = $height / $targ_h;
                    $t_width       = $width;
                    $width         = $targ_w * $tmp_height;
                    $x             = -(($width - $t_width) / 2);
                }
                
                $img_r  = imagecreatefromjpeg($uploadedjpg);
                
                $dst_r  = ImageCreateTrueColor( $targ_w, $targ_h );
                $white  = imagecolorallocate($dst_r, $rgb_r, $rgb_g, $rgb_b);
                imagefilledrectangle($dst_r, 0, 0, $targ_w, $targ_h, $white);
                $wm_w = imagesx($img_r);
                $wm_h = imagesy($img_r);
                imagealphablending($img_r, false);
                imagesavealpha($img_r, true);
                imagecopy($dst_r, $img_r, ($targ_w - $wm_w) / 2 , ($targ_h - $wm_h) /2, 0, 0, $targ_w, $targ_h);
                $white = imagecolorallocate($dst_r, $rgb_r, $rgb_g, $rgb_b);
                if($wm_w > $wm_h) {
                    $y_wm   = ($targ_h - $wm_h) /2;
                    $h_2    = $targ_h - $y_wm;
                    $y_wm  += $h_2;
                    imagefilledrectangle($dst_r, 0, $y_wm, $targ_w, $h_2, $white);
                } else {
                    $x_wm   = ($targ_w - $wm_w) /2;
                    $w_2    = $targ_w - $x_wm;
                    $x_wm  += $w_2;
                    imagefilledrectangle($dst_r, $x_wm, 0, $w_2, $targ_h, $white);
                }
                imagejpeg($dst_r,$uploaded,95);
	        }
	        echo $uploaded;
	    } else {
	    echo "assets/images/nopohoto.png";
	    }
    }
	
	public function upload_image_crop_wm(){
	    $image_width   = $this->input->post('image_width');
	    $image_height  = $this->input->post('image_height');
	    $image_width2  = $image_width;
	    $image_height2 = $image_height;
	    $file_target   = $this->input->post('file');
	    if($this->session->userdata($file_target) != FALSE)
	        $temp_folder = $this->session->userdata($file_target);
	    else {
	        $folder = uniqid();
	        $this->session->set_userdata($file_target,$folder);
	        $temp_folder = $this->session->userdata($file_target);
	    }
	    if(!is_dir(FCPATH . "userdata/temp/".$temp_folder)){
	        $oldmask = umask(0);
	        mkdir(FCPATH . "userdata/temp/".$temp_folder,0777);
	        umask($oldmask);
	    }
	    $files = glob(FCPATH . "userdata/temp/".$temp_folder."/{,.}*", GLOB_BRACE);
	    foreach($files as $file){
	        if(is_file($file))
	            @unlink($file);
	    }
	
	    $config['upload_path'] = FCPATH . "userdata/temp/$temp_folder/";
	    $config['allowed_types'] = 'gif|jpg|png|jpeg|bmp';
	    $config['max_size']   = '5000';
	    $config['overwrite']  = 'TRUE';
	
	    $this->load->library('upload');
	    $this->upload->initialize($config);
	    $this->upload->do_upload('image');
	    $upload = $this->upload->data();
	    if ($upload) {
	        $path = $upload['file_path'];
	        $ext = $upload['file_ext'];
	        $name = $upload['file_name'];
	        $newname = uniqid();
	        $neworig = $newname . md5(date('YmdHis')) . $ext;
	        rename($upload['full_path'], $path . $neworig);
	        $uploaded = "userdata/temp/$temp_folder/$neworig";	
	        chmod($uploaded,0777);
	         
	        $targ_w     = $image_width;
	        $targ_h     = $image_height;
	         
	        $ext = pathinfo($uploaded, PATHINFO_EXTENSION);
	
	        $size      = getimagesize($uploaded);
	        $width     = $size[0];
	        $height    = $size[1];
	        $mime      = $size['mime'];
	        $x = 0;
	        $y = 0;
	        if($width != $image_width || $height != $image_height) {
    	        if($width > $height) {
    	            $tmp_height    = $height / $targ_h;
    	            $t_width       = $width;
    	            $width         = $targ_w * $tmp_height;
    	            $y = 0;
    	            $x = ($t_width - $width) / 2;
    	        }else{
    	            $tmp_width     = $width / $targ_w;
    	            $t_height      = $height;
    	            $height        = $targ_h * $tmp_width;
    	            $x = 0;
    	            $y = ($t_height - $height) / 2;
    	        }
    	         
    	        if($mime == 'image/jpeg')
    	            $img_r  = imagecreatefromjpeg($uploaded);
    	        else if($mime == 'image/png')
    	            $img_r  = imagecreatefrompng($uploaded);
    	        else if($mime == 'image/gif')
    	            $img_r  = imagecreatefromgif($uploaded);
    	        else if($mime == 'image/wbmp')
    	            $img_r  = imagecreatefromwbmp($uploaded);
    	
    	        $dst_r = ImageCreateTrueColor( $targ_w, $targ_h );
    	        imagecopyresampled($dst_r,$img_r,0,0,$x,$y,$targ_w,$targ_h,$width,$height);
    	        imagejpeg($dst_r,$uploaded,95);
	        }
	         
	        $config_wm['source_image']      = $uploaded;
	        $config_wm['image_library']     = 'gd2';
            $config_wm['wm_type']           = 'overlay';
            $config_wm['wm_overlay_path']   = 'templates/images/watermark.png';
            $config_wm['wm_opacity']        = 50;
            $config_wm['wm_hor_alignment']  = 'right';
            $config_wm['wm_vrt_alignment']  = 'bottom';
            $this->image_lib->initialize($config_wm);
            $this->image_lib->watermark();
	        echo $uploaded;
	    } else {
	        echo "assets/images/nopohoto.png";
	    }
	}
    
	public function upload_image_wm(){
		$image_width = $this->input->post('image_width');
		$image_height = $this->input->post('image_height');
		$file_target = $this->input->post('file');
		if($this->session->userdata($file_target) != FALSE)
			$temp_folder = $this->session->userdata($file_target);
		else {
			$folder = uniqid();
			$this->session->set_userdata($file_target,$folder);
			$temp_folder = $this->session->userdata($file_target);
		}
		if(!is_dir(FCPATH . "userdata/temp/".$temp_folder)){
		    $oldmask = umask(0);
			mkdir(FCPATH . "userdata/temp/".$temp_folder,0777);
            umask($oldmask);
		}
		$files = glob(FCPATH . "userdata/temp/".$temp_folder."/{,.}*", GLOB_BRACE);
		foreach($files as $file){ 
			if(is_file($file))
				@unlink($file);
		}
		
        $config['upload_path'] = FCPATH . "userdata/temp/$temp_folder/";
        $config['allowed_types'] = 'gif|jpg|png|jpeg|bmp';
        $config['max_size']   = '5000';
        $config['overwrite']  = 'TRUE';

        $this->load->library('upload');
        $this->upload->initialize($config);
        $this->upload->do_upload('image');
        $upload = $this->upload->data();
        if ($upload) {
            $path = $upload['file_path'];
            $ext = $upload['file_ext'];
            $name = $upload['file_name'];
            $newname = uniqid();
            $neworig = $newname . md5(date('YmdHis')) . $ext;
            rename($upload['full_path'], $path . $neworig);
            $uploaded = "userdata/temp/$temp_folder/$neworig";

            $this->load->library('image_lib'); 
            
            $config['image_library']    = 'gd2';
            $config['source_image']     = $uploaded;
            $config['maintain_ratio']   = TRUE;
            $config['width']            = $image_width;
            $config['height']           = $image_height;
            
            $this->image_lib->initialize($config);
            $this->image_lib->resize();
            $this->image_lib->clear();

            $config_wm['source_image']      = $uploaded;
            if(file_exists(FCPATH . 'assets/watermark/overlay.png')){
                $config_wm['image_library']     = 'gd2';
                $config_wm['wm_type']           = 'overlay';
                $config_wm['wm_overlay_path']   = 'assets/watermark/overlay.png';
                $config_wm['wm_opacity']        = 50;
                $config_wm['wm_hor_alignment']  = 'right';
            }else{
                $config_wm['wm_type']           = 'text';
                $config_wm['wm_text']           = $_SERVER['SERVER_NAME'];
                $config_wm['wm_font_path']      = 'assets/watermark/Roboto-BlackItalic-webfont.ttf';
                $config_wm['wm_font_size']      = 10;
                $config_wm['wm_font_color']     = 'ffffff';
                $config_wm['wm_padding']        = 0;
                $config_wm['wm_hor_alignment']  = 'left';
            }
            $config_wm['wm_vrt_alignment']  = 'bottom';
            $this->image_lib->initialize($config_wm);
            $this->image_lib->watermark();
            chmod($uploaded,0777);            
            echo $uploaded;
        } else {
            echo "assets/images/nopohoto.png";
        }
	}
    
    public function upload_file(){
        $folder_file = $this->input->post('dokumen');
		if($this->session->userdata($folder_file) != FALSE)
			$temp_folder_file = $this->session->userdata($folder_file);
		else {
			$folder = uniqid();
			$this->session->set_userdata($folder_file,$folder);
			$temp_folder_file = $this->session->userdata($folder_file);
		}
		if(!is_dir(FCPATH . "userdata/temp/")){
		    $oldmask = umask(0);
		    mkdir(FCPATH . "userdata/temp/",0777);
		    umask($oldmask);
		}
		if(!is_dir(FCPATH . "userdata/temp/".$temp_folder_file)){
		    $oldmask = umask(0);
		    mkdir(FCPATH . "userdata/temp/".$temp_folder_file,0777);
            umask($oldmask);
		}
		$files = glob(FCPATH . "userdata/temp/".$temp_folder_file."/{,.}*", GLOB_BRACE);
		foreach($files as $file){ 
			if(is_file($file))
				@unlink($file);
		}
		
        $config['upload_path'] = FCPATH . "userdata/temp/$temp_folder_file/";
        $config['allowed_types'] = '*';
        $config['max_size']   = '100000000000';
        $config['overwrite']  = 'TRUE';

        $this->load->library('upload');
        $this->upload->initialize($config);
        $this->upload->do_upload('file');
        $upload = $this->upload->data();
        if ($upload) {
            $path = $upload['file_path'];
            $neworig = uniqid().'__'.$this->upload->file_name;
            rename($upload['full_path'], $path . $neworig);
            $uploaded = "userdata/temp/$temp_folder_file/$neworig";
            echo $uploaded;
            chmod($uploaded,0777);
        } else {
            echo "error";
        }
	}
}