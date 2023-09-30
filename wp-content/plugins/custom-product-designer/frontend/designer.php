<?php
$content = '';
$product_ID = isset($_GET['designer_product']) ? sanitize_text_field($_GET['designer_product']) : null;
$post = get_post($product_ID);
$isDesigner = 0;
$designer_front_side= null;
$designer_back_side= null;
$selected_garmentType = null;
$no_sides = 4;
$canvas_height = '400px';
$canvas_width = '2000px';
    $canvas_top = '60px';
    $canvas_left = '122px';
$garmentData = array();
$custom = get_post_custom($post->ID);
    if($custom && array_key_exists("_is_designer", $custom)){
        $isDesigner = $custom ? $custom["_is_designer"][0]: 0;
    }
    if($custom && array_key_exists("_designer_front_side", $custom)){
        $designer_front_side = $custom["_designer_front_side"][0];
    }
    if($custom && array_key_exists("_designer_back_side", $custom)){
        $designer_back_side = $custom["_designer_back_side"][0];
    }
    if($custom && array_key_exists("_garment_type", $custom)){
        $selected_garmentType = $custom["_garment_type"][0];
    }
    if($custom && array_key_exists("_designer_sidesCount", $custom)){
        $no_sides = $custom["_designer_sidesCount"][0];
    }
