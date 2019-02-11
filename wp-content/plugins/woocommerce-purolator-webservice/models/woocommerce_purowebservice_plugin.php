<?php
/*
 Plugin Load class
woocommerce_purowebservice_plugin.php

Copyright (c) 2013-2017 Jamez Picard

*/
class woocommerce_purowebservice_plugin extends purowebservice_plugin
{
    function get_resource($id) {
        return purowebservice_r::resource($id);
    }
}