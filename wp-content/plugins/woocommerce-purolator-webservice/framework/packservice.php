<?php
/*
 Packing Service class
purowebservice_packservice.php

Requires Pack class for box packing
(pack.php)

Copyright (c) 2013-2019 Jamez Picard

*/
class purowebservice_packservice
{
    
    /* settings/setup */
    private $settings = array();
    private $boxes    = array();
    private $packages = array();
    private $containers=array();
    // Advanced Packing
    private $pack      = null;
    /* debug log */
    public $log      = array();
    public $log_enable = false;
    
    /**
     * __construct function.
     *
     * @access public
     * @return purowebservice_packservice
     */
    function __construct($settings = array()) {
        $this->init($settings);
    }
    
    /*
     * Usage:
     * $packservice = new purowebservice_packservice($settings);
     * $containers = $packservice->productpack($products, $boxes, $containers, $packing_mode);
     */
    
    /*
     * Init/Construct
     */
    private function init($settings = array()) {
        // Set defaults/settings
        $default_options = array('boxes_switch'=>true, 'pack_with_boxes' => true, 'max_cp_box'=>array('length'=>200 , 'width'=> 200, 'height'=>200, 'girth'=> 300, 'weight'=> 30), 'largest_as_max_box'=>false);
        $this->settings	 =	(object) array_merge($default_options, $settings); // ensure all keys exist, as defined in default_options.
    }
    
    
    /**
     * Box Packing for products
     * @param array $products
     * @param array $boxes
     * @param string $packing_mode 'boxpack3d' or 'volumetric'
     * @return array $containers
     */
    public function productpack($products, $boxes, $containers = array(), $packing_mode = 'boxpack3d'){ 
        $this->products   = $products;
        $this->containers = $containers;
        $this->pack = new purowebservice_pack();
        // Set up Boxes
        $this->boxes = $boxes;
        
        if (!empty($this->products)){
            // Rotate packages for best packing.
           $this->pack->rotate_boxes($this->products);
            
            // Optimize Box Order
            if ($this->settings->pack_with_boxes){
                                
                // rotate boxes so smallest dimension is height.
                $this->pack->rotate_boxes($this->boxes);
                $this->optimize_sort_boxes($this->products);
            }
            
            // Advanced 3D Box packing        
            if ($packing_mode == 'boxpack3d'){
                $this->containers = $this->boxpack($this->products, $this->boxes, $this->containers);
            }
            // Volumetric Packing
            else if ($packing_mode == 'volumetric'){
                $this->containers = $this->volumepack($this->products, $this->boxes, $this->containers);
            }
        }
        
        return $this->containers;
        
    }
    
    
   
    
    
