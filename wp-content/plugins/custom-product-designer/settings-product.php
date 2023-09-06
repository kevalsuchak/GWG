<?php
global $post;
$fieldData = '';
$isDesigner= 0;
$garmentsTypes = array(
    array(
        "value" => "mens_hSleeve",
        "title" => "Mens Half Sleeve"
    ),
    array(
        "value" => "ladies_hSleeve",
        "title" => "Ladies Half Sleeve"
    ),
    array(
        "value" => "ladiesVneck_hSleeve",
        "title" => "Ladies V-neck Half Sleeve"
    ),
    array(
        "value" => "mens_fSleeve",
        "title" => "Mens Full Sleeve"
    ),
    array(
        "value" => "ladies_fSleeve",
        "title" => "Ladies Full Sleeve"
    ),
	array(
        "value" => "mensPolo_hSleeve",
        "title" => "Mens Polo Half Sleeve"
    ),
    array(
        "value" => "mensPolo_fSleeve",
        "title" => "Mens Polo Full Sleeve"
    ),
	array(
        "value" => "ladiesPolo_hSleeve",
        "title" => "Ladies Polo Half Sleeve"
    ),
);

$designer_front_side= null;
$designer_back_side= null;
$selected_garmentType = null;
$custom = get_post_custom($post->ID);
if($custom && array_key_exists("_is_designer", $custom)){
    $isDesigner = $custom["_is_designer"][0];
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
?>
<h4>Customize your product</h4>
<div class="design_toggle_switchDiv">
        <span>Enable Designer</span>
        <input type="checkbox" id="toggle-btn" name="_is_designer" value="<?= $isDesigner ?>" <?php echo $isDesigner == 1 ? 'checked' : '';?>>
    </div>
<div class="garments_type">
    <label for="garmentsType">Select Garments type*</label>
    <select name="_garment_type" id="garmentsType" selected="<?= $selected_garmentType;?>">
        <option value="null">Select type</option>
        <?php
            foreach ($garmentsTypes as $type) {
                ?>
                <option value="<?= $type["value"];?>" <?= $type["value"] == $selected_garmentType? "selected": ""?>><?=$type["title"]; ?></option>
                <?php
            }
        ?>
    </select>
</div>
<div class="custom-designer-row">
    
    <div class="custom-designer-col6">
        <h4>Front side</h4>
        <img src="<?= $designer_front_side??plugins_url( 'assets/images/vertical-placeholder-image.jpg' , __FILE__ ) ?>" id="custom-designer-front-img" class="custom-designer-PlaceImg">
        <input type="hidden" name="_designer_front_side" value="<?= $designer_front_side; ?>" id="custom-designer-front-input">
        <div class="custom-designer-SelectImgBtn">
            <button id="designer-select-image-button" data-side="front" class="button" type="button">Custom Select Image</button>
        </div>
        
    </div>
    <div class="custom-designer-col6">
        <h4>Back side</h4>
        <img src="<?= $designer_back_side??plugins_url( 'assets/images/vertical-placeholder-image.jpg' , __FILE__ ) ?>" id="custom-designer-back-img" class="custom-designer-PlaceImg">
        <input type="hidden" name="_designer_back_side" value="<?= $designer_back_side ?>" id="custom-designer-back-input">
        <div class="custom-designer-SelectImgBtn">
            <button id="designer-select-backImage-button" data-side="back" class="button" type="button">Custom Select Image</button>
        </div>
    </div>
</div>
    