$folder_name = explode('_', $selected_garmentType)[1];
if($folder_name == "fSleeve")
{
    // $canvas_height = '400px';
    $canvas_height = '400px';
}
elseif($folder_name == "headwear"){
    $canvas_height = '296px';
    $canvas_width = '360px';
    $canvas_top = '165px';
    $canvas_left = '50px';
}
if($isDesigner){
// color details
function get_color_variants_with_detail($product_id, $color_attribute) {
    $color_variants = array();
    $termID = array();
    // Get the product object
    $product = wc_get_product($product_id);

    // Check if the product is variable (has variants)
    if ($product && $product->is_type('variable')) {
        // Get the variations (variants) of the product
        $variations = $product->get_available_variations();
        
        foreach ($variations as $variation) {
            // Get the variation object
            $variation_id = $variation['variation_id'];
            $variation_obj = wc_get_product($variation_id);
            
             
            // Get the color attribute value for this variation
            $color_value = $variation_obj->get_attribute($color_attribute);
            $term = get_term_by('slug', $variation['attributes']['attribute_pa_color'], 'pa_color');
            //  print_r($term_id ? intval($term_id) : 'false');

            if ($color_value) {
                if(!in_array($term->term_id, $termID)){
                $termID[] = $term->term_id;
                $color_hash = get_term_meta($term->term_id, 'product_attribute_color', true);
                // Get variant details
                $variant_data = array(
                    'id' => $variation_id,
                    'color' => $color_value,
                    'color_hax' => $color_hash,
                    'name' => $variation_obj->get_name(),
                    'price' => $variation_obj->get_price(),
                    'stock_quantity' => $variation_obj->get_stock_quantity(),
                    // Add more details as needed
                );

                $color_variants[] = $variant_data;
                }
            }
        }
    }

    return $color_variants;
}

// Usage example
$color_attribute = 'pa_color'; // Replace with the slug of your color attribute
$color_variants = get_color_variants_with_detail($product_ID, $color_attribute);

?>
<h3>Product Name:<?php echo $post->post_title ?></h3>

<div class="designer-editor-row" data-post="<?= $post->post_name; ?>" id="design_post">
<div class="designer-editor-col4">
    <p>To remove a loaded picture on the T-Shirt select it and press the <kbd>DEL</kbd> key.</p>
    <!-- The select that will allow the user to pick one of the static designs -->
    <br>
    

    <!-- The Select that allows the user to change the color of the T-Shirt -->
   
    <label for="tshirt-color">Select color:</label>
    
    <div class="select-color">
    <ul class="nav">
        <?php
        foreach ($color_variants as $color){
            ?>
            <li class="color-preview" title="<?= $color['color'] ?>" style="background-color:<?= $color['color_hax'] ?>;"></li>
            
        <?php } ?>
        </ul>
    </div>
    <br><br>
    <label for="tshirt-custompicture">Upload your own design:</label>
    <input type="file" id="tshirt-custompicture" />
    <br><br>
    <label for="tshirt-text">Add custom Text</label>
    <div id="tshirt-text">
        <input type="text" class="custom_text_field" id="custom_TextData" placeholder="Your text here...">
        <button type="button" class="upload_customText" id="upload_customText">save</button>
    </div>

    <div class="text_setting" style="margin-top: 10px;">
        <label>Select font family: </label>
        <select id="setFont" style="width: 150px; border: 1px solid #ccc;">
            <option value="Arial">Arial</option>
            <option value="Helvetica">Helvetica</option>
            <option value="Myriad Pro">Myriad Pro</option>
            <option value="Delicious">Delicious</option>
            <option value="Verdana">Verdana</option>
            <option class="Georgia" value="Georgia">Georgia</option>
            <option class="Courier" value="Courier">Courier</li>
            <option class="ComicSansMS" value="ComicSansMS">Comic Sans MS</option>
            <option class="Impact" value="Impact">Impact</option>
            <option class="Monaco" value="Monaco">Monaco</option>
            <option class="Optima" value="Optima">Optima</option>
        </select>
        
    </div>
    <button id="captureButton" class="designerBtn">Save and Continue</button>
    <button id="loadingBtn" class="designerBtn" disabled style="display: none;">Loading...</button>
</div>
<div class="designer-editor-col8">
<!-- <button id="captureButton">Capture Image</button> -->
<div class="designer_sides">
        <ul>
            <?php 
                if($no_sides == 2){

            ?>
            <li class="change_sides active" data-side="front">Front</li>
            <li class="change_sides" data-side="back">Back</li>
            <?php
                } else {
            ?>
            <li class="change_sides active" data-side="front">Front</li>
            <li class="change_sides" data-side="back">Back</li>
            <li class="change_sides" data-side="lSleeve">Left Sleeve</li>
            <li class="change_sides" data-side="rSleeve">Right Sleeve</li>
            <?php
                }
            ?>
        </ul>
        
    </div>
    <div class="text_setting" style="float: right;">
    <ul class="fonts_config" style="display: none;">
            <li id="font_bold"><i class="fa fa-bold" aria-hidden="true"></i></li>
            <li id="font_italic"><i class="fa fa-italic" aria-hidden="true"></i></li>
            <li id="font_underline"><i class="fa fa-underline" aria-hidden="true"></i></li>
            <li style="padding:4px;"><input type="color" id="fillColor-picker" style="width: 25px;"/></li>
            <li style="padding:4px;"><input type="color" id="strokeColor-picker" style="width: 25px;"/></li>
        </ul>
        
    </div>
    <div id="tshirt-div" class="designer-tshirt-div" style="background-color: <?= $color_variants[0]['color_hax']?>;" data-type="enable">
    
            <img id="tshirt-backgroundpicture" src="<?= plugins_url( 'images/'.$selected_garmentType.'/front.png',__FILE__) ?>"/>

            <div id="drawingArea" class="drawing-area"  <?php if($folder_name == "headwear") { ?>style="height: <?= $canvas_height; ?>; width: <?= $canvas_width; ?>; top: <?= $canvas_top?>; left: <?= $canvas_left; ?>;" <?php } ?> >					
                <div class="canvas-container">
                    <canvas id="tshirt-canvas-front" <?php if($folder_name == "headwear") { ?> width="<?= $canvas_width?>" height="<?php $canvas_height?>" <?php } else { ?> width="200" height="400" <?php } ?>></canvas>
                </div>
            </div>
    </div>
    <div id="tshirt-div-back" class="designer-tshirt-div" style="background-color: <?= $color_variants[0]['color_hax']?>;" data-type="disable">
    
            <img id="tshirt-backgroundpicture" src="<?= plugins_url( 'images/'.$selected_garmentType.'/back.png',__FILE__)?>"/>

            <div id="drawingArea" class="drawing-area" <?php if($folder_name == "headwear") { ?>style="height: <?= $canvas_height; ?>; width: <?= $canvas_width; ?>; top: <?= $canvas_top?>; left: <?= $canvas_left; ?>;" <?php } ?>>					
                <div class="canvas-container">
                    <canvas id="tshirt-canvas-back" <?php if($folder_name == "headwear") { ?> width="<?= $canvas_width?>" height="<?php $canvas_height?>" <?php } else { ?> width="200" height="400" <?php } ?>></canvas>
                </div>
            </div>
    </div>
    <div id="tshirt-div-lSleeve" class="designer-tshirt-div" style="background-color: <?= $color_variants[0]['color_hax']?>;" data-type="disable">
    
            <img id="tshirt-backgroundpicture" src="<?= plugins_url( 'images/'.$selected_garmentType.'/lSleeve.png',__FILE__)?>"/>
            

            <div id="drawingArea" class="drawing-area" style="height: <?= $canvas_height; ?>">					
                <div class="canvas-container">
                    <canvas id="tshirt-canvas-lSleeve" width="200" height="<?= $canvas_height; ?>"></canvas>
                </div>
            </div>
    </div>
    <div id="tshirt-div-rSleeve" class="designer-tshirt-div" style="background-color: <?= $color_variants[0]['color_hax']?>;" data-type="disable">
    
            <img id="tshirt-backgroundpicture" src="<?= plugins_url( 'images/'.$selected_garmentType.'/rSleeve.png',__FILE__)?>" data-darkImg="<?= plugins_url( 'images/mens-hSleeve/rDarkSleeve.png',__FILE__)?>"/>

            <div id="drawingArea" class="drawing-area" style="height: <?= $canvas_height; ?>">					
                <div class="canvas-container">
                    <canvas id="tshirt-canvas-rSleeve" width="200" height="<?= $canvas_height; ?>"></canvas>
                </div>
            </div>
    </div>
    <div id="designed_popup" class="overlay">
	<div class="popup">
		<h2>Designed product</h2>
		<a class="close" href="#">&times;</a>
		<div class="content">
        <button id="confirmDesign" class="designerBtn">Continue</button>
            <button id="loadingBtn" class="designerBtn" disabled style="display: none;">Loading...</button>
            <div class="designer-editor-row" id="final-design">
            <?php 
                if($no_sides == 2){

            ?>
            <div class="designer-editor-col4">
                <h4>Front</h4>
                <img src="" alt="Designer Front Side" id="designed-final-front">
            </div>
            <div class="designer-editor-col4">
                <h4>Back</h4>
                <img src="" alt="Designer Front Side" id="designed-final-back">
            </div>
            <?php } else { ?>
                <div class="designer-editor-col4">
                <h4>Front</h4>
                <img src="" alt="Designer Front Side" id="designed-final-front">
            </div>
            <div class="designer-editor-col4">
                <h4>Back</h4>
                <img src="" alt="Designer Front Side" id="designed-final-back">
            </div>
            <div class="designer-editor-col4">
                <h4>Left</h4>
                <img src="" alt="Designer Left Side" id="designed-final-lSleeve">
            </div>
            <div class="designer-editor-col4">
                <h4>Right</h4>
                <img src="" alt="Designer Right Side" id="designed-final-rSleeve">
            </div>
            <?php } ?>
            </div>
            
		</div>
	</div>
</div>
    <a id="download-link" style="display: none;">Download Image</a>
    <!-- <button id="allcaptureButton">all save</button> -->
</div>

</div>
<?php
}
?>