    /**
     * Uses Box Packing for products
     * @param array $products
     * @param array $boxes
     * @return array $containers
     */
    public function boxpack($products, $boxes, $containers = array()){
        // Set up Boxes
        $this->boxes = $boxes;
        $this->init_max_box();
        // Advanced Box packing.
        $this->pack = new purowebservice_pack();
        if ($this->log_enable) { $this->pack->enable_debug(); }
        $packrotate = new purowebservice_pack();
        $pack_with_boxes = $this->settings->pack_with_boxes;
        $box_switch = false;
        	
        // Loop over products to pack.
        while (!empty($products) && is_array($products)){
             
            // Optimistic pack - no box containers defined.
            if (!$this->settings->pack_with_boxes || $box_switch){
                $products_topack = count($products);
                // $box_switch = false; // switch back to box mode if that's why it's here.
                // Pack and Check Container
                $this->pack->pack($products, null, $this->settings->max_cp_box);
                $packed_boxes = $this->pack->get_packed_boxes();
                if (is_array($packed_boxes) && count($packed_boxes) > 0){
                    // Get Container (Includes Products packed)
                    $container = $this->pack->get_container_complete();
                    // Add to containers array.
                    $containers[] = $container;
        
                    // Loop to pack remaining products
                    $products = $this->pack->get_remaining_boxes();
                }// endif
                 
                if ($products_topack == count($products) && $products_topack > 0){
                    // No products were packed this loop. (probably too big or too heavy, hitting the max)  Have to finish this while loop.
                     // Best thing to do is pack the largest product separately. Products were sorted as largest to smallest, so remove first product.
                    $containers[] = $this->to_container($products[0]);
                    // And remove this as it was just packed individually.
                    unset($products[0]);
                    // This will eventually finish the while loop, but giving each product a chance to be packed.
                }
                 
            } elseif ($this->settings->pack_with_boxes) {
                $products_topack = count($products);
                // Loop [get remaining products] and start with smallest box and go up to biggest box
                // Boxes have been sorted already. (default is from smallest to biggest)
            	    
                foreach ($this->boxes as $box){
                     
                    if (!empty($box) && is_array($box)){
                        // Pack and Check Container
                        $this->pack->pack($products, $box, $this->settings->max_cp_box);
                        $packed_boxes = $this->pack->get_packed_boxes();
                         
                        // Try again, but rotate box so that length and height are swapped. This is to optimize the box-picking process.
	                    $rotated_box = $packrotate->rotate_box_once($box);
	                    $packrotate->pack($products, $rotated_box, $this->settings->max_cp_box);
	                    $rotated_packed_boxes = $packrotate->get_packed_boxes();
	                    
	                    // Analyze packing results.
	                    $rotated_packed = false;
	                    if (!empty($packed_boxes) && !empty($rotated_packed_boxes)){
	                       // Use the one that has more cubic volume, as that means more items were packed.
	                       if($packrotate->get_packed_volume() >  $this->pack->get_packed_volume()){
	                           // Continue with the rotated box instead, since it was more efficient.
	                           $rotated_packed = true;
	                       }
	                    } elseif(empty($packed_boxes) && !empty($rotated_packed_boxes)) {
	                        // Packed_boxes was empty. Give rotation a chance since it packed some.
	                        $rotated_packed = true;
	                    }
                        // Done trying rotated box containers.
                         
                        // Determine if boxes were packed.
                        if ((is_array($packed_boxes) && count($packed_boxes) > 0) || ($rotated_packed && is_array($rotated_packed_boxes) && count($rotated_packed_boxes) > 0)){
                            
                            // Great! Products were packed in this box.
                            $container = $rotated_packed ? $packrotate->get_container_complete($rotated_box) : $this->pack->get_container_complete($box);
                            
                            // Add to containers array.
                            $containers[] = $container;
        
                            // Loop to pack remaining products
                            $products = $rotated_packed ? $packrotate->get_remaining_boxes() : $this->pack->get_remaining_boxes();
                             
                            // Optimize the order of the boxes for the next package.
                            $this->optimize_sort_boxes($products);
        
                            // Break from foreach (the parent 'while loop' will start it up again for the next set of boxes).
                            // This should work fine because the $products array was just updated with get_remaining_boxes()
                            break;
                             
                        } // end if
                        // If none remaining, break from foreach.
                        if (!is_array($products) || count($products) == 0){
                            break;
                        }
                    } // endif
                    // else loop and try next, slightly larger box.
        
                } // end foreach
                 
                if ($products_topack == count($products) && $products_topack > 0){
                    // No products were packed this loop. (probably too big or too heavy, hitting the max)  Have to finish this while loop.
                    // Switch to non-box method?
                    if ($this->settings->boxes_switch){
                        $box_switch = true;
                        continue;
                    } else {
                        // Alternatively, break from loop and... ship products individually. Add remaining products as containers themselves
                        // Best thing to do is pack the largest product separately. Products were sorted as largest to smallest, so remove first product.
                        $containers[] = $this->to_container($products[0]);
                        // And remove this as it was just packed individually.
                        unset($products[0]);
                        // This will eventually finish the while loop, but giving each product a chance to be packed.
                    }
                } // endif
            } // endif
             
        } // end while
        
        return $containers;
    }
    
    
    /**
     * Uses Volume Packing for products
     * @param array $products
     * @param array $boxes
     * @return array $containers
     */
    public function volumepack($products, $boxes, $containers = array()){
        // Set up Boxes
        $this->boxes = $boxes;
        $this->init_max_box();
        $this->pack = new purowebservice_pack();
        $box_switch = false;
        
        // Loop over products to pack.
        while (!empty($products) && is_array($products)){
        
            $products_topack = count($products);
             
            // Optimistic pack - no box containers defined.
            if (!$this->settings->pack_with_boxes || $box_switch){
                
                // Pack by Volume
                $this->pack->pack_by_volume($products, null, $this->settings->max_cp_box);
                $packed_boxes = $this->pack->get_packed_boxes();
                
                // Determine if boxes were packed.
                if (is_array($packed_boxes) && count($packed_boxes) > 0){
                    // Get Container (Includes Products packed)
                    $container = $this->pack->get_container_complete();
                    // Add to containers array.
                    $containers[] = $container;
                
                    // Loop to pack remaining products
                    $products = $this->pack->get_remaining_boxes();
                }// endif
                
                if ($products_topack == count($products) && $products_topack > 0){
                    // No products were packed this loop. (probably too big or too heavy, hitting the max)  Have to finish this while loop.
                     // Best thing to do is pack the largest product separately. Products were sorted as largest to smallest, so remove first product.
                    $containers[] = $this->to_container($products[0]);
                    // And remove this as it was just packed individually.
                    unset($products[0]);
                    // This will eventually finish the while loop, but giving each product a chance to be packed.
                }
                 
        
            } elseif ($this->settings->pack_with_boxes){
                // Pack with Predefined Boxes
                 
                foreach ($this->boxes as $box){
                    if (!empty($box) && is_array($box)){
                         
                        // Pack by Volume
                        $this->pack->pack_by_volume($products, $box, $this->settings->max_cp_box);
                        $packed_boxes = $this->pack->get_packed_boxes();
                        
                        // Determine if boxes were packed.
                        if (is_array($packed_boxes) && count($packed_boxes) > 0){
                            // Get Container (Includes Products packed)
                            $container = $this->pack->get_container_complete($box);
                            // Add to containers array.
                            $containers[] = $container;
                        
                            // Loop to pack remaining products
                            $products = $this->pack->get_remaining_boxes();
                            
                            // Optimize the order of the boxes for the next package.
                            $this->optimize_sort_boxes($products);
                            
                            // Break from foreach (the parent 'while loop' will start it up again for the next set of boxes).
                            // This should work fine because the $products array was just updated with get_remaining_boxes()
                            break;
                        }// endif
                        
                        // If none remaining, break from foreach.
                        if (!is_array($products) || count($products) == 0){
                            break;
                        }
                         
                    }// endif
                }// end foreach
                 
                if ($products_topack == count($products) && $products_topack > 0){
                    // No products were packed this loop. (probably too big or too heavy, hitting the max)  Have to finish this while loop.
                    // Switch to non-box method?
                    if ($this->settings->boxes_switch){
                        $box_switch = true;
                        continue;
                    } else {
                        // Alternatively, break from loop and... ship products individually. Add remaining products as containers themselves
                        // Best thing to do is pack the largest product separately. Products were sorted as largest to smallest, so remove first product.
                        $containers[] = $this->to_container($products[0]);
                        // And remove this as it was just packed individually.
                        unset($products[0]);
                        // This will eventually finish the while loop, but giving each product a chance to be packed.
                    }
                } // endif
                 
            }
             
        }
        
        return $containers;
         
    }
    
    
    // Converts a product array to a container array.
    function to_container($product){
        // put product into its own ['products']
        $container = $product;
        // products are inside a level array.
        $container['products'] = array(array($product));
        return $container;
    }
    
