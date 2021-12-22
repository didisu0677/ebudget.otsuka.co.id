<?php 
function get_buttons($id,$edit=true,$delete=true,$detail=""){
    $ci= & get_instance();
    $html='<div class="text-center">';
    if(is_array($detail)) {
        if($detail['target'] = "_window")
            $html .='<a href="'.  $detail['url'].$id.'" title="'.lang('lbl_view').' '.lang('lbl_detail').'" class="btn btn-info btn-xs" onclick="window.open(this.href, \'mywin\',\'toolbar=0,resizable=0,scrollbars=1\'); return false;"><i class="fa fa-search"></i></a>';
    } else {
        if($detail){
            if($detail == 'popup' || $detail == 'modal')
                $html .='<a href="javascript:;" data-value="'.$id.'" title="'.lang('lbl_view').' '.lang('lbl_detail').'" class="btn btn-info btn-xs btn-popup"><i class="fa fa-search"></i></a>';
            else
                $html .='<a href="'.  $detail.$id.'" title="'.lang('lbl_view').' '.lang('lbl_detail').'" class="btn btn-info btn-xs"><i class="fa fa-search"></i></a>';
        }
    }

    if($edit)
        $html .='<a data-value="'.$id.'" title="'.lang('lbl_edit').'" class="btn btn-warning btn-xs btn-input"><i class="fa fa-edit"></i></a>';
    
    if($delete)
        $html .='<a data-value="'. $id .'" title="'.lang('lbl_delete').'" class="btn btn-danger btn-xs btn-delete"><i class="fa fa-trash"></i></a>';
    $html.='</div>';
    
    return $html;
}

function missing_invoice_buttons($id,$delete=true){
    $ci= & get_instance();
    $html='<div class="text-center">';
    if($delete) {
        $html .='<a data-value="'. $id .'" title="'.lang('lbl_restore').'" class="btn btn-warning btn-xs btn-restore"><i class="fa fa-refresh"></i></a>';
        $html .='<a data-value="'. $id .'" title="'.lang('lbl_delete').'" class="btn btn-danger btn-xs btn-delete"><i class="fa fa-trash"></i></a>';
    }
    $html.='</div>';

    return $html;
}