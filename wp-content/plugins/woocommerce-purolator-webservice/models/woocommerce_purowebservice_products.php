<?php
/*
 Product Options class
woocommerce_purowebservice_products.php

Copyright (c) 2013-2016 Jamez Picard

*/
class woocommerce_purowebservice_products extends purowebservice_products
{
    function get_resource($id) {
        return purowebservice_r::resource($id);
    }
}