    function get_max_box(){
        // usort(boxes)  Sorts from smallest to biggest)
        usort($this->boxes, array(&$this, 'sort_boxes'));
        // Use largest defined box. (It is last box in $boxes array because of usort that was just called)
        return $this->boxes[count($this->boxes)-1];
    }
    function init_max_box() {
        // If use largest box as max box (instead of defined by service provider)
        if ($this->settings->pack_with_boxes && $this->settings->largest_as_max_box && count($this->boxes) > 0){
            $max_box = $this->get_max_box();
            if (!empty($max_box) && is_array($max_box)){
                $this->settings->max_cp_box['length'] = $max_box['length'];
                $this->settings->max_cp_box['width'] = $max_box['width'];
                $this->settings->max_cp_box['height'] = $max_box['height'];
            }
        }
    }

    
    /*
     * Optimize the order of boxes based on the largest product
     */
    function optimize_sort_boxes($products,$max_box = null){
        // usort(boxes)  Sorts from smallest to biggest)
        usort($this->boxes, array(&$this, 'sort_boxes'));
        // Use largest defined box. (It is last box in $boxes array because of usort that was just called)
        if (empty($max_box)){
            $max_box = $this->boxes[count($this->boxes)-1];
        }
        // Intelligently choose boxes to pack with.
        if (count($this->boxes) > 1 && count($products) > 0){
            $max_cubic = $max_box['length'] * $max_box['width'] * $max_box['height'];
            
            $cubic = floatval($this->pack->total_cubic($products));
            $product_longest = $this->pack->longest_dimensions($products);
            
            // 1. If cart $cubic is more than $max_cubic, then use the biggest box first.
            if ($cubic >= $max_cubic){
                // Use biggest box first. (it's last, so move it to first)
                $mbox = array_pop($this->boxes);    // remove from end of array.
                array_unshift($this->boxes, $mbox); // prepend to array
            } else {
                // Choose box that is *just* more than total cubic.
                for($i=0;$i<count($this->boxes);$i++){
                    $box_cube = floatval($this->boxes[$i]['cubic']);
                    if ($box_cube >= $cubic){
                        // This box should fit.
                        // Check longest dimensions
                        if ( $this->pack->box_fit($product_longest, $this->boxes[$i])) {
                            if ($i > 0){
                                // Move to first.
                                $mbox = $this->boxes[$i];
                                unset($this->boxes[$i]); // remove from array.
                                array_unshift($this->boxes, $mbox); // prepend to array
                                break; // stop the loop.
                            }
                            // Best box is first already.
                            break;
                        }
                    }
                } // end for
            } // endif
        }
    }
    
    
    
    
    // Sort Boxes function. Ascending
    function sort_boxes($a, $b){
        $a_max = max($a['length'], $a['width'], $a['height']);
        $b_max = max($b['length'], $b['width'], $b['height']);
        if ($a['cubic'] == $b['cubic'] && $a_max == $b_max) {
            return 0;
        }
        if ($a['cubic'] == $b['cubic'] && $a_max < $b_max) {
            return -1;
        }
        return ($a['cubic'] < $b['cubic']) ? -1 : 1;
    }
    
    /**
     * Utility function that returns the total volume of a box / container
     *
     * @access public
     * @param array $box
     * @returns float
     */
    function _get_volume($box)  {
        if(!is_array($box) || count(array_keys($box)) < 3) {
            throw new InvalidArgumentException("_get_volume function only accepts arrays with 3 values (length, width, height)");
        }
    
        return $box['length'] * $box['width'] * $box['height'];
    }
    
    
}