<?php
// array key exist---------------
class Action {
function arr_key_exist($index, $array){
    if (array_key_exists($index, $array))
        {
            return 'true';
        }
        else
        {
            return 'false';
        }
}

}
add_action('custom_designer_arr_exist', 'arr_key_exist',10,2);
// function custom_hook_with_parameters($param1, $param2) {
//     do_action('custom_designer_arr_exist', $param1, $param2);
// }

