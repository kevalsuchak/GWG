<?php
/*
 Tracking Email class
woocommerce_purowebservice_trackingemail.php

Copyright (c) 2013-2022 Jamez Picard

*/
class woocommerce_purowebservice_trackingemail extends purowebservice_trackingemail
{
    function get_resource($id) {
        return purowebservice_r::resource($id);
    }
}