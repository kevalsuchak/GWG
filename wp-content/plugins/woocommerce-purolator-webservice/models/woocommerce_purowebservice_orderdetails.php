<?php
/*
Order Details class
woocommerce_purowebservice_orderdetails.php

Copyright (c) 2013-2022 Jamez Picard

*/
class woocommerce_purowebservice_orderdetails extends purowebservice_orderdetails
{
    function get_resource($id) {
        return purowebservice_r::resource($id);
    }
}