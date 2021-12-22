    <?php 
        if(isset($datatable)) {
            echo '<lang key="no_data_available_in_table" value="'.lang('lbl_no_data_available_in_table').'"></lang>';
            echo '<lang key="showing" value="'.lang('lbl_showing').'"></lang>';
            echo '<lang key="to" value="'.lang('lbl_to').'"></lang>';
            echo '<lang key="of" value="'.lang('lbl_of').'"></lang>';
            echo '<lang key="entries" value="'.lang('lbl_entries').'"></lang>';
            echo '<lang key="filtered_from" value="'.lang('lbl_filtered_from').'"></lang>';
            echo '<lang key="total_entries" value="'.lang('lbl_total_entries').'"></lang>';
            echo '<lang key="show" value="'.lang('lbl_show').'"></lang>';
            echo '<lang key="loading" value="'.lang('lbl_loading').'"></lang>';
            echo '<lang key="search" value="'.lang('lbl_search').'"></lang>';
            echo '<lang key="no_matching_records_found" value="'.lang('lbl_no_matching_records_found').'"></lang>';
        }
    ?>
    <script type="text/javascript" src="templates/js/jquery.min.js"></script>
    <script type="text/javascript" src="templates/js/jquery.browser.min.js"></script>
    <script type="text/javascript" src="templates/js/jquery.mousewheel.min.js"></script>
    <script type="text/javascript" src="templates/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="templates/js/global.js"></script>
    <?php 
        if(isset($datatable)) {
            $multi_delete = (isset($multiple_delete)) ? 'true' : 'false';
            echo '<script type="text/javascript" src="templates/js/jquery.datatables.min.js"></script>';
            echo '<script type="text/javascript" src="templates/js/jquery.datatables.fn.js"></script>';
            if(isset($datatable_additional))
                echo '<script type="text/javascript" src="templates/js/datatables.setting.js?uri='.$datatable.'&uri_additional='.$datatable_additional.'&multi_delete='.$multi_delete.'"></script>';
            else
                echo '<script type="text/javascript" src="templates/js/datatables.setting.js?uri='.$datatable.'&multi_delete='.$multi_delete.'"></script>';
        }
        if(isset($datatable_additional)) 
            echo '<script type="text/javascript" src="templates/js/datatables.setting.additional.js"></script>';        
        if(isset($js)) 
            if(is_array($js))
                foreach($js as $j)
                    echo '<script type="text/javascript" src="'.$j.'"></script>';
            else 
                echo '<script type="text/javascript" src="'.$js.'"></script>';        
    ?>
</body>
</html>