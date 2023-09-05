document.addEventListener('DOMContentLoaded', function() {
console.log('run');
const $ = jQuery;

// function updateTshirtImage(imageURL){
//     let canvas = new fabric.Canvas('tshirt-canvas');
//     console.log(imageURL);
//     console.log(canvas);
//     let fab = fabric.Image.fromURL(imageURL, function(img) {                   
//         img.scaleToHeight(280);
//         img.scaleToWidth(280); 
//         canvas.centerObject(img);
//         canvas.add(img);
//         canvas.renderAll();
//     });
//     console.log(fab);
// }
let canvasSide = 'front';
let canvasFrontSide = new fabric.Canvas('tshirt-canvas-front');
let canvasBackSide = new fabric.Canvas('tshirt-canvas-back');
let canvas_lSleeve = new fabric.Canvas('tshirt-canvas-lSleeve');
let canvas_rSleeve = new fabric.Canvas('tshirt-canvas-rSleeve');

let selectedCanvas = canvasFrontSide;

    $(".change_sides").click(function(e) {
        $(".change_sides").removeClass('active')
		$(this).addClass('active')
        var side = $(this).data("side")
        if(side == "front"){
            canvasSide = "front"
            $(".designer-tshirt-div").attr('data-type','disable');
            $("#tshirt-div").attr('data-type','enable');
        }
        else if(side == "back"){
            canvasSide = "back"
            $(".designer-tshirt-div").attr('data-type','disable');
            $("#tshirt-div-back").attr('data-type','enable');
        }
        else if(side == "lSleeve"){
            canvasSide = "lSleeve"
            $(".designer-tshirt-div").attr('data-type','disable');
            $("#tshirt-div-lSleeve").attr('data-type','enable');
        }
        else if(side == "rSleeve"){
            canvasSide = "rSleeve"
            $(".designer-tshirt-div").attr('data-type','disable');
            $("#tshirt-div-rSleeve").attr('data-type','enable');
        }
        
    })
    
// Update the TShirt color according to the selected color by the user
$(".color-preview").click(function(e){
    // var canvas1 = new fabric.Canvas('fabric');
    var color = $(this).css("background-color");
    // if(color === rgb(0 0 0)){
    //     $("#tshirt-div-rSleeve img").src = $("#tshirt-div-rSleeve img").data("darkImg");
    // }
    $(".designer-tshirt-div").css({
        'background-color': color
    });
    
});

$('#tshirt-design').change(function(e){
    console.log('design change');
    updateTshirtImage(e.target.value);
    
    });

    // When the user clicks on upload a custom picture
$('#tshirt-custompicture').change(function(e){
        let canvas = canvasFrontSide
    if(canvasSide == 'back'){
        canvas = canvasBackSide;
    }
    else if(canvasSide == 'lSleeve'){
        canvas = canvas_lSleeve;
    }
    else if(canvasSide == 'rSleeve'){
        canvas = canvas_rSleeve;
    }
    
    var reader = new FileReader();
    
    reader.onload = function (event){
        var imgObj = new Image();
        imgObj.src = event.target.result;

        // When the picture loads, create the image in Fabric.js
        imgObj.onload = function () {
            var img = new fabric.Image(imgObj);

            img.scaleToHeight(300);
            img.scaleToWidth(300); 
            canvas.centerObject(img);
            canvas.add(img);
            canvas.renderAll();
        };
    };

    // If the user selected a picture, load it
    if(e.target.files[0]){
        reader.readAsDataURL(e.target.files[0]);
    }
    $('#tshirt-custompicture').val('');
});


// Add custom Text start
$("#upload_customText").click(function(){
    const customText = $("#custom_TextData").val() === '' ? 'your text here...' : $('#custom_TextData').val();
    let canvas = canvasFrontSide
    if(canvasSide == 'back'){
        canvas = canvasBackSide;
    }
    else if(canvasSide == 'lSleeve'){
        canvas = canvas_lSleeve;
    }
    else if(canvasSide == 'rSleeve'){
        canvas = canvas_rSleeve;
    }
    var text = new fabric.IText(customText, {
        left: 0,
        top: 100,
        fontSize: 20,
        fontFamily: 'arial black',
        fill: 'grey'
    });
    canvas.add(text);
})
$("#setFont").change(function(e){
    let canvas = canvasFrontSide
    if(canvasSide == 'back'){
        canvas = canvasBackSide;
    }
    else if(canvasSide == 'lSleeve'){
        canvas = canvas_lSleeve;
    }
    else if(canvasSide == 'rSleeve'){
        canvas = canvas_rSleeve;
    }
    var selectedFont = $(this).val();
    var activeObject = canvas.getActiveObject();
    if (activeObject && activeObject.type === 'i-text') {
        activeObject.set('fontFamily', selectedFont);
        canvas.renderAll();
    }
})

$("#font_bold").click(function (e) {
    let canvas = canvasFrontSide
    if(canvasSide == 'back'){
        canvas = canvasBackSide;
    }
    else if(canvasSide == 'lSleeve'){
        canvas = canvas_lSleeve;
    }
    else if(canvasSide == 'rSleeve'){
        canvas = canvas_rSleeve;
    }
    var activeObject = canvas.getActiveObject();
    if (activeObject && activeObject.type === 'i-text') {
        if(activeObject.fontWeight == 'bold') {
            activeObject.fontWeight = 'normal';
            $(this).removeClass('active');
        }
        else{
            activeObject.fontWeight = 'bold'
            $(this).addClass('active');
        }
        canvas.renderAll();
    }
})

$("#font_italic").click(function (e) {
    let canvas = canvasFrontSide
    if(canvasSide == 'back'){
        canvas = canvasBackSide;
    }
    else if(canvasSide == 'lSleeve'){
        canvas = canvas_lSleeve;
    }
    else if(canvasSide == 'rSleeve'){
        canvas = canvas_rSleeve;
    }
    var activeObject = canvas.getActiveObject();
    if (activeObject && activeObject.type === 'i-text') {
        if(activeObject.fontStyle == 'italic') {
            activeObject.fontStyle = 'normal';
            $(this).removeClass('active');
        }
        else{
            activeObject.fontStyle = 'italic'
            $(this).addClass('active');
        }
        canvas.renderAll();
    }
})

$("#font_underline").click(function (e) {
    let canvas = canvasFrontSide
    if(canvasSide == 'back'){
        canvas = canvasBackSide;
    }
    else if(canvasSide == 'lSleeve'){
        canvas = canvas_lSleeve;
    }
    else if(canvasSide == 'rSleeve'){
        canvas = canvas_rSleeve;
    }
    var activeObject = canvas.getActiveObject();
    if (activeObject && activeObject.type === 'i-text') {
        if(activeObject.textDecoration == 'underline') {
            activeObject.textDecoration = 'normal';
            $(this).removeClass('active');
        }
        else{
            activeObject.textDecoration = 'underline'
            $(this).addClass('active');
        }
        canvas.renderAll();
    }
})

$('#fillColor-picker').on('input', function() {
    let canvas = canvasFrontSide
    if(canvasSide == 'back'){
        canvas = canvasBackSide;
    }
    else if(canvasSide == 'lSleeve'){
        canvas = canvas_lSleeve;
    }
    else if(canvasSide == 'rSleeve'){
        canvas = canvas_rSleeve;
    }
    var activeObject = canvas.getActiveObject();
    if (activeObject && activeObject.type === 'i-text') {
        const color = $(this).val();
        activeObject.set('fill', color);
        canvas.renderAll();
    }
})
$('#strokeColor-picker').on('input', function() {
    let canvas = canvasFrontSide
    if(canvasSide == 'back'){
        canvas = canvasBackSide;
    }
    else if(canvasSide == 'lSleeve'){
        canvas = canvas_lSleeve;
    }
    else if(canvasSide == 'rSleeve'){
        canvas = canvas_rSleeve;
    }
    var activeObject = canvas.getActiveObject();
    if (activeObject && activeObject.type === 'i-text') {
        const color = $(this).val();
        activeObject.set('stroke', color);
        canvas.renderAll();
    }
})


// Listen for object selection event
canvasFrontSide.on('selection:created', function(event) {
    var selectedObject = event.target;
    if (selectedObject.type === 'i-text') {
        // Call your custom function here
        $(".fonts_config").show();
    }
    else{
        $(".fonts_config").hide();
    }
});

canvasBackSide.on('selection:created', function(event) {
    var selectedObject = event.target;
    if (selectedObject.type === 'i-text') {
        // Call your custom function here
        $(".fonts_config").show();
    }
    else{
        $(".fonts_config").hide();
    }
});

canvas_lSleeve.on('selection:created', function(event) {
    var selectedObject = event.target;
    if (selectedObject.type === 'i-text') {
        // Call your custom function here
        $(".fonts_config").show();
    }
    else{
        $(".fonts_config").hide();
    }
});
canvas_rSleeve.on('selection:created', function(event) {
    var selectedObject = event.target;
    if (selectedObject.type === 'i-text') {
        // Call your custom function here
        $(".fonts_config").show();
    }
    else{
        $(".fonts_config").hide();
    }
});
// Add custom text end

$(document).on('keydown', function(event) {
    let canvas = canvasFrontSide
    if(canvasSide == 'back'){
        canvas = canvasBackSide;
    }
    else if(canvasSide == 'lSleeve'){
        canvas = canvas_lSleeve;
    }
    else if(canvasSide == 'rSleeve'){
        canvas = canvas_rSleeve;
    }
    // Check if the delete key (keyCode 46) is pressed
    // let canvas = new fabric.Canvas('tshirt-canvas-'+canvasSide);
    if (event.keyCode === 46) {
        var activeObject = canvas.getActiveObject();
        if (activeObject) {
            canvas.remove(activeObject);
        }
    }
});

$('#captureButton').on('click', async function() {
    
    canvasFrontSide.discardActiveObject();
    canvasFrontSide.renderAll();
    canvasBackSide.discardActiveObject();
    canvasBackSide.renderAll();

      $('.drawing-area').addClass('deSelect');

    $('#loadingBtn').show();
    $('#captureButton').hide();
    if(canvasSide == "back"){
        var containersBack = document.getElementById('tshirt-div-back');
        await captureDataCopy(containersBack, canvasSide)

            canvasSide = "front"

            // side change
            $("#tshirt-div-back").attr('data-type','disable');
            $("#tshirt-div").attr('data-type','enable');
            var containersFront = document.getElementById('tshirt-div');
            await captureDataCopy(containersFront, canvasSide)
            
    }
    else {
        var containersFront = document.getElementById('tshirt-div');
        await captureDataCopy(containersFront, canvasSide)

        canvasSide = "back"
        // side change
            $("#tshirt-div-back").attr('data-type','enable');
            $("#tshirt-div").attr('data-type','disable');
            var containersBack = document.getElementById('tshirt-div-back');
            await captureDataCopy(containersBack, canvasSide)
    }

    var link = document.createElement('a');
    link.href = '#designed_popup';
    link.click();
    $('.drawing-area').removeClass('deSelect');
    $('#loadingBtn').hide();
    $('#captureButton').show();

});

async function captureDataCopy(container, side){
    await domtoimage.toPng(container)
        .then(function(dataUrl) {
            // var link = document.createElement('a');
            // link.download = 'canvas-image.png';
            // link.href = dataUrl;
            // link.click();
            // $('#tshirt-div-test').append(`<img src="${dataUrl}">`)
            $(`#designed-final-${side}`).attr('src', dataUrl)
            
    return true;
        })
        .catch(function(error) {
            console.error('Error capturing canvas image:', error);
            return false;
        });
}

$('#confirmDesign').on('click', function() {
    $('#loadingBtn').show();
    $('#confirmDesign').hide();
    var containers1 = document.getElementById('final-design');
    const downloadLink = document.getElementById('download-link');

    domtoimage.toBlob(containers1)
        .then(function(blob) {

            // Create a URL for the blob
        const url = URL.createObjectURL(blob);
        
        // Set the download link's attributes
        downloadLink.href = url;
        console.log(url);
        downloadLink.download = 'designed-product.png';
        
        // Display and trigger the download link
        downloadLink.style.display = 'block';
        downloadLink.click();
        
        // Clean up by revoking the object URL after download
        URL.revokeObjectURL(url);

    $('#loadingBtn').hide();
    $('#confirmDesign').show();
    downloadLink.style.display = 'none';
    const post_name = $('#design_post').data('post');
    window.open(`${site_data.site_url}product/${post_name}`, '')
        })
        .catch(function(error) {
            console.error('Error capturing canvas image:', error);
        });
});




// When the user selects a picture that has been added and press the DEL key
// The object will be removed !


// Define as node the T-Shirt Div
})
