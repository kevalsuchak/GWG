<?php
/*
Database Access class
woocommerce_purowebservice_db.php

Copyright (c) 2018-2022 Jamez Picard

*/
class woocommerce_purowebservice_db extends purowebservice_db
{
    function get_resource($id) {
        return purowebservice_r::resource($id);
    }
}